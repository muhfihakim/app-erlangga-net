<?php

namespace App\Console\Commands;

use App\Models\Customer;
use App\Models\CustomerNotification;
use App\Models\Invoice;
use App\Models\Pppoe;
use App\Models\WhatsAppMessage;
use App\Services\FcmService;
use App\Services\WhatsAppService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class SendDueRemindersCommand extends Command
{
    protected $signature = 'billing:send-due-reminders
                            {--days=3,1 : Daftar H-berapa hari sebelum jatuh tempo yang diingatkan (pisahkan dengan koma)}
                            {--dry-run : Simulasi / preview tanpa mengirim WhatsApp atau FCM}
                            {--no-wa : Lewati pengiriman pesan WhatsApp}
                            {--no-fcm : Lewati pengiriman Push Notification FCM}';

    protected $description = 'Mengirim pengingat tagihan jatuh tempo otomatis (H-3 & H-1) via WhatsApp dan FCM Firebase';

    public function handle(FcmService $fcmService): int
    {
        $isDryRun = (bool) $this->option('dry-run');
        $skipWa = (bool) $this->option('no-wa');
        $skipFcm = (bool) $this->option('no-fcm');

        $daysList = collect(explode(',', (string) $this->option('days')))
            ->map(fn ($d) => trim($d))
            ->filter(fn ($d) => $d !== '' && is_numeric($d) && (int) $d >= 0)
            ->map(fn ($d) => (int) $d)
            ->unique()
            ->sortDesc()
            ->values();

        if ($daysList->isEmpty()) {
            $daysList = collect([3, 1]);
        }

        $this->info('=====================================================');
        $this->info('  PENGINGAT TAGIHAN JATUH TEMPO OTOMATIS (WA & FCM)  ');
        $this->info('=====================================================');
        $this->info('Waktu Server : ' . now()->format('Y-m-d H:i:s'));
        $this->info('Jadwal Target: ' . $daysList->map(fn ($d) => "H-{$d}")->implode(', '));

        if ($isDryRun) {
            $this->warn('[MODE DRY-RUN AKTIF] Tidak ada pesan atau notifikasi yang dikirim.');
        }

        $waConfigured = WhatsAppService::isConfigured();
        if (!$skipWa && !$waConfigured && !$isDryRun) {
            $this->warn('[PERINGATAN] API Key WhatsApp belum dikonfigurasi; pengiriman WA dilewati agar tidak memenuhi log gagal.');
        }

        // Kumpulkan pelanggan non-aktif agar tidak pernah dikirimi pengingat tagihan
        $nonAktifCustomers = Customer::withTrashed()
            ->where(function ($q) {
                $q->whereNotNull('deleted_at')
                  ->orWhere('status_pelanggan', 'non_aktif');
            })
            ->get(['pre_order_id', 'pppoe_username']);
        $nonAktifUsernames = $nonAktifCustomers->pluck('pppoe_username')->filter()->flip()->all();
        $nonAktifPoIds = $nonAktifCustomers->pluck('pre_order_id')->filter()->flip()->all();
        $isCustomerNonAktif = static fn (Pppoe $p): bool =>
            ($p->username && isset($nonAktifUsernames[$p->username]))
            || ($p->pre_order_id && isset($nonAktifPoIds[$p->pre_order_id]));

        $waSentCount = 0;
        $fcmSentCount = 0;
        $skippedCount = 0;
        $tableRows = [];

        foreach ($daysList as $daysBefore) {
            $targetDate = now()->startOfDay()->addDays($daysBefore)->toDateString();

            $invoices = Invoice::with(['pppoe.paket', 'pppoe.preOrder', 'pppoe.customer'])
                ->where('status', 'unpaid')
                ->whereDate('due_date', $targetDate)
                ->orderBy('id', 'asc')
                ->get();

            foreach ($invoices as $invoice) {
                $pppoe = $invoice->pppoe;
                if (!$pppoe || !$pppoe->generate_invoice || $pppoe->status_invoice === 'non_billing' || $isCustomerNonAktif($pppoe)) {
                    continue;
                }

                $customer = $pppoe->customer;
                if (!$customer && $pppoe->pre_order_id) {
                    $customer = Customer::where('pre_order_id', $pppoe->pre_order_id)->first();
                }

                // Pastikan pelanggan yang sudah di-soft-delete / non_aktif tidak tertarget
                if ($customer && $customer->isNonAktif()) {
                    continue;
                }

                $customerName = $customer->nama_lengkap
                    ?? ($pppoe->preOrder->nama_lengkap ?? $pppoe->username);
                $phone = $customer?->no_whatsapp ?: ($pppoe->preOrder->no_whatsapp ?? '');
                $normalizedPhone = WhatsAppService::normalizePhone($phone);

                $waStatusLabel = 'Dilewati';
                $fcmStatusLabel = 'Dilewati';

                // 1. Pengiriman WhatsApp
                if (!$skipWa && !empty($normalizedPhone)) {
                    $waCacheKey = "due_reminder_wa_{$invoice->id}_h{$daysBefore}";
                    $alreadySentWa = Cache::has($waCacheKey) || WhatsAppMessage::where('pppoe_id', $pppoe->id)
                        ->where('type', 'invoice')
                        ->where('status', 'sent')
                        ->where('metadata->invoice_id', $invoice->id)
                        ->where('metadata->reminder_days', $daysBefore)
                        ->exists();

                    if ($alreadySentWa) {
                        $waStatusLabel = 'Sudah Terkirim';
                        $skippedCount++;
                    } elseif ($isDryRun) {
                        $waStatusLabel = "Akan Kirim ({$normalizedPhone})";
                    } elseif (!$waConfigured) {
                        $waStatusLabel = 'Gateway Belum Diatur';
                    } else {
                        try {
                            $messageText = WhatsAppService::formatInvoiceReminderText($invoice, $daysBefore);
                            $waRes = WhatsAppService::sendMessage($normalizedPhone, $messageText, [
                                'type'          => 'invoice',
                                'pppoe_id'      => $pppoe->id,
                                'customer_id'   => $customer?->id,
                                'customer_name' => $customerName,
                                'sender_id'     => null,
                                'metadata'      => [
                                    'invoice_id'     => $invoice->id,
                                    'invoice_number' => $invoice->invoice_number,
                                    'total'          => $invoice->total,
                                    'due_date'       => $invoice->due_date,
                                    'reminder_days'  => $daysBefore,
                                    'auto_reminder'  => true,
                                ],
                            ]);

                            if (!empty($waRes['success'])) {
                                Cache::put($waCacheKey, true, now()->addDays(10));
                                $waSentCount++;
                                $waStatusLabel = 'Terkirim';
                            } else {
                                $waStatusLabel = 'Gagal: ' . ($waRes['message'] ?? 'Unknown');
                            }

                            // Jeda sopan antar request gateway WhatsApp
                            usleep(350000);
                        } catch (\Throwable $e) {
                            $waStatusLabel = 'Error';
                            Log::warning("Gagal kirim WA reminder H-{$daysBefore} (#{$invoice->invoice_number}): " . $e->getMessage());
                        }
                    }
                } elseif (empty($normalizedPhone)) {
                    $waStatusLabel = 'No. WA Kosong';
                }

                // 2. Pengiriman Push Notification FCM & In-App Notification
                if (!$skipFcm && $customer) {
                    $fcmCacheKey = "due_reminder_fcm_{$invoice->id}_h{$daysBefore}";
                    $alreadySentFcm = Cache::has($fcmCacheKey) || CustomerNotification::where('customer_id', $customer->id)
                        ->where('type', 'billing')
                        ->where('data->event', 'invoice_due')
                        ->where('data->invoice_id', $invoice->id)
                        ->where('data->reminder_days', $daysBefore)
                        ->exists();

                    if ($alreadySentFcm) {
                        $fcmStatusLabel = 'Sudah Terkirim';
                        $skippedCount++;
                    } elseif ($isDryRun) {
                        $fcmStatusLabel = !empty($customer->fcm_token) ? 'Akan Kirim (Push + In-App)' : 'Akan Simpan (In-App saja)';
                    } else {
                        try {
                            $fcmRes = $fcmService->sendInvoiceDueReminder($invoice, $daysBefore);
                            Cache::put($fcmCacheKey, true, now()->addDays(10));
                            if (!empty($fcmRes['push_sent'])) {
                                $fcmSentCount++;
                                $fcmStatusLabel = 'Push + In-App';
                            } else {
                                $fcmStatusLabel = 'In-App (Tanpa Token FCM)';
                            }
                        } catch (\Throwable $e) {
                            $fcmStatusLabel = 'Error';
                            Log::warning("Gagal kirim FCM reminder H-{$daysBefore} (#{$invoice->invoice_number}): " . $e->getMessage());
                        }
                    }
                } elseif (!$customer) {
                    $fcmStatusLabel = 'Data Customer Kosong';
                }

                $tableRows[] = [
                    "H-{$daysBefore}",
                    $invoice->invoice_number,
                    $customerName,
                    'Rp ' . number_format((float) $invoice->total, 0, ',', '.'),
                    $invoice->due_date,
                    $waStatusLabel,
                    $fcmStatusLabel,
                ];
            }
        }

        if (!empty($tableRows)) {
            $this->table(
                ['Jadwal', 'No. Invoice', 'Pelanggan', 'Total', 'Jatuh Tempo', 'WhatsApp', 'FCM Firebase'],
                $tableRows
            );
        } else {
            $this->line('Tidak ada tagihan belum bayar yang cocok dengan jadwal pengingat hari ini.');
        }

        $this->info("Ringkasan: {$waSentCount} WhatsApp terkirim, {$fcmSentCount} Push FCM terkirim, {$skippedCount} dilewati (sudah pernah dikirim).");

        return Command::SUCCESS;
    }
}
