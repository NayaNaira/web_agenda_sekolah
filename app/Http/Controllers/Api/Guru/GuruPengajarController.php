<?php

namespace App\Http\Controllers\Api\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class GuruPengajarController extends Controller
{
    public function index()
    {
        // Mengambil akun pengguna yang sedang login
        $pengguna = Auth::user();

        // Memastikan akun terhubung dengan data guru
        $guru = $pengguna->guru;

        if (!$guru) {
            return response()->json([
                'success' => false,
                'message' => 'Akun ini belum terhubung dengan data guru.',
            ], 403);
        }

        // Mengambil jadwal milik guru
        $jadwal = $guru->jadwalPelajaran()
            ->with(['kelas', 'mapel', 'tahunAjaran'])
            ->where('status_aktif', true)
            ->orderBy('hari')
            ->orderBy('jam_ke_mulai')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Jadwal mengajar berhasil diambil.',
            'data' => $jadwal,
        ]);
    }
}
