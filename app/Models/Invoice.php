<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'pppoe_id',
        'invoice_number',
        'amount',
        'penyesuaian',
        'catatan_penyesuaian',
        'tax',
        'discount',
        'total',
        'status',
        'due_date',
        'billing_period',
        'payment_method',
        'xendit_invoice_id',
        'xendit_invoice_url',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'penyesuaian' => 'decimal:2',
        'tax' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function pppoe()
    {
        return $this->belongsTo(Pppoe::class, 'pppoe_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'invoice_id');
    }

    /**
     * Tampilkan periode tagihan dalam format teks ramah pengguna (contoh: "November 2026")
     */
    public function getFormattedBillingPeriodAttribute(): string
    {
        if (!empty($this->billing_period)) {
            try {
                if (preg_match('/^\d{4}-\d{2}$/', $this->billing_period)) {
                    return \Carbon\Carbon::createFromFormat('Y-m', $this->billing_period)->translatedFormat('F Y');
                }
                return $this->billing_period;
            } catch (\Throwable $e) {
                return $this->billing_period;
            }
        }

        // Fallback untuk invoice lama: gunakan bulan dan tahun created_at
        return $this->created_at ? $this->created_at->translatedFormat('F Y') : '-';
    }

    /**
     * Cek apakah faktur ini telah melewati tanggal jatuh tempo dan belum terbayar
     */
    public function isExpired(): bool
    {
        if ($this->status === 'paid') {
            return false;
        }

        return !empty($this->due_date)
            && \Carbon\Carbon::parse($this->due_date)->isPast()
            && !\Carbon\Carbon::parse($this->due_date)->isToday();
    }

    /**
     * Mark invoice as paid, update transaction, extend PPPoE active date, and restore FreeRADIUS package profile
     */
    public function markAsPaid(string $paymentMethod, $amountPaid = null, ?string $xenditPaymentId = null): bool
    {
        $wasUpdated = \Illuminate\Support\Facades\DB::transaction(function () use ($paymentMethod, $amountPaid, $xenditPaymentId) {
            $locked = static::where('id', $this->id)->lockForUpdate()->first();
            if (!$locked || $locked->status === 'paid') {
                return false;
            }

            $paidAmount = $amountPaid ?? $locked->total;

            $locked->update([
                'status' => 'paid',
                'payment_method' => $paymentMethod,
            ]);

            // Tutup invoice unpaid periode sebelumnya jika pelanggan melunasi invoice terbaru
            static::where('pppoe_id', $locked->pppoe_id)
                ->where('id', '<', $locked->id)
                ->where('status', 'unpaid')
                ->update(['status' => 'expired']);

            Transaction::create([
                'invoice_id' => $locked->id,
                'payment_method' => $paymentMethod,
                'amount_paid' => $paidAmount,
                'payment_date' => now(),
                'status' => 'success',
                'xendit_payment_id' => $xenditPaymentId,
            ]);

            return true;
        });

        if (!$wasUpdated) {
            return true;
        }

        $this->refresh();
        $this->load('pppoe.paket');
        $pppoe = $this->pppoe;

        if ($pppoe) {
            $currentAktif = $pppoe->tanggal_aktif ? \Carbon\Carbon::parse($pppoe->tanggal_aktif) : now();
            $periode = strtolower($pppoe->periode_billing ?? 'fixed');

            if ($periode === 'renewal') {
                $newAktif = $currentAktif->isPast() ? now()->addMonth() : $currentAktif->copy()->addMonth();
            } else {
                $newAktif = $currentAktif->copy()->addMonth();
                if ($newAktif->isPast()) {
                    $day = $currentAktif->day;
                    $newAktif = now()->copy()->addMonth()->setDay(min($day, now()->addMonth()->daysInMonth));
                }
            }

            $hasRemainingUnpaid = static::where('pppoe_id', $pppoe->id)
                ->where('id', '!=', $this->id)
                ->where('status', 'unpaid')
                ->exists();

            $pppoe->update([
                'status_invoice' => $hasRemainingUnpaid ? 'belum_bayar' : 'terbayar',
                'tanggal_aktif' => $newAktif,
            ]);

            // Buka isolir di FreeRADIUS & MikroTik dan pulihkan Framed-IP-Address statis
            try {
                app(\App\Services\IsolirService::class)->unIsolate($pppoe->username);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning("Gagal unIsolate di Invoice ({$pppoe->username}): " . $e->getMessage());
            }

            // Kirim Notifikasi Push FCM & In-App Pembayaran Berhasil ke Pelanggan
            try {
                app(\App\Services\FcmService::class)->sendInvoicePaidNotification($this);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning("Gagal kirim FCM Invoice Paid (#{$this->invoice_number}): " . $e->getMessage());
            }
        }

        return true;
    }
}
