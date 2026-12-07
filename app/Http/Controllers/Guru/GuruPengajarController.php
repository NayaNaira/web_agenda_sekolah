<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuruPengajarController extends Controller
{
    public function index()
    {
        $pengguna = Auth::user();
        $guru = $pengguna->guru;

        if (!$guru) {
            abort(403, 'Akun ini belum terhubung dengan data guru.');
        }

        $jadwal = $guru->jadwalPelajaran()
            ->with(['kelas', 'mapel', 'tahunAjaran'])
            ->where('status_aktif', true)
            ->orderBy('hari')
            ->orderBy('jam_ke_mulai')
            ->get();

        return view('guru.agenda.index', compact('guru', 'jadwal'));
    }
}