<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Pengguna;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $pengguna = Pengguna::where('email', mb_strtolower(trim($request->email)))
            ->first();

        if (!$pengguna || !Hash::check($request->password, $pengguna->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password salah.',
            ], 401);
        }

        if (!$pengguna->status_aktif) {
            return response()->json([
                'success' => false,
                'message' => 'Akun sedang tidak aktif.',
            ], 403);
        }

        $token = $pengguna->createToken('e-agenda-api')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil.',
            'data' => [
                'pengguna' => [
                    'id_pengguna' => $pengguna->id_pengguna,
                    'nama_lengkap' => $pengguna->nama_lengkap,
                    'email' => $pengguna->email,
                    'nip' => $pengguna->nip,
                ],
                'token' => $token,
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil.',
        ]);
    }
}