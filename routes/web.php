<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExcelController;
use App\Http\Controllers\Admin\ImporController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Auth\GoogleLoginController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LupaPasswordController;
use App\Http\Controllers\TiketBantuanController;
use App\Http\Controllers\Guru\GuruPengajarController;
use App\Http\Controllers\KepalaSekolah\KepalaSekolahController;
use App\Http\Controllers\PerwakilanKelas\PerwakilanKelasController;
use App\Support\Panel;

// Halaman Utama
Route::get('/', function () {
    $pengguna = auth()->user();

    return redirect()->route($pengguna ? Panel::home($pengguna) : 'login');
});

// Tiket bantuan: tamu (halaman login) -> Admin sekolah; Admin (panel) -> Super Admin.
Route::post('/tiket-bantuan', [TiketBantuanController::class, 'store'])
    ->middleware('throttle:5,1,tiket')
    ->name('tiket.store');

// Autentikasi
Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:10,1,login')
        ->name('login.store');

    // Lupa password: kode OTP dikirim ke email akun yang diminta.
    Route::get('/lupa-password', [LupaPasswordController::class, 'request'])->name('password.request');
    Route::post('/lupa-password', [LupaPasswordController::class, 'kirim'])
        ->middleware('throttle:5,1,lupa-kirim')->name('password.email');
    Route::get('/lupa-password/otp', [LupaPasswordController::class, 'formOtp'])->name('password.otp');
    Route::post('/lupa-password/otp', [LupaPasswordController::class, 'periksaOtp'])
        ->middleware('throttle:10,1,lupa-otp')->name('password.otp.verify');
    Route::get('/lupa-password/baru', [LupaPasswordController::class, 'formReset'])->name('password.reset');
    Route::post('/lupa-password/baru', [LupaPasswordController::class, 'perbarui'])->name('password.update');

    // Masuk dengan Google (aktif bila GOOGLE_CLIENT_ID diisi).
    Route::get('/auth/google', [GoogleLoginController::class, 'redirect'])->name('auth.google');
    Route::get('/auth/google/callback', [GoogleLoginController::class, 'callback'])->name('auth.google.callback');

});

// Pengguna yang Sudah Login
Route::middleware('auth')->group(function () {

    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');

    // Panel Super Admin dan Admin.
    // Hak ubah data per resource ditentukan di CrudAccess (Admin hanya pada
    // data master, jadwal, dan ketidakhadiran guru).
    foreach (['super-admin' => 'Super Admin', 'admin' => 'Admin'] as $prefix => $peran) {

        Route::prefix($prefix)
            ->name($prefix . '.')
            ->middleware('role:' . $peran)
            ->group(function () {

                $resource = ['resource' => implode('|', array_keys(config('crud')))];

                Route::get('/', DashboardController::class)->name('dashboard');
                Route::get('/impor', ImporController::class)->name('impor');
                Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
                Route::get('/laporan/unduh', [LaporanController::class, 'unduh'])->name('laporan.unduh');

                Route::controller(ResourceController::class)
                    ->prefix('{resource}')
                    ->name('crud.')
                    ->where($resource)
                    ->group(function () {
                        Route::get('/', 'index')->name('index');
                        Route::get('/create', 'create')->name('create');
                        Route::post('/', 'store')->name('store');
                        Route::get('/{id}', 'show')->whereNumber('id')->name('show');
                        Route::get('/{id}/edit', 'edit')->whereNumber('id')->name('edit');
                        Route::put('/{id}', 'update')->whereNumber('id')->name('update');
                        Route::delete('/{id}', 'destroy')->whereNumber('id')->name('destroy');
                    });

                Route::controller(ExcelController::class)
                    ->prefix('{resource}')
                    ->name('crud.')
                    ->where($resource)
                    ->group(function () {
                        Route::get('/export', 'export')->name('export');
                        Route::get('/template', 'template')->name('template');
                        Route::get('/import', 'importForm')->name('import');
                        Route::post('/import/periksa', 'periksa')->name('import.periksa');
                        Route::post('/import', 'import')->name('import.store');
                    });
            });
    }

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
            Route::post('/presensi/{id}', [GuruPengajarController::class, 'simpanPresensi'])->name('presensi.simpan');
            Route::get('/riwayat', [GuruPengajarController::class, 'riwayat'])->name('riwayat');

            // Simpan data
            Route::post('/agenda', [GuruPengajarController::class, 'simpanAgenda'])->name('agenda.store');
            Route::put('/agenda/{id}', [GuruPengajarController::class, 'ubahAgenda'])->name('agenda.update');
            Route::delete('/agenda/{id}', [GuruPengajarController::class, 'hapusAgenda'])->name('agenda.destroy');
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
            Route::post('/presensi', [PerwakilanKelasController::class, 'simpanPresensi'])->name('presensi.store');

            // Unduh lampiran materi agenda
            Route::get('/agenda/{id}/lampiran/{idLampiran}', [PerwakilanKelasController::class, 'unduhLampiran'])
            ->whereNumber('id')
            ->whereNumber('idLampiran')
            ->name('lampiran.download');
        });

});