<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Shortcut command khusus untuk cek & eksekusi isolir tagihan jatuh tempo
Artisan::command('billing:isolir {--dry-run : Simulasi pengecekan isolir tanpa mengubah database} {--kick : Paksa disconnect MikroTik seluruh akun terisolir}', function () {
    $this->call('billing:process', [
        '--only-isolir' => true,
        '--dry-run' => (bool) $this->option('dry-run'),
        '--kick' => (bool) $this->option('kick'),
    ]);
})->purpose('Cek tagihan jatuh tempo dan eksekusi isolir FreeRADIUS');

// Schedule billing process & auto-isolir:
// 1. Proses generate tagihan & isolir harian setiap tengah malam (00:01)
Schedule::command('billing:process')->dailyAt('00:01')->withoutOverlapping();

// 2. Pemeriksaan isolir tambahan pada siang hari (12:00)
Schedule::command('billing:process --only-isolir')->dailyAt('12:00')->withoutOverlapping();

// 3. Pemeriksaan otomatis pelanggan isolir 3 bulan tanpa pembayaran -> Non-Aktif (setiap hari jam 01:00)
Schedule::command('customer:check-overdue-isolir')->dailyAt('01:00')->withoutOverlapping();

// 4. Pengingat tagihan otomatis H-3 & H-1 jatuh tempo via WhatsApp & FCM Push (setiap pagi jam 08:30 WIB)
Schedule::command('billing:send-due-reminders')->dailyAt('08:30')->withoutOverlapping();
