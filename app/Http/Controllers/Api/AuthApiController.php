<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LoginLog;
<<<<<<< HEAD
use App\Models\Pengguna;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthApiController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $cred = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = Pengguna::where('username', $cred['username'])->first();

        if (! $user || ! $user->status_aktif || ! Hash::check($cred['password'], $user->password)) {
            $this->catat(null, $cred['username'], 'failed', $request);

            return response()->json([
                'message' => 'Username atau password salah, atau akun tidak aktif.',
            ], 401);
        }

        $this->catat($user, $user->username, 'login', $request);

        return response()->json([
            'token' => $user->createToken('api-token')->plainTextToken,
            'user'  => $user->load('peran'),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();

        $this->catat($user, $user->username, 'logout', $request);
=======
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthApiController extends Controller
{
    public function login(Request $request)
    {
        $cred = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Auth::attempt memicu event Login / Failed, yang dicatat oleh listener
        if (! Auth::attempt($cred)) {
            return response()->json(['message' => 'Email atau password salah'], 401);
        }

        $user  = Auth::user();
        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user'  => $user,
        ]);
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        LoginLog::create([
            'user_id'    => $user->id,
            'email'      => $user->email,
            'event'      => 'logout',
            'guard'      => 'sanctum',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

>>>>>>> 8ebd86a205592bd9349150b291e52a9a02230151
        $user->currentAccessToken()->delete();

        return response()->json(['message' => 'Logout berhasil']);
    }
<<<<<<< HEAD

    private function catat(?Pengguna $user, ?string $username, string $event, Request $request): void
    {
        LoginLog::create([
            'id_pengguna' => $user?->id_pengguna,
            'username'    => $username,
            'event'       => $event,
            'guard'       => 'sanctum',
            'ip_address'  => $request->ip(),
            'user_agent'  => $request->userAgent(),
        ]);
    }
}
=======
}
>>>>>>> 8ebd86a205592bd9349150b291e52a9a02230151
