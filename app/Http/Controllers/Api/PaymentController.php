<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Barryvdh\DomPDF\Facade\Pdf;

class PaymentController extends Controller
{
    /**
     * Dapatkan status pembayaran dan ringkasan tagihan pelanggan saat ini
     */
    public function status(Request $request)
    {
        /** @var Customer $customer */
        $customer = $request->user();
        $pppoe = $customer->pppoe;

        if (!$pppoe) {
            return response()->json([
                'success' => true,
                'data' => [
                    'status_layanan'       => 'belum_aktif',
                    'status_invoice'       => 'belum_bayar',
                    'tanggal_jatuh_tempo'  => null,
                    'sisa_hari'            => null,
                    'is_overdue'           => false,
                    'total_tunggakan'      => 0,
                    'unpaid_count'         => 0,
                    'tagihan_aktif'        => null,
                ]
            ]);
        }

        $unpaidInvoices = Invoice::where('pppoe_id', $pppoe->id)
            ->where('status', 'unpaid')
            ->orderBy('due_date', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $totalTunggakan = $unpaidInvoices->sum('total');
        $latestUnpaid = $unpaidInvoices->first();

        $dueDateStr = null;
        $sisaHari = null;
        $isOverdue = false;

        if ($latestUnpaid && $latestUnpaid->due_date) {
            $dueDate = Carbon::parse($latestUnpaid->due_date);
            $dueDateStr = $dueDate->format('Y-m-d');
            $isOverdue = $dueDate->isPast() && !$dueDate->isToday();
            $sisaHari = (int) now()->startOfDay()->diffInDays($dueDate->copy()->startOfDay(), false);
        } elseif ($pppoe->tanggal_aktif) {
            $dt = Carbon::parse($pppoe->tanggal_aktif);
            if ($dt->isPast()) {
                $nextDue = now()->copy()->setDay(min($dt->day, now()->daysInMonth));
                if ($nextDue->isPast()) {
                    $nextDue = now()->copy()->addMonth()->setDay(min($dt->day, now()->addMonth()->daysInMonth));
                }
            } else {
                $nextDue = $dt;
            }
            $dueDateStr = $nextDue->format('Y-m-d');
            $sisaHari = (int) now()->startOfDay()->diffInDays($nextDue->copy()->startOfDay(), false);
        }

        $statusLayanan = 'aktif';
        if ($isOverdue && $unpaidInvoices->count() > 0) {
            $statusLayanan = 'isolir';
        } elseif ($unpaidInvoices->count() > 0) {
            $statusLayanan = 'menunggu_pembayaran';
        }

        $isLatestExpired = $latestUnpaid ? $latestUnpaid->isExpired() : false;
        $exportUrl = $latestUnpaid?->id ? URL::temporarySignedRoute('api.invoices.export_pdf', now()->addDays(7), ['invoice' => $latestUnpaid->id]) : '';

        return response()->json([
            'success' => true,
            'data' => [
                'status_layanan'       => $statusLayanan,
                'status_invoice'       => ($unpaidInvoices->count() > 0) ? 'belum_bayar' : 'terbayar',
                'status_badge'         => ($unpaidInvoices->count() > 0) ? 'Belum Bayar' : 'Lunas',
                'tanggal_jatuh_tempo'  => $dueDateStr,
                'sisa_hari'            => $sisaHari,
                'is_overdue'           => $isOverdue,
                'total_tunggakan'      => (float) $totalTunggakan,
                'unpaid_count'         => $unpaidInvoices->count(),
                'tagihan_aktif'        => $latestUnpaid ? [
                    'id'                 => $latestUnpaid->id,
                    'invoice_number'     => $latestUnpaid->invoice_number,
                    'amount'             => (float) $latestUnpaid->amount,
                    'tax'                => (float) $latestUnpaid->tax,
                    'discount'           => (float) $latestUnpaid->discount,
                    'total'              => (float) $latestUnpaid->total,
                    'status'             => $isLatestExpired ? 'expired' : $latestUnpaid->status,
                    'status_badge'       => $isLatestExpired ? 'Kedaluwarsa' : 'Belum Bayar',
                    'is_expired'         => $isLatestExpired,
                    'due_date'           => $latestUnpaid->due_date,
                    'billing_period'     => $latestUnpaid->billing_period,
                    'formatted_billing_period' => $latestUnpaid->formatted_billing_period,
                    'xendit_invoice_url' => ($isLatestExpired || empty($latestUnpaid->xendit_invoice_url)) ? '' : (string) $latestUnpaid->xendit_invoice_url,
                    'invoice_url'        => ($isLatestExpired || empty($latestUnpaid->xendit_invoice_url)) ? '' : (string) $latestUnpaid->xendit_invoice_url,
                    'invoice_export'     => !empty($exportUrl) ? (string) $exportUrl : '',
                ] : null,
            ]
        ]);
    }

    /**
     * Dapatkan daftar seluruh riwayat & tagihan pelanggan
     */
    public function invoices(Request $request)
    {
        /** @var Customer $customer */
        $customer = $request->user();
        $pppoe = $customer->pppoe;

        if (!$pppoe) {
            return response()->json([
                'success' => true,
                'data'    => []
            ]);
        }

        $query = Invoice::with('transactions')
            ->where('pppoe_id', $pppoe->id)
            ->latest('id');

        if ($request->has('status') && in_array($request->status, ['unpaid', 'paid', 'expired', 'failed'])) {
            $query->where('status', $request->status);
        }

        $invoices = $query->get()->map(function ($inv) {
            $lastTx = $inv->transactions->first();
            $isExpired = $inv->isExpired();
            $status = ($inv->status === 'paid') ? 'paid' : ($isExpired ? 'expired' : $inv->status);
            $statusBadge = ($inv->status === 'paid') ? 'Lunas' : ($isExpired ? 'Kedaluwarsa' : 'Belum Bayar');
            $exportUrl = $inv->id ? URL::temporarySignedRoute('api.invoices.export_pdf', now()->addDays(7), ['invoice' => $inv->id]) : '';
            return [
                'id'                 => $inv->id,
                'invoice_number'     => $inv->invoice_number,
                'amount'             => (float) $inv->amount,
                'penyesuaian'        => (float) ($inv->penyesuaian ?? 0),
                'catatan_penyesuaian'=> $inv->catatan_penyesuaian,
                'tax'                => (float) $inv->tax,
                'discount'           => (float) $inv->discount,
                'total'              => (float) $inv->total,
                'status'             => $status,
                'status_badge'       => $statusBadge,
                'is_expired'         => $isExpired,
                'due_date'           => $inv->due_date,
                'billing_period'     => $inv->billing_period,
                'formatted_billing_period' => $inv->formatted_billing_period,
                'payment_method'     => $inv->payment_method ?? ($lastTx ? $lastTx->payment_method : null),
                'xendit_invoice_url' => ($isExpired || empty($inv->xendit_invoice_url)) ? '' : (string) $inv->xendit_invoice_url,
                'invoice_url'        => ($isExpired || empty($inv->xendit_invoice_url)) ? '' : (string) $inv->xendit_invoice_url,
                'invoice_export'     => !empty($exportUrl) ? (string) $exportUrl : '',
                'paid_at'            => ($inv->status === 'paid' && $lastTx) ? $lastTx->payment_date : ($inv->status === 'paid' ? $inv->updated_at->format('Y-m-d H:i:s') : null),
                'created_at'         => $inv->created_at->format('Y-m-d H:i:s'),
            ];
        });

        return response()->json([
            'success' => true,
            'data'    => $invoices
        ]);
    }

    /**
     * Dapatkan detail faktur tertentu
     */
    public function show(Request $request, $id)
    {
        /** @var Customer $customer */
        $customer = $request->user();
        $pppoe = $customer->pppoe;

        if (!$pppoe) {
            return response()->json(['success' => false, 'message' => 'Akun PPPoE tidak ditemukan.'], 404);
        }

        $invoice = Invoice::with(['transactions', 'pppoe.paket'])
            ->where('pppoe_id', $pppoe->id)
            ->where('id', $id)
            ->first();

        if (!$invoice) {
            return response()->json(['success' => false, 'message' => 'Faktur tagihan tidak ditemukan.'], 404);
        }

        $isExpired = $invoice->isExpired();
        $status = ($invoice->status === 'paid') ? 'paid' : ($isExpired ? 'expired' : $invoice->status);
        $statusBadge = ($invoice->status === 'paid') ? 'Lunas' : ($isExpired ? 'Kedaluwarsa' : 'Belum Bayar');
        $invoiceUrl = ($isExpired || empty($invoice->xendit_invoice_url)) ? '' : (string) $invoice->xendit_invoice_url;
        $exportUrl = $invoice->id ? URL::temporarySignedRoute('api.invoices.export_pdf', now()->addDays(7), ['invoice' => $invoice->id]) : '';

        return response()->json([
            'success' => true,
            'data'    => [
                'id'                 => $invoice->id,
                'invoice_number'     => $invoice->invoice_number,
                'paket_nama'         => $invoice->pppoe->paket->nama_paket ?? 'Internet',
                'amount'             => (float) $invoice->amount,
                'penyesuaian'        => (float) ($invoice->penyesuaian ?? 0),
                'catatan_penyesuaian'=> $invoice->catatan_penyesuaian,
                'tax'                => (float) $invoice->tax,
                'discount'           => (float) $invoice->discount,
                'total'              => (float) $invoice->total,
                'status'             => $status,
                'status_badge'       => $statusBadge,
                'is_expired'         => $isExpired,
                'due_date'           => $invoice->due_date,
                'payment_method'     => $invoice->payment_method,
                'xendit_invoice_url' => $invoiceUrl,
                'invoice_url'        => $invoiceUrl,
                'invoice_export'     => !empty($exportUrl) ? (string) $exportUrl : '',
                'created_at'         => $invoice->created_at->format('Y-m-d H:i:s'),
                'transactions'       => $invoice->transactions->map(function ($tx) {
                    return [
                        'id'                => $tx->id,
                        'payment_method'    => $tx->payment_method,
                        'amount_paid'       => (float) $tx->amount_paid,
                        'payment_date'      => $tx->payment_date,
                        'status'            => $tx->status,
                        'xendit_payment_id' => $tx->xendit_payment_id,
                    ];
                }),
            ]
        ]);
    }

    /**
     * Lakukan Pembayaran via Payment Gateway (Xendit)
     * Mengembalikan URL checkout pembayaran Xendit (Virtual Account, QRIS, E-Wallet, dll.)
     */
    public function pay(Request $request)
    {
        /** @var Customer $customer */
        $customer = $request->user();
        if ($customer->isNonAktif()) {
            return response()->json(['success' => false, 'message' => 'Layanan Anda sedang berstatus Non-Aktif. Silakan hubungi admin untuk informasi lebih lanjut.'], 403);
        }

        $pppoe = $customer->pppoe;

        if (!$pppoe) {
            return response()->json(['success' => false, 'message' => 'Layanan internet pelanggan belum aktif.'], 400);
        }

        $invoiceId = $request->input('invoice_id');

        if ($invoiceId) {
            $invoice = Invoice::where('pppoe_id', $pppoe->id)->where('id', $invoiceId)->first();
        } else {
            // Pilih tagihan unpaid terbaru (sesuai kebijakan pembayaran invoice terbaru)
            $invoice = Invoice::where('pppoe_id', $pppoe->id)
                ->where('status', 'unpaid')
                ->orderBy('due_date', 'desc')
                ->orderBy('id', 'desc')
                ->first();
        }

        if (!$invoice) {
            return response()->json(['success' => false, 'message' => 'Tidak ada tagihan yang perlu dibayar.'], 404);
        }

        if ($invoice->status === 'paid') {
            return response()->json(['success' => false, 'message' => 'Tagihan ini sudah lunas terbayar.'], 400);
        }

        // Cek apakah tagihan sudah expired
        $isInvoiceExpired = $invoice->isExpired();

        // Jika invoice Xendit sudah ada dan faktur BELUM expired
        if (!empty($invoice->xendit_invoice_url) && !empty($invoice->xendit_invoice_id) && !$isInvoiceExpired) {
            return response()->json([
                'success'        => true,
                'message'        => 'Checkout payment gateway siap digunakan.',
                'invoice_id'     => $invoice->id,
                'invoice_number' => $invoice->invoice_number,
                'total'          => (float) $invoice->total,
                'payment_url'    => $invoice->xendit_invoice_url,
            ]);
        }

        // Buat Invoice baru di Xendit Payment Gateway
        try {
            $secretKey = Setting::get('xendit_secret_key', config('services.xendit.secret_key'));
            if (empty($secretKey)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Konfigurasi Payment Gateway belum diatur oleh administrator.'
                ], 500);
            }

            \Xendit\Configuration::setXenditKey($secretKey);
            $apiInstance = new \Xendit\Invoice\InvoiceApi();

            $customer->load('preOrder');
            $payerEmail = ($customer->preOrder && !empty($customer->preOrder->alamat_email) && filter_var($customer->preOrder->alamat_email, FILTER_VALIDATE_EMAIL))
                ? $customer->preOrder->alamat_email
                : 'billing@erlangga.net';

            $dueDate = $invoice->due_date ? Carbon::parse($invoice->due_date)->endOfDay() : now()->addDays(7);
            $durationSeconds = max(86400, $dueDate->diffInSeconds(now()));

            // Jika invoice sudah expired dari jadwal due_date aslinya, berikan grace period checkout 24 jam (86400 detik)
            if ($isInvoiceExpired || $durationSeconds <= 0) {
                $durationSeconds = 86400;
            }

            // External ID untuk Xendit: jika sebelumnya pernah dibuat, expired, atau disesuaikan, gunakan format -R unik
            $isRevised = (!empty($invoice->xendit_invoice_id) && $isInvoiceExpired) || (float)($invoice->penyesuaian ?? 0) != 0;
            $externalId = $isRevised
                ? ($invoice->invoice_number . '-R' . time())
                : $invoice->invoice_number;

            $items = [
                [
                    'name'     => 'Paket Internet ' . ($pppoe->paket->nama_paket ?? ''),
                    'quantity' => 1,
                    'price'    => (float) $invoice->amount,
                    'category' => 'INTERNET_SERVICE',
                ]
            ];

            if (!empty($invoice->penyesuaian) && (float)$invoice->penyesuaian != 0) {
                $penyesuaianVal = (float)$invoice->penyesuaian;
                $items[] = [
                    'name'     => !empty($invoice->catatan_penyesuaian) ? ('Penyesuaian: ' . $invoice->catatan_penyesuaian) : 'Penyesuaian Tagihan',
                    'quantity' => 1,
                    'price'    => $penyesuaianVal,
                    'category' => $penyesuaianVal < 0 ? 'DISCOUNT' : 'OTHER',
                ];
            }

            if ($invoice->tax > 0) {
                $items[] = [
                    'name'     => 'Pajak / PPN',
                    'quantity' => 1,
                    'price'    => (float) $invoice->tax,
                    'category' => 'TAX',
                ];
            }

            if ($invoice->discount > 0) {
                $items[] = [
                    'name'     => 'Diskon Promo',
                    'quantity' => 1,
                    'price'    => -1 * (float) $invoice->discount,
                    'category' => 'DISCOUNT',
                ];
            }

            // Pastikan akumulasi items sama persis dengan total tagihan agar Xendit tidak menolak
            $itemsSum = array_sum(array_map(fn($it) => $it['price'] * $it['quantity'], $items));
            if (abs($itemsSum - (float)$invoice->total) > 0.01) {
                $items = [
                    [
                        'name'     => 'Tagihan Internet ' . $invoice->invoice_number,
                        'quantity' => 1,
                        'price'    => (float) $invoice->total,
                        'category' => 'INTERNET_SERVICE',
                    ]
                ];
            }

            $customerPayload = [
                'given_names'   => $customer->nama_lengkap ?? $customer->id_pelanggan,
                'email'         => $payerEmail,
                'mobile_number' => $customer->no_whatsapp ?: null,
            ];

            $baseUrl = $request->getSchemeAndHttpHost();
            if (empty($baseUrl) || str_contains($baseUrl, 'localhost')) {
                $baseUrl = config('app.url', 'https://stage.erlangga.net');
            }
            $successUrl = rtrim($baseUrl, '/') . '/payment/success?status=success&invoice_id=' . $invoice->id;
            $failureUrl = rtrim($baseUrl, '/') . '/payment/failure?status=failed&invoice_id=' . $invoice->id;

            $createInvoiceRequest = new \Xendit\Invoice\CreateInvoiceRequest([
                'external_id'          => $externalId,
                'amount'               => (float) $invoice->total,
                'payer_email'          => $payerEmail,
                'description'          => 'Tagihan Internet ' . $invoice->invoice_number . ' - ' . $customer->id_pelanggan,
                'invoice_duration'     => (int) $durationSeconds,
                'customer'             => $customerPayload,
                'items'                => $items,
                'success_redirect_url' => $successUrl,
                'failure_redirect_url' => $failureUrl,
            ]);

            $result = $apiInstance->createInvoice($createInvoiceRequest);

            $invoice->update([
                'xendit_invoice_id'  => $result['id'],
                'xendit_invoice_url' => $result['invoice_url']
            ]);

            return response()->json([
                'success'        => true,
                'message'        => 'Checkout payment gateway berhasil dibuat.',
                'invoice_id'     => $invoice->id,
                'invoice_number' => $invoice->invoice_number,
                'total'          => (float) $invoice->total,
                'payment_url'    => $result['invoice_url'],
            ]);
        } catch (\Throwable $e) {
            Log::error('API Mobile Xendit Creation Failed: ' . $e->getMessage(), [
                'invoice_id' => $invoice->id,
                'trace'      => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghubungkan ke Payment Gateway: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cek status pembayaran secara real-time dari Xendit
     */
    public function checkStatus(Request $request, $id)
    {
        /** @var Customer $customer */
        $customer = $request->user();
        $pppoe = $customer->pppoe;

        if (!$pppoe) {
            return response()->json(['success' => false, 'message' => 'Akun PPPoE tidak ditemukan.'], 404);
        }

        $invoice = Invoice::where('pppoe_id', $pppoe->id)->where('id', $id)->first();

        if (!$invoice) {
            return response()->json(['success' => false, 'message' => 'Faktur tidak ditemukan.'], 404);
        }

        if ($invoice->status === 'paid') {
            return response()->json([
                'success' => true,
                'status'  => 'paid',
                'message' => 'Tagihan sudah lunas terbayar.'
            ]);
        }

        if (!$invoice->xendit_invoice_id) {
            return response()->json([
                'success' => true,
                'status'  => 'unpaid',
                'message' => 'Menunggu pembayaran.'
            ]);
        }

        try {
            $secretKey = Setting::get('xendit_secret_key', config('services.xendit.secret_key'));
            \Xendit\Configuration::setXenditKey($secretKey);
            $apiInstance = new \Xendit\Invoice\InvoiceApi();
            $res = $apiInstance->getInvoiceById($invoice->xendit_invoice_id);

            $xStatus = strtoupper($res['status'] ?? '');

            if ($xStatus === 'PAID' || $xStatus === 'SETTLED') {
                $channel = !empty($res['payment_channel']) ? strtoupper($res['payment_channel']) : (!empty($res['payment_method']) ? strtoupper($res['payment_method']) : 'ONLINE');
                $payMethod = 'Xendit - ' . $channel;

                $invoice->markAsPaid($payMethod, $invoice->total, $invoice->xendit_invoice_id);

                return response()->json([
                    'success'        => true,
                    'status'         => 'paid',
                    'payment_method' => $payMethod,
                    'message'        => 'Pembayaran lunas terverifikasi.'
                ]);
            }

            if (in_array($xStatus, ['EXPIRED', 'FAILED'])) {
                $prevXenditId = $invoice->xendit_invoice_id;
                $invoice->update([
                    'xendit_invoice_url' => null,
                    'xendit_invoice_id'  => null,
                ]);

                if ($invoice->status !== 'paid' && \Illuminate\Support\Facades\Cache::add("fcm_inv_fail_{$invoice->id}_{$prevXenditId}", true, 3600)) {
                    try {
                        $reasonLabel = $xStatus === 'EXPIRED' ? 'Link pembayaran kedaluwarsa' : 'Transaksi pembayaran gagal';
                        app(\App\Services\FcmService::class)->sendInvoiceFailedNotification($invoice, $reasonLabel);
                    } catch (\Throwable $e) {
                        Log::warning("Gagal kirim FCM Invoice Failed (#{$invoice->invoice_number}): " . $e->getMessage());
                    }
                }
            }

            return response()->json([
                'success' => true,
                'status'  => strtolower($xStatus),
                'message' => 'Status pembayaran saat ini: ' . $xStatus
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal sinkronisasi status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Unduh / stream faktur invoice dalam format PDF
     * Endpoint: GET /api/invoices/{id}/export.pdf
     */
    public function exportPdf(Request $request, $id)
    {
        $invoice = Invoice::with(['pppoe.preOrder', 'pppoe.paket', 'transactions'])
            ->where('id', $id)
            ->orWhere('invoice_number', $id)
            ->first();

        if (!$invoice) {
            return response()->json([
                'success' => false,
                'message' => 'Faktur invoice tidak ditemukan.'
            ], 404);
        }

        // Wajib login customer pemilik faktur atau membawa URL bertanda tangan (signed URL) yang valid
        $user = auth('sanctum')->user() ?? $request->user();
        if ($user instanceof Customer && $user->pppoe_id) {
            if ($invoice->pppoe_id != $user->pppoe_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki hak akses untuk faktur ini.'
                ], 403);
            }
        } elseif (!$request->hasValidSignature()) {
            return response()->json([
                'success' => false,
                'message' => 'Tautan unduhan faktur tidak valid atau telah kedaluwarsa.'
            ], 403);
        }

        try {
            $pdf = Pdf::loadView('invoices.pdf', compact('invoice'));
            $fileName = ($invoice->invoice_number ?: ('invoice-' . $invoice->id)) . '.pdf';

            if ($request->query('view') === '1' || $request->query('stream') === '1') {
                return $pdf->stream($fileName);
            }

            return $pdf->download($fileName);
        } catch (\Throwable $e) {
            Log::error('Gagal export invoice PDF: ' . $e->getMessage(), [
                'invoice_id' => $id,
                'trace'      => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat dokumen PDF: ' . $e->getMessage()
            ], 500);
        }
    }
}
