<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Customer;
use Illuminate\Http\Request;
use App\Models\PreOrder;
use App\Models\User;
use App\Models\Maintenance;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // 1. Data Dasar & Log Aktivitas
        $logs = collect();
        if ($user->isAdmin()) {
            $logs = ActivityLog::latest()->take(10)->get();
        }

        // Custom Billing Cycle: 29th to 28th
        $today = Carbon::now();
        if ($today->day >= 29) {
            $startOfMonth = $today->copy()->startOfDay()->day(29);
            $endOfMonth = $today->copy()->addMonth()->startOfDay()->day(28)->endOfDay();
        } else {
            $startOfMonth = $today->copy()->subMonth()->startOfDay()->day(29);
            $endOfMonth = $today->copy()->startOfDay()->day(28)->endOfDay();
        }

        $startOfPreviousMonth = $startOfMonth->copy()->subMonth();
        $endOfPreviousMonth = $endOfMonth->copy()->subMonth();

        $currentPeriodLabel = $startOfMonth->translatedFormat('d M Y') . ' - ' . $endOfMonth->translatedFormat('d M Y');
        $previousPeriodLabel = $startOfPreviousMonth->translatedFormat('d M Y') . ' - ' . $endOfPreviousMonth->translatedFormat('d M Y');

        // 2. Query PO Umum
        $poQueryThisMonth = PreOrder::whereBetween('created_at', [$startOfMonth, $endOfMonth]);
        $poQueryPreviousMonth = PreOrder::whereBetween('created_at', [$startOfPreviousMonth, $endOfPreviousMonth]);

        if ($user->jabatan === 'Sales') {
            $poQueryThisMonth->where('id_sales', $user->id);
            $poQueryPreviousMonth->where('id_sales', $user->id);
        }

        $totalPoThisMonth = $poQueryThisMonth->count();
        $totalPoPreviousMonth = $poQueryPreviousMonth->count();

        // 3. Query Aktivasi & Pending Umum
        $activatedPOIds = Customer::pluck('pre_order_id');
        $totalAktivasiThisMonthQuery = Customer::whereBetween('created_at', [$startOfMonth, $endOfMonth]);
        $totalPendingThisMonthQuery = PreOrder::whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->whereNotIn('id', $activatedPOIds);

        if ($user->jabatan === 'Sales') {
            $totalAktivasiThisMonthQuery->whereHas('preorder', function ($query) use ($user) {
                $query->where('id_sales', $user->id);
            });
            $totalPendingThisMonthQuery->where('id_sales', $user->id);
        }

        $totalAktivasiThisMonth = $totalAktivasiThisMonthQuery->count();
        $totalPendingThisMonth = $totalPendingThisMonthQuery->count();

        // 4. Perhitungan Persentase
        $percentageChange = 0;
        if ($totalPoPreviousMonth > 0) {
            $percentageChange = (($totalPoThisMonth - $totalPoPreviousMonth) / $totalPoPreviousMonth) * 100;
        } elseif ($totalPoThisMonth > 0) {
            $percentageChange = 100;
        }

        // 4.1 Maintenance Selesai Global (Untuk Admin)
        $totalMaintenanceSelesaiBulanIni = Maintenance::where('status', 'Selesai')
            ->whereBetween('completed_at', [$startOfMonth, $endOfMonth])
            ->count();

        // 5. Inisialisasi Ringkasan Tagihan & Status Jaringan (Super Admin & Admin)
        $totalInvoiceLunasBulanIni = 0;
        $nominalInvoiceLunasBulanIni = 0;
        $totalInvoiceBelumLunasBulanIni = 0;
        $nominalInvoiceBelumLunasBulanIni = 0;
        $totalAllUnpaid = 0;
        $nominalAllUnpaid = 0;
        $totalPelangganAktif = 0;
        $totalOnlineAll = 0;
        $totalOfflineAll = 0;
        $totalIsolirAll = 0;

        // 5.1 Inisialisasi Variabel Chart
        $mChartLabels = []; $mChartValues = []; $mDonutLabels = []; $mDonutValues = [];
        $aChartLabels = []; $aChartValues = []; $aDonutLabels = []; $aDonutValues = [];
        $sChartLabels = []; $sChartActivated = []; $sChartPending = [];

        // 6. Logika Admin: Fetch Stats
        if ($user->isAdmin()) {
            $thisMonth = Carbon::now()->month;
            $thisYear = Carbon::now()->year;
            $currentPeriod = Carbon::now()->format('Y-m');

            // --- STATS RINGKASAN TAGIHAN & JARINGAN (ADMIN) ---
            // 1. Invoice Lunas Bulan Ini
            $lunasQuery = \App\Models\Invoice::where('status', 'paid')
                ->where(function ($q) use ($currentPeriod, $thisMonth, $thisYear) {
                    $q->where('billing_period', $currentPeriod)
                      ->orWhere(function ($sq) use ($thisMonth, $thisYear) {
                          $sq->whereMonth('created_at', $thisMonth)
                             ->whereYear('created_at', $thisYear);
                      })
                      ->orWhere(function ($sq) use ($thisMonth, $thisYear) {
                          $sq->whereMonth('updated_at', $thisMonth)
                             ->whereYear('updated_at', $thisYear);
                      })
                      ->orWhereHas('transactions', function ($tq) use ($thisMonth, $thisYear) {
                          $tq->where('status', 'success')
                             ->whereMonth('payment_date', $thisMonth)
                             ->whereYear('payment_date', $thisYear);
                      });
                });
            $totalInvoiceLunasBulanIni = $lunasQuery->count();
            $nominalInvoiceLunasBulanIni = (float) $lunasQuery->sum('total');

            // 2. Invoice Belum Lunas Bulan Ini
            $belumLunasQuery = \App\Models\Invoice::where('status', 'unpaid')
                ->where(function ($q) use ($currentPeriod, $thisMonth, $thisYear) {
                    $q->where('billing_period', $currentPeriod)
                      ->orWhere(function ($sq) use ($thisMonth, $thisYear) {
                          $sq->whereMonth('created_at', $thisMonth)
                             ->whereYear('created_at', $thisYear);
                      })
                      ->orWhere(function ($sq) use ($thisMonth, $thisYear) {
                          $sq->whereMonth('due_date', $thisMonth)
                             ->whereYear('due_date', $thisYear);
                      });
                });
            $totalInvoiceBelumLunasBulanIni = $belumLunasQuery->count();
            $nominalInvoiceBelumLunasBulanIni = (float) $belumLunasQuery->sum('total');

            $totalAllUnpaid = \App\Models\Invoice::where('status', 'unpaid')->count();
            $nominalAllUnpaid = (float) \App\Models\Invoice::where('status', 'unpaid')->sum('total');

            // 3. Status Pelanggan: Aktif (terhubung ke akun PPPoE), Online, Isolir, Offline
            $activePppoeUsernames = \App\Models\Pppoe::pluck('username')->filter()->values()->all();

            $activeCustomerBase = Customer::withoutTrashed()
                ->where(function ($q) {
                    $q->whereNull('status_pelanggan')
                      ->orWhere('status_pelanggan', '!=', 'non_aktif');
                });

            $totalPelangganAktif = !empty($activePppoeUsernames)
                ? (clone $activeCustomerBase)->whereIn('pppoe_username', $activePppoeUsernames)->count()
                : 0;

            // Cek MikroTik Active Connections (Cache 25s dengan fallback fetch live jika cache kosong)
            $pppoeData = Cache::get('mikrotik_pppoe_active');
            if (!$pppoeData || !isset($pppoeData['success']) || !$pppoeData['success']) {
                try {
                    $pppoeData = app(\App\Services\MikroTikService::class)->getPppoeActive();
                    if ($pppoeData && isset($pppoeData['success']) && $pppoeData['success']) {
                        Cache::put('mikrotik_pppoe_active', $pppoeData, 25);
                    }
                } catch (\Throwable $e) {}
            }

            $activeUsernames = ($pppoeData && isset($pppoeData['success']) && $pppoeData['success'])
                ? collect($pppoeData['data'])->pluck('name')->toArray()
                : [];

            $mikrotikIsolirUsernames = [];
            if (!empty($pppoeData['data'])) {
                $mikrotikIsolirUsernames = collect($pppoeData['data'])
                    ->filter(fn($item) => str_starts_with($item['address'] ?? '', '172.30.'))
                    ->pluck('name')
                    ->toArray();
            }

            $dbIsolirUsernames = \App\Models\Pppoe::where('is_isolir', true)->pluck('username')->toArray();
            $allIsolirUsernames = array_unique(array_merge($dbIsolirUsernames, $mikrotikIsolirUsernames));

            $totalIsolirAll = !empty($allIsolirUsernames)
                ? (clone $activeCustomerBase)->whereIn('pppoe_username', $allIsolirUsernames)->count()
                : 0;
            if ($totalIsolirAll === 0 && !empty($allIsolirUsernames)) {
                $totalIsolirAll = count($allIsolirUsernames);
            }
            $totalIsolirAll = max($totalIsolirAll, count($dbIsolirUsernames));

            if (!empty($activeUsernames) && !empty($activePppoeUsernames)) {
                $onlinePppoeUsernames = array_values(array_intersect($activeUsernames, $activePppoeUsernames));
                $totalOnlineAll = !empty($onlinePppoeUsernames)
                    ? (clone $activeCustomerBase)->whereIn('pppoe_username', $onlinePppoeUsernames)->count()
                    : 0;
            } else {
                $totalOnlineAll = 0;
            }
            $totalOfflineAll = max(0, $totalPelangganAktif - $totalOnlineAll);

            // Tren Aktivasi Mingguan (Sabtu - Jumat)
            $mostRecentFriday = Carbon::now()->isFriday() ? Carbon::now() : Carbon::now()->previous(Carbon::FRIDAY);
            for ($i = 4; $i >= 0; $i--) {
                $endOfPeriod = $mostRecentFriday->copy()->subWeeks($i);
                $startOfPeriod = $endOfPeriod->copy()->subDays(6);
                
                $label = $startOfPeriod->translatedFormat('d M') . ' - ' . $endOfPeriod->translatedFormat('d M');
                $aChartLabels[] = $label;
                $aChartValues[] = Customer::withTrashed()->whereBetween('created_at', [
                    $startOfPeriod->startOfDay(),
                    $endOfPeriod->endOfDay()
                ])->count();
            }

            // Top Teknisi Aktivasi (Bulan Ini)
            $activations = Customer::withTrashed()->whereMonth('created_at', $thisMonth)
                ->whereYear('created_at', $thisYear)
                ->get();

            $techPoints = [];
            foreach ($activations as $act) {
                if ($act->id_teknisi) {
                    $techPoints[$act->id_teknisi] = ($techPoints[$act->id_teknisi] ?? 0) + 1;
                }
                if (!empty($act->partner_ids)) {
                    $pIds = is_array($act->partner_ids) ? $act->partner_ids : json_decode($act->partner_ids, true);
                    if (is_array($pIds)) {
                        foreach ($pIds as $pid) {
                            $techPoints[$pid] = ($techPoints[$pid] ?? 0) + 1;
                        }
                    }
                }
            }

            arsort($techPoints);
            $topActIds = array_slice(array_keys($techPoints), 0, 5);
            $topActUsers = User::whereIn('id', $topActIds)->get()->keyBy('id');

            foreach ($topActIds as $tid) {
                $aDonutLabels[] = $topActUsers[$tid]->nama_lengkap ?? 'Unknown';
                $aDonutValues[] = $techPoints[$tid];
            }

            // Top Sales
            $salesPerform = PreOrder::whereMonth('created_at', $thisMonth)
                ->whereYear('created_at', $thisYear)
                ->with('sales')
                ->get()
                ->groupBy('id_sales')
                ->map(function($group) use ($activatedPOIds) {
                    return [
                        'name' => $group->first()->sales->nama_lengkap ?? 'Unknown',
                        'activated' => $group->filter(fn($po) => $activatedPOIds->contains($po->id))->count(),
                        'pending' => $group->filter(fn($po) => !$activatedPOIds->contains($po->id))->count(),
                        'total' => $group->count()
                    ];
                })
                ->sortByDesc('total')
                ->take(5);

            foreach ($salesPerform as $sp) {
                $sChartLabels[] = $sp['name'];
                $sChartActivated[] = $sp['activated'];
                $sChartPending[] = $sp['pending'];
            }

            // Maintenance Trends
            $daysInMonth = Carbon::now()->daysInMonth;
            for ($i = 1; $i <= $daysInMonth; $i++) {
                $date = Carbon::now()->day($i);
                $mChartLabels[] = $date->translatedFormat('d M');
                $mChartValues[] = Maintenance::whereDate('created_at', $date->toDateString())->count();
            }

            // Maintenance Top Teknisi
            $mTop = Maintenance::where('status', 'Selesai')
                ->whereMonth('completed_at', $thisMonth)
                ->whereYear('completed_at', $thisYear)
                ->with('teknisiEksekutor')
                ->get()
                ->groupBy('id_teknisi_eksekutor')
                ->map(fn($g) => [
                    'name' => $g->first()->teknisiEksekutor->nama_lengkap ?? 'Unknown',
                    'count' => $g->count()
                ])
                ->sortByDesc('count')
                ->take(5);
            $mDonutLabels = $mTop->pluck('name')->toArray();
            $mDonutValues = $mTop->pluck('count')->toArray();
        }

        // 7. Inisialisasi Variabel Teknisi
        $aktivasiMingguIni = 0;
        $aktivasiBulanIni = 0;
        $personalMaintenanceSelesaiBulanIni = 0;
        $statsMaintenance = ['alone' => 0, 'pair' => 0, 'trio' => 0, 'total' => 0];
        $statsAktivasi = ['alone' => 0, 'pair' => 0, 'trio' => 0, 'total' => 0];

        // --- STATS KHUSUS SALES ---
        $totalPelangganSaya = 0;
        $totalIsolirSaya = 0;

        if ($user->jabatan === 'Sales' || $user->isAdmin()) {
            $myCustomersQuery = Customer::query();
            if ($user->jabatan === 'Sales') {
                $myCustomersQuery->where('id_sales', $user->id);
            }
            $totalPelangganSaya = $myCustomersQuery->count();

            // Hitung Isolir
            $pppoeData = Cache::get('mikrotik_pppoe_active');

            if ($pppoeData && isset($pppoeData['success']) && $pppoeData['success']) {
                $isolirUsernames = collect($pppoeData['data'])
                    ->filter(fn($item) => str_starts_with($item['address'] ?? '', '172.30.'))
                    ->pluck('name')
                    ->toArray();

                if (!empty($isolirUsernames)) {
                    $isolirSayaQuery = Customer::whereIn('pppoe_username', $isolirUsernames);
                    if ($user->jabatan === 'Sales') {
                        $isolirSayaQuery->where('id_sales', $user->id);
                    }
                    $totalIsolirSaya = $isolirSayaQuery->count();
                }
            }
        }

        // 8. Logika Kasbon Khusus Sales
        $totalKasbonSalesBulanIni = 0;
        if ($user->jabatan === 'Sales') {
            $totalKasbonSalesBulanIni = \App\Models\Kasbon::where('user_id', $user->id)
                ->where('status', 'approved')
                ->whereMonth('tanggal', Carbon::now()->month)
                ->whereYear('tanggal', Carbon::now()->year)
                ->sum('nominal');
        }

        // 9. Logika Khusus Teknisi
        $totalKasbonTeknisiMingguIni = 0;
        if ($user->jabatan === 'Teknisi') {
            // Periode Sabtu - Jumat (Untuk Aktivasi & Kasbon)
            $startOfWeekSat = Carbon::now()->isSaturday() ? Carbon::now()->startOfDay() : Carbon::now()->previous(Carbon::SATURDAY)->startOfDay();
            $endOfWeekFri = $startOfWeekSat->copy()->addDays(6)->endOfDay();

            $totalKasbonTeknisiMingguIni = \App\Models\Kasbon::where('user_id', $user->id)
                ->where('status', 'approved')
                ->whereBetween('tanggal', [$startOfWeekSat->format('Y-m-d'), $endOfWeekFri->format('Y-m-d')])
                ->sum('nominal');

            // 1. Maintenance Selesai SAYA (Bulan Berjalan: 29 - 28)
            $maintenancesMonthly = Maintenance::where('status', 'Selesai')
                ->where('id_teknisi_eksekutor', $user->id)
                ->whereBetween('completed_at', [$startOfMonth, $endOfMonth])
                ->get();

            $statsMaintenance = [
                'alone' => 0,
                'pair' => 0,
                'trio' => 0,
                'total' => $maintenancesMonthly->count()
            ];

            foreach ($maintenancesMonthly as $m) {
                $partnerCount = 0;
                if (!empty($m->partner_ids)) {
                    $pIds = is_array($m->partner_ids) ? $m->partner_ids : json_decode($m->partner_ids, true);
                    $partnerCount = is_array($pIds) ? count($pIds) : 0;
                }
                if ($partnerCount === 0) $statsMaintenance['alone']++;
                elseif ($partnerCount === 1) $statsMaintenance['pair']++;
                elseif ($partnerCount >= 2) $statsMaintenance['trio']++;
            }

            // 2. Aktivasi PO Selesai SAYA (Sabtu - Jumat)
            $activationsWeekly = Customer::whereBetween('created_at', [$startOfWeekSat, $endOfWeekFri])
                ->where(function ($query) use ($user) {
                    $query->where('id_teknisi', $user->id)
                        ->orWhereJsonContains('partner_ids', (string)$user->id);
                })->get();

            $statsAktivasi = [
                'alone' => 0,
                'pair' => 0,
                'trio' => 0,
                'total' => $activationsWeekly->count()
            ];

            foreach ($activationsWeekly as $act) {
                $partnerCount = 0;
                if (!empty($act->partner_ids)) {
                    $pIds = is_array($act->partner_ids) ? $act->partner_ids : json_decode($act->partner_ids, true);
                    $partnerCount = is_array($pIds) ? count($pIds) : 0;
                }
                if ($partnerCount === 0) $statsAktivasi['alone']++;
                elseif ($partnerCount === 1) $statsAktivasi['pair']++;
                elseif ($partnerCount >= 2) $statsAktivasi['trio']++;
            }

            // Keep monthly total for top card
            $personalMaintenanceSelesaiBulanIni = $statsMaintenance['total'];
            $aktivasiMingguIni = $statsAktivasi['total'];

            // Aktivasi Bulan Ini (Total Count)
            $aktivasiBulanIni = Customer::whereBetween('created_at', [$startOfMonth, $endOfMonth])
                ->where(function ($query) use ($user) {
                    $query->where('id_teknisi', $user->id)
                        ->orWhereJsonContains('partner_ids', (string)$user->id);
                })->count();
        }

        return view('dashboard', compact(
            'user',
            'logs',
            'totalPoThisMonth',
            'totalPoPreviousMonth',
            'percentageChange',
            'totalAktivasiThisMonth',
            'totalPendingThisMonth',
            'currentPeriodLabel',
            'previousPeriodLabel',
            'totalPelangganSaya',
            'totalIsolirSaya',
            'aktivasiMingguIni',
            'aktivasiBulanIni',
            'totalMaintenanceSelesaiBulanIni',
            'personalMaintenanceSelesaiBulanIni',
            'statsMaintenance',
            'statsAktivasi',
            'aChartLabels',
            'aChartValues',
            'aDonutLabels',
            'aDonutValues',
            'sChartLabels',
            'sChartActivated',
            'sChartPending',
            'mChartLabels',
            'mChartValues',
            'mDonutLabels',
            'mDonutValues',
            'totalKasbonSalesBulanIni',
            'totalKasbonTeknisiMingguIni',
            'totalInvoiceLunasBulanIni',
            'nominalInvoiceLunasBulanIni',
            'totalInvoiceBelumLunasBulanIni',
            'nominalInvoiceBelumLunasBulanIni',
            'totalAllUnpaid',
            'nominalAllUnpaid',
            'totalPelangganAktif',
            'totalOnlineAll',
            'totalOfflineAll',
            'totalIsolirAll'
        ));
    }
}
