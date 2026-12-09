<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExcelController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Guru\GuruPengajarController;
use App\Http\Middleware\EnsureAdminRole;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Panel CRUD: hanya Super Admin dan Admin.
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', EnsureAdminRole::class])
    ->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::controller(ResourceController::class)
            ->prefix('{resource}')
            ->name('crud.')
            ->where(['resource' => implode('|', array_keys(config('crud')))])
            ->group(function () {
                // Lihat data: Super Admin dan Admin.
                Route::get('/', 'index')->name('index');

                // Tambah/ubah/hapus: hanya Super Admin.
                Route::middleware('role:Super Admin')->group(function () {
                    Route::get('/create', 'create')->name('create');
                    Route::post('/', 'store')->name('store');
                    Route::get('/{id}/edit', 'edit')->whereNumber('id')->name('edit');
                    Route::put('/{id}', 'update')->whereNumber('id')->name('update');
                    Route::delete('/{id}', 'destroy')->whereNumber('id')->name('destroy');
                });
            });

        // Impor/ekspor Excel: hanya Super Admin.
        Route::controller(ExcelController::class)
            ->prefix('{resource}')
            ->name('crud.')
            ->middleware('role:Super Admin')
            ->where(['resource' => implode('|', array_keys(config('crud')))])
            ->group(function () {
                Route::get('/export', 'export')->name('export');
                Route::get('/template', 'template')->name('template');
                Route::get('/import', 'importForm')->name('import');
                Route::post('/import', 'import')->name('import.store');
            });
    });

    // Panel Guru Pengajar.
Route::prefix('guru')
    ->name('guru.')
    ->middleware('auth')
    ->group(function () {
        Route::get('/agenda', [GuruPengajarController::class, 'index'])
            ->name('agenda.index');
    });