<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Guru\GuruPengajarController;
use App\Http\Controllers\Api\Guru\AgendaController;


Route::get('/tes', function () {
    return response()->json([
        'success' => true,
        'message' => 'API E-Agenda Sekolah berhasil dijalankan.',
    ]);
});

Route::get('/guru/jadwal', [GuruPengajarController::class, 'index']);

Route::middleware('role:Guru Pengajar')->prefix('guru')->group(function () {
    Route::get('/jadwal', [GuruPengajarController::class, 'index']);

    Route::get('/agenda', [AgendaController::class, 'index']);
    Route::post('/agenda', [AgendaController::class, 'store']);
    Route::get('/agenda/{id}', [AgendaController::class, 'show'])->whereNumber('id');
    Route::put('/agenda/{id}', [AgendaController::class, 'update'])->whereNumber('id');
});