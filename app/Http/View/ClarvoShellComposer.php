<?php

namespace App\Http\View;

use App\Services\SopdCache;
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

        $stats = SopdCache::shellStats();
        $modul = SopdCache::menuModul($user->id_modul);

        $view->with('clarvoShell', array_merge($stats, [
            'user' => $user,
            'roleName' => $modul?->nm_modul ?? 'Operator',
        ]));
    }
}
