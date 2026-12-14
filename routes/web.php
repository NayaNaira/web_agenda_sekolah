<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Guru\GuruPengajarController;
use App\Http\Controllers\KepalaSekolah\KepalaSekolahController;
use App\Http\Controllers\PerwakilanKelas\PerwakilanKelasController;

// Halaman Utama
Route::get('/', function () {
    return redirect()->route('login');
});

// Autentikasi
Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('login.store');

});

// Pengguna yang Sudah Login
Route::middleware('auth')->group(function () {

    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');

    // Guru Pengajar
    Route::prefix('guru')
        ->name('guru.')
        ->middleware('role:Guru Pengajar')
        ->group(function () {

            Route::get('/', function () {
                return redirect()->route('guru.dashboard');
            });

            // Halaman
            Route::get('/dashboard', [GuruPengajarController::class, 'index'])->name('dashboard');
            Route::get('/jadwal', [GuruPengajarController::class, 'jadwal'])->name('jadwal');
            Route::get('/agenda', [GuruPengajarController::class, 'agenda'])->name('agenda.index');
            Route::get('/presensi', [GuruPengajarController::class, 'presensi'])->name('presensi');
            Route::get('/riwayat', [GuruPengajarController::class, 'riwayat'])->name('riwayat');

            // Simpan data
            Route::post('/agenda', [GuruPengajarController::class, 'simpanAgenda'])->name('agenda.store');
            Route::put('/agenda/{id}', [GuruPengajarController::class, 'ubahAgenda'])->name('agenda.update');
            Route::delete('/agenda/{id}', [GuruPengajarController::class, 'hapusAgenda'])->name('agenda.destroy');
            Route::post('/agenda/{id}/presensi', [GuruPengajarController::class, 'simpanPresensi'])->name('presensi.store');
            Route::post('/agenda/{id}/lampiran', [GuruPengajarController::class, 'unggahLampiran'])->name('lampiran.store');
            Route::get('/agenda/{id}/lampiran/{idLampiran}', [GuruPengajarController::class, 'unduhLampiran'])->name('lampiran.download');
        });

    // Kepala Sekolah
    Route::prefix('kepala-sekolah')
        ->name('kepala-sekolah.')
        ->middleware('role:Kepala Sekolah')
        ->group(function () {

            Route::get('/', function () {
                return redirect()->route('kepala-sekolah.dashboard');
            });
            
            Route::get('/dashboard', [KepalaSekolahController::class, 'index'])->name('dashboard');
            Route::get('/monitoring', [KepalaSekolahController::class, 'monitoring'])->name('monitoring');
            Route::get('/rekap-kelas', [KepalaSekolahController::class, 'rekapKelas'])->name('rekap-kelas');
            Route::get('/rekap-guru', [KepalaSekolahController::class, 'rekapGuru'])->name('rekap-guru');
            Route::get('/laporan', [KepalaSekolahController::class, 'laporan'])->name('laporan');
            Route::get('/laporan/unduh', [KepalaSekolahController::class, 'unduh'])->name('laporan.unduh');
        });

        // Perwakilan Kelas
    Route::prefix('kelas')
        ->name('kelas.')
        ->middleware('role:Perwakilan Kelas')
        ->group(function () {

            Route::get('/', fn () => redirect()->route('kelas.dashboard'));

            Route::get('/dashboard', [PerwakilanKelasController::class, 'index'])->name('dashboard');
            Route::get('/jadwal', [PerwakilanKelasController::class, 'jadwal'])->name('jadwal');
            Route::get('/konfirmasi', [PerwakilanKelasController::class, 'konfirmasi'])->name('konfirmasi');
            Route::post('/konfirmasi', [PerwakilanKelasController::class, 'simpanKonfirmasi'])->name('konfirmasi.store');
            Route::get('/presensi', [PerwakilanKelasController::class, 'presensi'])->name('presensi');
            Route::get('/riwayat', [PerwakilanKelasController::class, 'riwayat'])->name('riwayat');
            Route::post('/konfirmasi', [PerwakilanKelasController::class, 'simpanKonfirmasi'])->name('konfirmasi.store');
            Route::post('/presensi', [PerwakilanKelasController::class, 'simpanPresensi'])->name('presensi.store');
        });

});