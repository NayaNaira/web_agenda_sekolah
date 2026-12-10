
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Auth
use App\Http\Controllers\Api\AuthController;

// Guru Pengajar
use App\Http\Controllers\Api\Guru\GuruPengajarController;
use App\Http\Controllers\Api\Guru\AgendaController;
use App\Http\Controllers\Api\Guru\PresensiSiswaController;
use App\Http\Controllers\Api\Guru\LampiranAgendaController;

// Perwakilan Kelas dan Kepala Sekolah
use App\Http\Controllers\Api\PerwakilanKelasController;
use App\Http\Controllers\Api\KepalaSekolahController;


// LOGIN
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1');


// TES API
Route::get('/tes', function () {
    return response()->json([
        'success' => true,
        'message' => 'API E-Agenda Sekolah berhasil dijalankan.',
    ]);
});


// SEMUA ENDPOINT BERIKUT WAJIB LOGIN
Route::middleware('auth:sanctum')->group(function () {

    // Informasi pengguna yang sedang login
    Route::get('/user', function (Request $request) {
        return $request->user()->load('peran');
    });

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);


    // GURU PENGAJAR
    Route::middleware('role:Guru Pengajar')
        ->prefix('guru')
        ->group(function () {

            Route::get('/jadwal', [GuruPengajarController::class, 'index']);

            Route::get('/agenda', [AgendaController::class, 'index']);
            Route::post('/agenda', [AgendaController::class, 'store']);
            Route::get('/agenda/{id}', [AgendaController::class, 'show'])
                ->whereNumber('id');
            Route::put('/agenda/{id}', [AgendaController::class, 'update'])
                ->whereNumber('id');

            // Presensi siswa
            Route::get('/agenda/{id}/presensi', [PresensiSiswaController::class, 'index'])
                ->whereNumber('id');
            Route::post('/agenda/{id}/presensi', [PresensiSiswaController::class, 'store'])
                ->whereNumber('id');

            // Lampiran agenda
            Route::get('/agenda/{id}/lampiran', [LampiranAgendaController::class, 'index'])
                ->whereNumber('id');
            Route::post('/agenda/{id}/lampiran', [LampiranAgendaController::class, 'store'])
                ->whereNumber('id');
            Route::get('/agenda/{id}/lampiran/{idLampiran}/download', [LampiranAgendaController::class, 'download'])
                ->whereNumber('id')
                ->whereNumber('idLampiran');
        });


    // PERWAKILAN KELAS
    Route::middleware('role:Perwakilan Kelas')
        ->prefix('perwakilan')
        ->group(function () {

            Route::get('/agenda', [PerwakilanKelasController::class, 'index']);
            Route::post('/agenda/konfirmasi', [PerwakilanKelasController::class, 'konfirmasi']);
        });


    // KEPALA SEKOLAH
    Route::middleware('role:Kepala Sekolah')
        ->prefix('kepala-sekolah')
        ->group(function () {

            Route::get('/dashboard', [KepalaSekolahController::class, 'dashboard']);
            Route::get('/rekap/agenda', [KepalaSekolahController::class, 'rekapAgenda']);
            Route::get('/rekap/kehadiran-guru', [KepalaSekolahController::class, 'rekapKehadiranGuru']);
            Route::get('/rekap/presensi-siswa', [KepalaSekolahController::class, 'rekapPresensiSiswa']);
        });

});
