<?php

namespace App\Http\View;

use App\Models\Register;
use App\Models\Skpd;
use App\Models\Sspd;
use App\Models\TargetPajak;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ClarvoShellComposer
{
    public function compose(View $view): void
    {
        $user = Auth::user();
        if (! $user) {
            return;
        }

        $year = (int) date('Y');
        $targetTotal = (float) TargetPajak::where('tahun', $year)->sum('target');
        if ($targetTotal <= 0) {
            $targetTotal = (float) TargetPajak::sum('target');
        }
        $realisasiTotal = (float) Sspd::sum('total_setoran');
        $goalPct = $targetTotal > 0 ? min(100, round(($realisasiTotal / $targetTotal) * 100, 1)) : 0;

        $pendingRegisterCount = Register::where('status_laporan', 'PENDING')->count();
        $unpaidSkpdCount = Skpd::where('status', 0)->count();

        $view->with('clarvoShell', [
            'user' => $user,
            'roleName' => $user->modul?->nm_modul ?? 'Operator',
            'targetTotal' => $targetTotal,
            'realisasiTotal' => $realisasiTotal,
            'goalPct' => $goalPct,
            'pendingRegisterCount' => $pendingRegisterCount,
            'unpaidSkpdCount' => $unpaidSkpdCount,
            'notifCount' => $pendingRegisterCount + $unpaidSkpdCount,
        ]);
    }
}
