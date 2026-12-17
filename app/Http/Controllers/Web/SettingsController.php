<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function appearance(): View
    {
        return view('settings.appearance');
    }

    public function apiDocs(): View
    {
        return view('settings.api-docs');
    }

    public function generateToken(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token_name' => ['required', 'string', 'max:60'],
        ]);

        $token = $request->user()->createToken($data['token_name'])->plainTextToken;

        return back()->with('generated_token', $token)->with('success', 'Sanctum Bearer Token berhasil dibuat.');
    }
}
