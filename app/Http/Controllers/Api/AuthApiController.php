<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LoginLog;
use App\Models\Pengguna;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthApiController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $cred = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = Pengguna::where('email', mb_strtolower(trim($cred['email'])))->first();

        if (! $user || ! $user->status_aktif || ! Hash::check($cred['password'], $user->password)) {
            $this->catat(null, $cred['email'], 'failed', $request);

            return response()->json([
                'message' => 'Email atau password salah, atau akun tidak aktif.',
            ], 401);
        }

        $this->catat($user, $user->email, 'login', $request);

        return response()->json([
            'token' => $user->createToken('api-token')->plainTextToken,
            'user'  => $user->load('peran'),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();

        $this->catat($user, $user->email, 'logout', $request);

        $user->currentAccessToken()->delete();

        return response()->json(['message' => 'Logout berhasil']);
    }

    private function catat(?Pengguna $user, ?string $email, string $event, Request $request): void
    {
        LoginLog::create([
            'id_pengguna' => $user?->id_pengguna,
            'email'       => $email,
            'event'       => $event,
            'guard'       => 'sanctum',
            'ip_address'  => $request->ip(),
            'user_agent'  => $request->userAgent(),
        ]);
    }
}
