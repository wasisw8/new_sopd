<?php

namespace App\Services;

use App\Models\IdentitasPerusahaan;
use App\Models\NotaHitung;
use App\Models\Register;
use App\Models\Skpd;
use App\Models\Sptpd;
use App\Models\Sspd;
use App\Models\TargetPajak;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function summary(): array
    {
        $now = Carbon::now();
        $year = (int) $now->year;
        $startWindow = $now->copy()->subMonths(11)->startOfMonth()->toDateString();

        // 1. Target & Realisasi PAD (pure SQL aggregates)
        $targets = TargetPajak::where('tahun', $year)->where('target', '>', 0)->get();
        if ($targets->isEmpty()) {
            $latestYear = TargetPajak::where('target', '>', 0)->max('tahun');
            $targets = $latestYear ? TargetPajak::where('tahun', $latestYear)->get() : TargetPajak::limit(20)->get();
        }
        $totalTarget = (float) $targets->sum('target');

        $totalRealisasi = (float) Sspd::where('tahun_pajak', $year)->sum('total_setoran');
        if ($totalRealisasi <= 0) {
            $totalRealisasi = (float) Sspd::sum('total_setoran');
        }
        $capaianPct = $totalTarget > 0 ? round(($totalRealisasi / $totalTarget) * 100, 1) : 0.0;

        // 2. Wajib Pajak & Register
        $totalWp = IdentitasPerusahaan::count();
        $pendingRegister = Register::where('status_laporan', 'PENDING')->count();

        // 3. SPTPD & SKPD Piutang
        $totalSptpd = Sptpd::count();
        $monthStart = $now->copy()->startOfMonth()->toDateString();
        $monthEnd = $now->copy()->endOfMonth()->toDateString();
        $sptpdBulanIni = Sptpd::whereBetween('tanggal', [$monthStart, $monthEnd])->count();

        $piutangCount = Skpd::where('status', 0)->count();
        $piutangTotal = (float) Skpd::where('status', 0)->sum(DB::raw('CAST(jumlah AS DECIMAL(18,2))'));
        $pendingNotaCount = NotaHitung::where('status', 0)->count();

        // 4. Monthly 12-month series (pure SQL SUBSTR GROUP BY — fast on MariaDB 10.3 & SQLite)
        $months = [];
        for ($i = 11; $i >= 0; $i--) {
            $m = $now->copy()->subMonths($i);
            $key = $m->format('Y-m');
            $months[$key] = [
                'key' => $key,
                'label' => $m->translatedFormat('M y'),
                'short' => $m->translatedFormat('M'),
                'realisasi' => 0.0,
                'sptpd_count' => 0,
                'skpd_count' => 0,
                'wp_count' => 0,
            ];
        }

        $sspdMonthly = DB::table('sspd')
            ->selectRaw('SUBSTR(tanggal, 1, 7) as ym, SUM(COALESCE(total_setoran, setoran, 0)) as total')
            ->where('tanggal', '>=', $startWindow)
            ->groupBy(DB::raw('SUBSTR(tanggal, 1, 7)'))
            ->pluck('total', 'ym');

        foreach ($sspdMonthly as $ym => $tot) {
            if (isset($months[$ym])) {
                $months[$ym]['realisasi'] = (float) $tot;
            }
        }

        $sptpdMonthly = DB::table('sptpd')
            ->selectRaw('SUBSTR(tanggal, 1, 7) as ym, COUNT(*) as cnt')
            ->where('tanggal', '>=', $startWindow)
            ->groupBy(DB::raw('SUBSTR(tanggal, 1, 7)'))
            ->pluck('cnt', 'ym');

        foreach ($sptpdMonthly as $ym => $cnt) {
            if (isset($months[$ym])) {
                $months[$ym]['sptpd_count'] = (int) $cnt;
            }
        }

        $skpdMonthly = DB::table('skpd')
            ->selectRaw('SUBSTR(tgl, 1, 7) as ym, COUNT(*) as cnt')
            ->where('tgl', '>=', $startWindow)
            ->groupBy(DB::raw('SUBSTR(tgl, 1, 7)'))
            ->pluck('cnt', 'ym');

        foreach ($skpdMonthly as $ym => $cnt) {
            if (isset($months[$ym])) {
                $months[$ym]['skpd_count'] = (int) $cnt;
            }
        }

        $wpMonthly = DB::table('identitas_perusahaan')
            ->selectRaw('SUBSTR(terdaftar, 1, 7) as ym, COUNT(*) as cnt')
            ->where('terdaftar', '>=', $startWindow)
            ->groupBy(DB::raw('SUBSTR(terdaftar, 1, 7)'))
            ->pluck('cnt', 'ym');

        foreach ($wpMonthly as $ym => $cnt) {
            if (isset($months[$ym])) {
                $months[$ym]['wp_count'] = (int) $cnt;
            }
        }

        // 5. Realisasi per Jenis Pajak (SQL grouped aggregate)
        $sspdByKode = DB::table('sspd')
            ->selectRaw('UPPER(kode_pajak) as kode, SUM(total_setoran) as total')
            ->whereNotNull('kode_pajak')
            ->groupBy(DB::raw('UPPER(kode_pajak)'))
            ->pluck('total', 'kode');

        $byTax = [];
        foreach (SptpdRegistry::all() as $kode => $meta) {
            $targetRow = $targets->firstWhere('jenis_pajak', $kode);
            $targetVal = (float) ($targetRow?->target ?? 0);
            $realVal = (float) ($sspdByKode[$kode] ?? 0);
            $pct = $targetVal > 0 ? min(100, round(($realVal / $targetVal) * 100, 1)) : 0;

            $byTax[] = [
                'kode' => $kode,
                'nama' => $meta['short'],
                'label' => $meta['label'],
                'color' => $meta['color'],
                'target' => $targetVal,
                'realisasi' => $realVal,
                'pct' => $pct,
            ];
        }
        usort($byTax, fn ($a, $b) => $b['realisasi'] <=> $a['realisasi']);

        // 6. Channel breakdown (Loket/BKP vs Bank H2H — supports both numeric & legacy string codes)
        $loketTotal = (float) DB::table('sspd')
            ->whereIn(DB::raw('UPPER(pembayaran)'), ['1', 'BKP', 'LOKET'])
            ->sum('total_setoran');
        $bankTotal = (float) DB::table('sspd')
            ->whereIn(DB::raw('UPPER(pembayaran)'), ['2', 'BANK'])
            ->sum('total_setoran');
        $channelTotal = max(1, $loketTotal + $bankTotal);

        // 7. Recent transactions (bounded limit)
        $recentSspd = Sspd::orderByDesc('id')->limit(8)->get();
        $unpaidSkpd = Skpd::where('status', 0)->orderByDesc('id')->limit(5)->get();

        return [
            'kpis' => [
                'total_realisasi' => $totalRealisasi,
                'total_target' => $totalTarget,
                'capaian_pct' => $capaianPct,
                'total_wp' => $totalWp,
                'pending_register' => $pendingRegister,
                'total_sptpd' => $totalSptpd,
                'sptpd_bulan_ini' => $sptpdBulanIni,
                'piutang_total' => $piutangTotal,
                'piutang_count' => $piutangCount,
                'pending_nota' => $pendingNotaCount,
            ],
            'monthly_series' => array_values($months),
            'by_tax' => $byTax,
            'channels' => [
                'loket' => $loketTotal,
                'bank' => $bankTotal,
                'loket_pct' => round(($loketTotal / $channelTotal) * 100, 1),
                'bank_pct' => round(($bankTotal / $channelTotal) * 100, 1),
            ],
            'recent_sspd' => $recentSspd,
            'unpaid_skpd' => $unpaidSkpd,
        ];
    }
}
