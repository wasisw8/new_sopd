<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMenuAccess
{
    public function handle(Request $request, Closure $next, string $kode): Response
    {
        $user = $request->user();
        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->hasMenuPermission($kode)) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Akses modul ditolak.'], 403);
            }
            abort(403, 'Anda tidak memiliki hak akses untuk modul ini.');
        }

        return $next($request);
    }
}
