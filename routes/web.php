<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\ActivityLogController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\OdpController;
use App\Http\Controllers\PreOrderController;
use App\Http\Controllers\PppoeController;
use App\Http\Controllers\PppoeAccountController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\OltController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\IsolirController;

// Public Customer Isolation Portal (Self-Service Bill & Xendit Checkout)
Route::get('/isolir', [IsolirController::class, 'index'])->name('isolir.index');
Route::post('/isolir/search', [IsolirController::class, 'search'])->name('isolir.search');
Route::post('/isolir/{invoice}/pay', [IsolirController::class, 'payXendit'])->name('isolir.pay');
Route::get('/isolir/{invoice}/status', [IsolirController::class, 'checkStatus'])->name('isolir.status');

// Halaman Callback Redirect Pembayaran Xendit (Mobile WebView & Web)
Route::get('/payment/success', function (\Illuminate\Http\Request $request) {
    return view('payments.finish', [
        'isSuccess' => true,
        'status'    => 'success',
        'title'     => 'Pembayaran Berhasil!',
        'message'   => 'Terima kasih. Pembayaran tagihan internet Anda telah kami terima dan diverifikasi.',
        'invoiceId' => $request->query('invoice_id'),
    ]);
})->name('payment.success');

Route::get('/payment/failure', function (\Illuminate\Http\Request $request) {
    $invoiceId = $request->query('invoice_id');
    if ($invoiceId && is_numeric($invoiceId)) {
        try {
            $invoice = \App\Models\Invoice::find((int) $invoiceId);
            if ($invoice && $invoice->status !== 'paid') {
                $cacheKey = 'fcm_inv_fail_' . $invoice->id . '_' . ($invoice->xendit_invoice_id ?: 'web');
                if (\Illuminate\Support\Facades\Cache::add($cacheKey, true, 600)) {
                    app(\App\Services\FcmService::class)->sendInvoiceFailedNotification($invoice, 'Pembayaran dibatalkan atau gagal di gateway');
                }
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Gagal kirim FCM /payment/failure: ' . $e->getMessage());
        }
    }

    return view('payments.finish', [
        'isSuccess' => false,
        'status'    => 'failed',
        'title'     => 'Pembayaran Belum Berhasil',
        'message'   => 'Sesi pembayaran telah berakhir, dibatalkan, atau gagal diproses.',
        'invoiceId' => $invoiceId,
    ]);
})->name('payment.failure');

Route::get('/', function (\Illuminate\Http\Request $request) {
    if (str_starts_with($request->getHost(), 'isolir.') || $request->getHost() === 'isolir.erlangga.net') {
        return app(IsolirController::class)->index($request);
    }
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/magic-login', [AuthController::class, 'magicLogin']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth.custom'])->group(function () {
    // Changelogs & Version Milestones (All Roles)
    Route::get('/changelogs', [\App\Http\Controllers\ChangelogController::class, 'index'])->name('changelogs.index');

    // Routes accessible by Admin and Teknisi
    Route::get('/pppoe', [PppoeController::class, 'index'])->name('pppoe.index');
    Route::get('/pppoe-sessions', [\App\Http\Controllers\PppoeSessionController::class, 'index'])->name('pppoe_sessions.index');
    Route::get('/pppoe-sessions/user-detail', [\App\Http\Controllers\PppoeSessionController::class, 'userDetail'])->name('pppoe_sessions.user_detail');
    Route::get('/pppoe-sessions/user-history', [\App\Http\Controllers\PppoeSessionController::class, 'userHistory'])->name('pppoe_sessions.user_history');
    Route::get('/pppoe-sessions/{id}', [\App\Http\Controllers\PppoeSessionController::class, 'show'])->name('pppoe_sessions.show');

    // Routes only for Administrator
    Route::middleware(['admin'])->group(function () {
        // Asset Management
        Route::prefix('assets')->name('assets.')->group(function () {
            Route::get('/', [AssetController::class, 'index'])->name('index');
            Route::post('/', [AssetController::class, 'store'])->name('store');
            Route::put('/{asset}', [AssetController::class, 'update'])->name('update');
            Route::delete('/{asset}', [AssetController::class, 'destroy'])->name('destroy');
            Route::get('/transactions', [AssetController::class, 'transactions'])->name('transactions');
            Route::post('/transactions', [AssetController::class, 'storeTransaction'])->name('transactions.store');
            Route::get('/export', [AssetController::class, 'export'])->name('export');
        });

        // Manage PPPoE Accounts
        Route::get('/pppoe-accounts', [\App\Http\Controllers\PppoeAccountController::class, 'index'])->name('pppoe_accounts.index');
        Route::get('/pppoe-accounts/next-ip', [\App\Http\Controllers\PppoeAccountController::class, 'getNextIp'])->name('pppoe_accounts.next_ip');
        Route::post('/pppoe-accounts/sync-radius', [\App\Http\Controllers\PppoeAccountController::class, 'syncRadius'])->name('pppoe_accounts.sync_radius');
        Route::post('/pppoe-accounts', [\App\Http\Controllers\PppoeAccountController::class, 'store'])->name('pppoe_accounts.store');
        Route::put('/pppoe-accounts/{pppoe}', [\App\Http\Controllers\PppoeAccountController::class, 'update'])->name('pppoe_accounts.update');
        Route::delete('/pppoe-accounts/{pppoe}', [\App\Http\Controllers\PppoeAccountController::class, 'destroy'])->name('pppoe_accounts.destroy');
        Route::post('/pppoe-accounts/{pppoe}/isolir', [\App\Http\Controllers\PppoeAccountController::class, 'isolir'])->name('pppoe_accounts.isolir');
        Route::post('/pppoe-accounts/{pppoe}/buka-isolir', [\App\Http\Controllers\PppoeAccountController::class, 'bukaIsolir'])->name('pppoe_accounts.buka_isolir');

        // GenieACS / TR-069 ONT Management
        Route::prefix('genieacs')->name('genieacs.')->group(function () {
            Route::get('/', [\App\Http\Controllers\GenieAcsController::class, 'index'])->name('index');
            Route::get('/{id}', [\App\Http\Controllers\GenieAcsController::class, 'show'])->name('show');
            Route::post('/{id}/wifi', [\App\Http\Controllers\GenieAcsController::class, 'updateWifi'])->name('update_wifi');
            Route::post('/{id}/reboot', [\App\Http\Controllers\GenieAcsController::class, 'reboot'])->name('reboot');
            Route::post('/{id}/refresh', [\App\Http\Controllers\GenieAcsController::class, 'refresh'])->name('refresh');
        });
        
        // Manage Paket
        Route::get('/pakets', [\App\Http\Controllers\PaketController::class, 'index'])->name('pakets.index');
        Route::post('/pakets', [\App\Http\Controllers\PaketController::class, 'store'])->name('pakets.store');
        Route::post('/pakets/migrate', [\App\Http\Controllers\PaketController::class, 'migrateCustomers'])->name('pakets.migrate');
        Route::put('/pakets/{paket}', [\App\Http\Controllers\PaketController::class, 'update'])->name('pakets.update');
        Route::delete('/pakets/{paket}', [\App\Http\Controllers\PaketController::class, 'destroy'])->name('pakets.destroy');
        Route::post('/pakets/sync-to-mikrotik', [\App\Http\Controllers\PaketController::class, 'syncToMikrotik'])->name('pakets.sync_to_mikrotik');
        
        // Invoices
        Route::get('/invoices', [\App\Http\Controllers\InvoiceController::class, 'index'])->name('invoices.index');

        // NAS / Router
        Route::resource('nas', \App\Http\Controllers\NasController::class)->except(['create', 'show', 'edit']);
        Route::get('/invoices/{pppoe}', [\App\Http\Controllers\InvoiceController::class, 'show'])->name('invoices.show');
        Route::get('/invoices/{invoice}/print', [\App\Http\Controllers\InvoiceController::class, 'print'])->name('invoices.print');
        Route::post('/invoices/{pppoe}/generate-single', [\App\Http\Controllers\InvoiceController::class, 'generateSingle'])->name('invoices.generate_single');
        Route::post('/invoices/{invoice}/adjust', [\App\Http\Controllers\InvoiceController::class, 'adjustInvoice'])->name('invoices.adjust');
        Route::post('/invoices/{pppoe}/set-next-adjustment', [\App\Http\Controllers\InvoiceController::class, 'setNextAdjustment'])->name('invoices.set_next_adjustment');
        Route::match(['POST', 'DELETE'], '/invoices/{pppoe}/clear-next-adjustment', [\App\Http\Controllers\InvoiceController::class, 'clearNextAdjustment'])->name('invoices.clear_next_adjustment');
        Route::post('/invoices/{invoice}/pay-manual', [\App\Http\Controllers\InvoiceController::class, 'payManual'])->name('invoices.pay_manual');
        Route::post('/invoices/{invoice}/pay-xendit', [\App\Http\Controllers\InvoiceController::class, 'payXendit'])->name('invoices.pay_xendit');
        Route::post('/invoices/{invoice}/sync-xendit', [\App\Http\Controllers\InvoiceController::class, 'syncXendit'])->name('invoices.sync_xendit');
        // Transactions
        Route::get('/transactions', [\App\Http\Controllers\TransactionController::class, 'index'])->name('transactions.index');

        // WhatsApp Center (Chat CS & Invoice Messaging)
        Route::get('/whatsapp', [\App\Http\Controllers\WhatsAppController::class, 'index'])->name('whatsapp.index');
        Route::get('/whatsapp/contacts', [\App\Http\Controllers\WhatsAppController::class, 'getContacts'])->name('whatsapp.contacts');
        Route::get('/whatsapp/conversation/{phone}', [\App\Http\Controllers\WhatsAppController::class, 'getConversation'])->name('whatsapp.conversation');
        Route::post('/whatsapp/send', [\App\Http\Controllers\WhatsAppController::class, 'sendMessage'])->name('whatsapp.send');
        Route::put('/whatsapp/messages/{message}', [\App\Http\Controllers\WhatsAppController::class, 'updateMessage'])->name('whatsapp.message.update');
        Route::delete('/whatsapp/messages/{message}', [\App\Http\Controllers\WhatsAppController::class, 'deleteMessage'])->name('whatsapp.message.delete');
        Route::post('/whatsapp/send-invoice', [\App\Http\Controllers\WhatsAppController::class, 'sendInvoice'])->name('whatsapp.send_invoice');
        Route::get('/whatsapp/preview-invoice/{invoice}', [\App\Http\Controllers\WhatsAppController::class, 'previewInvoiceText'])->name('whatsapp.preview_invoice');

        // Super Admin - Xendit XenPlatform Disbursements / Withdrawal
        Route::get('/withdrawals', [\App\Http\Controllers\WithdrawalController::class, 'index'])->name('withdrawals.index');
        Route::post('/withdrawals/send-otp', [\App\Http\Controllers\WithdrawalController::class, 'sendOtp'])->name('withdrawals.send_otp');
        Route::post('/withdrawals/request', [\App\Http\Controllers\WithdrawalController::class, 'withdraw'])->name('withdrawals.withdraw');
        Route::get('/withdrawals/{withdrawal}/sync', [\App\Http\Controllers\WithdrawalController::class, 'syncStatus'])->name('withdrawals.sync');

        // Super Admin - Saved Bank Accounts Management
        Route::post('/bank-accounts', [\App\Http\Controllers\BankAccountController::class, 'store'])->name('bank_accounts.store');
        Route::put('/bank-accounts/{bankAccount}', [\App\Http\Controllers\BankAccountController::class, 'update'])->name('bank_accounts.update');
        Route::delete('/bank-accounts/{bankAccount}', [\App\Http\Controllers\BankAccountController::class, 'destroy'])->name('bank_accounts.destroy');
        Route::post('/bank-accounts/{bankAccount}/set-default', [\App\Http\Controllers\BankAccountController::class, 'setDefault'])->name('bank_accounts.set_default');

        // Data Migration / Import & Backup
        Route::get('/migration', [\App\Http\Controllers\MigrationController::class, 'index'])->name('migration.index');
        Route::get('/migration/backup/{type}', [\App\Http\Controllers\MigrationController::class, 'backup'])->name('migration.backup');
        Route::get('/migration/backup/download/{id}', [\App\Http\Controllers\MigrationController::class, 'downloadBackup'])->name('migration.backup.download');
        Route::delete('/migration/backup/{id}', [\App\Http\Controllers\MigrationController::class, 'deleteBackup'])->name('migration.backup.delete');
        Route::post('/migration/import', [\App\Http\Controllers\MigrationController::class, 'import'])->name('migration.import');
        Route::post('/migration/reset', [\App\Http\Controllers\MigrationController::class, 'reset'])->name('migration.reset');

        // System Settings (MikroTik, OLT, RADIUS, Xendit)
        Route::get('/settings', [\App\Http\Controllers\SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [\App\Http\Controllers\SettingController::class, 'update'])->name('settings.update');
        Route::post('/settings/test-connection', [\App\Http\Controllers\SettingController::class, 'testConnection'])->name('settings.test_connection');

        // Broadcast & Pemberitahuan Pelanggan (Firebase FCM & In-App)
        Route::match(['delete', 'post'], 'broadcasts/{broadcast}', [\App\Http\Controllers\BroadcastNotificationController::class, 'destroy'])->name('broadcasts.destroy');
        Route::match(['delete', 'post'], 'broadcasts', [\App\Http\Controllers\BroadcastNotificationController::class, 'destroy'])->name('broadcasts.destroy.direct');
        Route::resource('broadcasts', \App\Http\Controllers\BroadcastNotificationController::class)->only(['index', 'store']);

        // Promosi & Banner Iklan Mobile (Layanan Pelanggan)
        Route::post('/banners/{banner}/toggle-status', [\App\Http\Controllers\BannerController::class, 'toggleStatus'])->name('banners.toggle_status');
        Route::resource('banners', \App\Http\Controllers\BannerController::class)->except(['create', 'show', 'edit']);

        // Sinkronisasi Paket & Aksi Sensitif Pelanggan (Administrator only)
        Route::post('/paket/sync-mikrotik', [App\Http\Controllers\PaketController::class, 'syncFromMikrotik'])->name('paket.sync');
        Route::post('/customers/{id}/restore', [CustomerController::class, 'restore'])->name('customers.restore');
        Route::delete('/customers/{id}/force-delete', [CustomerController::class, 'forceDelete'])->name('customers.force_delete');
        Route::post('/customers/{customer}/isolir', [CustomerController::class, 'isolir'])->name('customers.isolir');
        Route::post('/customers/{customer}/buka-isolir', [CustomerController::class, 'bukaIsolir'])->name('customers.buka_isolir');
        Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');
    });

    // Keuangan Teknisi
    Route::get('/keuangan/teknisi', [FinanceController::class, 'index'])->name('finance.index');
    Route::get('/keuangan/teknisi/export', [FinanceController::class, 'export'])->name('finance.export');

    // Modul Kasbon (Teknisi, Sales, Admin & Super Admin)
    Route::get('/keuangan/kasbon', [App\Http\Controllers\KasbonController::class, 'index'])->name('kasbons.index');
    Route::post('/kasbons', [App\Http\Controllers\KasbonController::class, 'store'])->name('kasbons.store');
    Route::put('/kasbons/{id}', [App\Http\Controllers\KasbonController::class, 'update'])->name('kasbons.update');
    Route::post('/kasbons/{id}/approve', [App\Http\Controllers\KasbonController::class, 'approve'])->name('kasbons.approve');
    Route::post('/kasbons/{id}/reject', [App\Http\Controllers\KasbonController::class, 'reject'])->name('kasbons.reject');
    Route::delete('/kasbons/{id}', [App\Http\Controllers\KasbonController::class, 'destroy'])->name('kasbons.destroy');

    // Rute untuk FTTH - Manajemen ODP
    Route::get('/odp', [OdpController::class, 'index'])->name('odp.index');
    Route::post('/odp', [OdpController::class, 'store'])->name('odp.store');
    Route::put('/odp/{id}', [OdpController::class, 'update'])->name('odp.update');
    Route::delete('/odp/{id}', [OdpController::class, 'destroy'])->name('odp.destroy');

    Route::get('/olt', [OltController::class, 'index'])->name('olt.index');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboards.index');
    Route::get('/accounts', [AccountController::class, 'index'])->name('accounts.index');
    Route::post('/accounts', [AccountController::class, 'store'])->name('accounts.store');
    Route::put('/accounts/{user}', [AccountController::class, 'update'])->name('accounts.update');
    Route::post('/accounts/{user}/toggle-status', [AccountController::class, 'toggleStatus'])->name('accounts.toggleStatus');
    Route::delete('/accounts/{user}', [AccountController::class, 'destroy'])->name('accounts.destroy');
    Route::get('/accounts/{user}/2fa/show', [AccountController::class, 'show2FA'])->name('admin.users.2fa.show');
    Route::post('/accounts/{user}/2fa/reset', [AccountController::class, 'reset2FA'])->name('admin.users.2fa.reset');
    Route::get('/activity-log', [ActivityLogController::class, 'index'])->name('activitylog.index');
    Route::get('/activity-logs/notifications', [ActivityLogController::class, 'getNotifications'])->name('activitylog.notifications');
    Route::get('/activity-logs/export', [ActivityLogController::class, 'export'])->name('activitylog.export');

    Route::get('/laporan/preorder', [ActivityLogController::class, 'laporanPreOrder'])->name('activitylog.preorder');
    Route::get('/laporan/preorder/export', [ActivityLogController::class, 'exportPreOrder'])->name('activitylog.preorder.export');

    Route::get('/laporan/aktivasi', [ActivityLogController::class, 'laporanAktivasi'])->name('activitylog.aktivasi');
    Route::get('/laporan/aktivasi/export', [ActivityLogController::class, 'exportAktivasi'])->name('activitylog.aktivasi.export');

    Route::get('/laporan/aktivasi-sales', [ActivityLogController::class, 'laporanAktivasiSales'])->name('activitylog.aktivasi_sales');
    Route::get('/laporan/aktivasi-sales/export', [ActivityLogController::class, 'exportAktivasiSales'])->name('activitylog.aktivasi_sales.export');

    // Laporan Maintenance (Selesai)
    Route::get('/laporan/maintenance', [ActivityLogController::class, 'laporanMaintenance'])->name('activitylog.maintenance');
    Route::get('/laporan/maintenance/export', [ActivityLogController::class, 'exportMaintenance'])->name('activitylog.maintenance.export');

    Route::get('/maintenances', [MaintenanceController::class, 'index'])->name('maintenances.index');
    Route::get('/maintenances/customer/{id}', [MaintenanceController::class, 'getCustomerData']);
    Route::post('/maintenances', [MaintenanceController::class, 'store'])->name('maintenances.store');
    Route::post('/maintenances/{id}/complete', [MaintenanceController::class, 'complete'])->name('maintenances.complete');
    Route::delete('/maintenances/{id}', [MaintenanceController::class, 'destroy'])->name('maintenances.destroy');

    Route::post('/location/update', [LocationController::class, 'update'])->name('location.update');
    Route::get('/tracking', [LocationController::class, 'showTrackingMap'])->name('accounts.tracking');
    Route::get('/locations/all', [LocationController::class, 'getAllLocations'])->name('api.locations.all');
    Route::get('/locations/{user}', [LocationController::class, 'getUserLocation'])->name('api.locations.user');

    // Rute untuk Pre-Order & Waiting List Ekspansi
    Route::get('/pre-orders/waiting-list', [PreOrderController::class, 'waitingList'])->name('pre_orders.waiting_list');
    Route::get('/pre-orders', [PreOrderController::class, 'index'])->name('pre_orders.index');
    Route::post('/pre-orders', [PreOrderController::class, 'store'])->name('pre_orders.store');
    Route::put('/pre-orders/{preOrder}', [PreOrderController::class, 'update'])->name('pre_orders.update');
    Route::delete('/pre-orders/{preOrder}', [PreOrderController::class, 'destroy'])->name('pre_orders.destroy');
    Route::post('pre-orders/{preOrder}/unspek', [PreOrderController::class, 'unspek'])->name('pre_orders.unspek');
    Route::post('pre-orders/{preOrder}/approve-unspek', [PreOrderController::class, 'approveUnspek'])->name('pre_orders.approve_unspek');
    Route::post('pre-orders/{preOrder}/reopen-unspek', [PreOrderController::class, 'reopenUnspek'])->name('pre_orders.reopen_unspek');

    // Rute untuk Modul Pelanggan Aktif (Akses untuk Sales, Teknisi & Admin sesuai otorisasi controller)
    Route::get('customers/active-list', [CustomerController::class, 'activeList'])->name('customers.active_list');
    Route::get('customers/{customer}/acs-status', [CustomerController::class, 'acsStatus'])->name('customers.acs_status');
    Route::get('customers/isolir/export', [CustomerController::class, 'exportIsolir'])->name('customers.export_isolir');

    // Internal Web AJAX APIs (Protected by Web Session Auth)
    Route::prefix('api')->group(function () {
        // PPPoE Monitoring & Data (Admin & Teknisi)
        Route::prefix('pppoe')->group(function () {
            Route::get('/active', [PppoeController::class, 'active']);
            Route::get('/data', [PppoeController::class, 'data'])->name('pppoe.data');
            Route::get('/realtime-traffic', [PppoeController::class, 'traffic'])->name('pppoe.traffic');
            Route::post('/remote-tunnel', [PppoeController::class, 'remoteTunnel'])->name('pppoe.remote_tunnel');
        });

        // OLT Telemetry & Monitoring (Admin & Teknisi)
        Route::prefix('olt')->group(function () {
            Route::get('/dashboard-data', [OltController::class, 'getDashboardData']);
            Route::get('/onu-details', [OltController::class, 'getOnuDetails']);
        });

        // MikroTik & OLT Config Actions (Administrator only)
        Route::middleware(['admin'])->group(function () {
            Route::post('/olt/check-next-id', [OltController::class, 'checkNextOnuId']);
            Route::post('/olt/connect', [OltController::class, 'connectTerminal']);
            Route::post('/olt/verify-login', [OltController::class, 'verifyLogin']);
            Route::post('/olt/execute', [OltController::class, 'executeScript']);
        });
    });

    Route::resource('customers', CustomerController::class)->except(['create', 'edit', 'show', 'destroy']);
});
