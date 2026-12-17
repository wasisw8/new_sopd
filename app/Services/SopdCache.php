<?php

namespace App\Services;

use App\Models\Kecamatan;
use App\Models\Kelurahan;
use App\Models\MasterSptpd;
use App\Models\MasterTandaTangan;
use App\Models\MenuModul;
use App\Models\Register;
use App\Models\Skpd;
use App\Models\Sspd;
use App\Models\TargetPajak;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Central read-through cache & invalidation manager for SIMPATDA/SOPD.
 * Eliminates repeated aggregate/reference queries across requests on million-row tables.
 */
class SopdCache
{
    public const KEY_SHELL_STATS = 'sopd:shell_stats:v1';
    public const KEY_DASHBOARD = 'sopd:dashboard_summary:v1';
    public const KEY_MASTER_KECAMATAN = 'sopd:master:kecamatan';
    public const KEY_MASTER_KELURAHAN = 'sopd:master:kelurahan';
    public const KEY_MASTER_SPTPD = 'sopd:master:sptpd';
    public const KEY_MASTER_TTD = 'sopd:master:ttd';

    public static function shellStats(): array
    {
        return Cache::remember(self::KEY_SHELL_STATS, 60, function () {
            $year = (int) date('Y');
            $targetTotal = (float) TargetPajak::where('tahun', $year)->sum('target');
            if ($targetTotal <= 0) {
                $targetTotal = (float) TargetPajak::sum('target');
            }
            $realisasiTotal = (float) DB::table('sspd')->sum('total_setoran');
            $goalPct = $targetTotal > 0 ? min(100, round(($realisasiTotal / $targetTotal) * 100, 1)) : 0;

            $pendingRegisterCount = (int) Register::where('status_laporan', 'PENDING')->count();
            $unpaidSkpdCount = (int) Skpd::where('status', 0)->count();

            return [
                'targetTotal' => $targetTotal,
                'realisasiTotal' => $realisasiTotal,
                'goalPct' => $goalPct,
                'pendingRegisterCount' => $pendingRegisterCount,
                'unpaidSkpdCount' => $unpaidSkpdCount,
                'notifCount' => $pendingRegisterCount + $unpaidSkpdCount,
            ];
        });
    }

    public static function menuModul(string|int|null $idModul): ?MenuModul
    {
        if ($idModul === null || $idModul === '') {
            return null;
        }

        return Cache::remember("sopd:menu_modul:{$idModul}", 300, function () use ($idModul) {
            return MenuModul::where('id_modul', $idModul)->first();
        });
    }

    public static function kecamatan(): Collection
    {
        return Cache::remember(self::KEY_MASTER_KECAMATAN, 300, fn () => Kecamatan::orderBy('kode_kecamatan')->get());
    }

    public static function kelurahan(): Collection
    {
        return Cache::remember(self::KEY_MASTER_KELURAHAN, 300, fn () => Kelurahan::orderBy('kode_kelurahan')->get());
    }

    public static function masterSptpd(): Collection
    {
        return Cache::remember(self::KEY_MASTER_SPTPD, 300, fn () => MasterSptpd::orderBy('id')->get());
    }

    public static function tandaTangan(): Collection
    {
        return Cache::remember(self::KEY_MASTER_TTD, 300, fn () => MasterTandaTangan::orderBy('status_jabatan')->get());
    }

    public static function flushAnalytics(): void
    {
        Cache::forget(self::KEY_SHELL_STATS);
        Cache::forget(self::KEY_DASHBOARD);
    }

    public static function flushMaster(?string $resource = null): void
    {
        Cache::forget(self::KEY_MASTER_KECAMATAN);
        Cache::forget(self::KEY_MASTER_KELURAHAN);
        Cache::forget(self::KEY_MASTER_SPTPD);
        Cache::forget(self::KEY_MASTER_TTD);
        self::flushAnalytics();
    }

    public static function flushMenuModul(string|int|null $idModul = null): void
    {
        if ($idModul !== null) {
            Cache::forget("sopd:menu_modul:{$idModul}");
        }
        foreach ([1, 2, 3, 4, 5, 6, 7, 8, 9, 10] as $id) {
            Cache::forget("sopd:menu_modul:{$id}");
        }
    }
}
