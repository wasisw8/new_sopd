<?php

namespace App\Services;

use App\Models\NotaHitung;
use App\Models\Register;
use App\Models\Skpd;
use App\Models\Sptpd;
use App\Models\Sspd;
use App\Models\TargetPajak;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function __construct(
        private readonly DataTableService $dt
    ) {
    }

    public function summary(): array
    {
        return Cache::remember(SopdCache::KEY_DASHBOARD, 60, fn () => $this->computeSummary());
    }

    private function computeSummary(): array
    {
        $now = Carbon::now();
        $year = (int) $now->year;
        $startWindow = $now->copy()->subMonths(11)->startOfMonth()->toDateString();

        // 1. Target & Realisasi PAD (pure SQL aggregates)
        $targets = TargetPajak::select(['id', 'jenis_pajak', 'nama_pajak', 'tahun', 'target'])
            ->where('tahun', $year)->where('target', '>', 0)->get();
        if ($targets->isEmpty()) {
            $latestYear = TargetPajak::where('target', '>', 0)->max('tahun');
            $targets = $latestYear
                ? TargetPajak::select(['id', 'jenis_pajak', 'nama_pajak', 'tahun', 'target'])->where('tahun', $latestYear)->get()
                : TargetPajak::select(['id', 'jenis_pajak', 'nama_pajak', 'tahun', 'target'])->limit(20)->get();
        }
        $totalTarget = (float) $targets->sum('target');

        $totalRealisasi = (float) DB::table('sspd')->where('tahun_pajak', $year)->sum('total_setoran');
        if ($totalRealisasi <= 0) {
            $totalRealisasi = (float) DB::table('sspd')->sum('total_setoran');
        }
        $capaianPct = $totalTarget > 0 ? round(($totalRealisasi / $totalTarget) * 100, 1) : 0.0;

        // 2. Wajib Pajak & Register (O(1) fast estimate for million-row tables)
        $totalWp = $this->dt->fastTableCount('identitas_perusahaan');
        $pendingRegister = (int) Register::where('status_laporan', 'PENDING')->count();

        // 3. SPTPD & SKPD Piutang (combined single-pass aggregate for SKPD)
        $totalSptpd = $this->dt->fastTableCount('sptpd');
        $monthStart = $now->copy()->startOfMonth()->toDateString();
        $monthEnd = $now->copy()->endOfMonth()->toDateString();
        $sptpdBulanIni = (int) Sptpd::whereBetween('tanggal', [$monthStart, $monthEnd])->count();

        $piutangAgg = DB::table('skpd')
            ->selectRaw('COUNT(*) as cnt, COALESCE(SUM(CAST(jumlah AS DECIMAL(18,2))), 0) as total')
            ->where('status', 0)
            ->first();
        $piutangCount = (int) ($piutangAgg->cnt ?? 0);
        $piutangTotal = (float) ($piutangAgg->total ?? 0);
        $pendingNotaCount = (int) NotaHitung::where('status', 0)->count();

        // 4. Monthly 12-month series (indexed date range scan + SQL GROUP BY)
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

        // 6. Channel breakdown in a single SARGable grouped query (uses idx_sspd_pembayaran)
        $channelRows = DB::table('sspd')
            ->selectRaw('pembayaran, SUM(total_setoran) as total')
            ->whereIn('pembayaran', ['1', '2', 'BKP', 'bkp', 'LOKET', 'loket', 'BANK', 'bank', 'Bank'])
            ->groupBy('pembayaran')
            ->get();

        $loketTotal = 0.0;
        $bankTotal = 0.0;
        foreach ($channelRows as $cr) {
            $p = strtoupper((string) $cr->pembayaran);
            if (in_array($p, ['2', 'BANK'], true)) {
                $bankTotal += (float) $cr->total;
            } else {
                $loketTotal += (float) $cr->total;
            }
        }
        $channelTotal = max(1, $loketTotal + $bankTotal);

        // 7. Recent transactions (strict column projection, bounded limit)
        $recentSspd = Sspd::select(['id', 'no_sspd', 'tanggal', 'nama_perusahaan', 'npwpd', 'pembayaran', 'kode_bank', 'total_setoran'])
            ->orderByDesc('id')->limit(8)->get();
        $unpaidSkpd = Skpd::select(['id', 'no_skpd', 'nama', 'npwpd', 'tgl_jth_tempo', 'jumlah', 'id_billing'])
            ->where('status', 0)->orderByDesc('id')->limit(5)->get();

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
