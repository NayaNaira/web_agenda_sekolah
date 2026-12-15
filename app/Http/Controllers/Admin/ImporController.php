<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RiwayatImporEkspor;
use App\Support\CrudAccess;
use Illuminate\Support\Facades\Auth;

/**
 * Pusat impor data Excel/CSV: daftar data yang dapat diimpor beserta riwayat terbaru.
 */
class ImporController extends Controller
{
    public function __invoke()
    {
        $user = Auth::user();

        $jenis = collect(config('crud'))
            ->filter(fn ($cfg) => CrudAccess::canImport($cfg, $user))
            ->map(fn ($cfg, $key) => [
                'key' => $key,
                'title' => $cfg['title'],
                'kolom' => collect($cfg['import']['columns'])->pluck('header')->implode(', '),
                'maks' => \App\Support\ExcelImport::maxRowsFor($cfg),
            ])->values();

        return view('admin.impor', [
            'jenis' => $jenis,
            'riwayat' => RiwayatImporEkspor::with('pengguna')->where('jenis_aksi', 'Impor')->latest('created_at')->limit(5)->get(),
        ]);
    }
}
