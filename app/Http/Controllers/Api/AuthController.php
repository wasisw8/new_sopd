<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:60'],
        ]);

        $admin = Admin::with('modul')->where('username', $data['username'])->first();

        if (! $admin || ((int) ($admin->app ?? 1) !== 1) || ! $admin->verifyLegacyOrModernPassword($data['password'])) {
            return response()->json([
                'success' => false,
                'message' => 'Username atau password tidak sesuai.',
            ], 401);
        }

        $admin->forceFill(['last_login' => Carbon::now()])->save();
        $token = $admin->createToken($data['device_name'] ?? 'api-client')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil.',
            'data' => [
                'token' => $token,
                'token_type' => 'Bearer',
                'user' => [
                    'id' => $admin->id,
                    'username' => $admin->username,
                    'nama' => $admin->nama,
                    'id_modul' => $admin->id_modul,
                    'role' => $admin->modul?->nm_modul,
                    'menus' => $admin->permittedMenuCodes(),
                ],
            ],
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        $admin = $request->user()->load('modul');

        return response()->json([
            'success' => true,
            'message' => 'Profil pengguna.',
            'data' => [
                'id' => $admin->id,
                'username' => $admin->username,
                'nama' => $admin->nama,
                'email' => $admin->email,
                'id_modul' => $admin->id_modul,
                'role' => $admin->modul?->nm_modul,
                'menus' => $admin->permittedMenuCodes(),
            ],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'success' => true,
            'message' => 'Token dicabut (logout berhasil).',
        ]);
    }
}
