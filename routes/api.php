<?php

<<<<<<< HEAD
use App\Http\Controllers\Api\AuthApiController;
=======
<<<<<<< HEAD
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Guru\GuruPengajarController;
>>>>>>> 8ebd86a205592bd9349150b291e52a9a02230151
use App\Http\Controllers\Api\Guru\AgendaController;
use App\Http\Controllers\Api\Guru\GuruPengajarController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/tes', function () {
    return response()->json([
        'success' => true,
        'message' => 'API E-Agenda Sekolah berhasil dijalankan.',
    ]);
});

Route::post('/login', [AuthApiController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn (Request $request) => $request->user()->load('peran'));
    Route::post('/logout', [AuthApiController::class, 'logout']);

<<<<<<< HEAD
    // Guru Pengajar (bagian anggota tim lain)
    Route::middleware('role:Guru Pengajar')->prefix('guru')->group(function () {
        Route::get('/jadwal', [GuruPengajarController::class, 'index']);

        Route::get('/agenda', [AgendaController::class, 'index']);
        Route::post('/agenda', [AgendaController::class, 'store']);
        Route::get('/agenda/{id}', [AgendaController::class, 'show'])->whereNumber('id');
        Route::put('/agenda/{id}', [AgendaController::class, 'update'])->whereNumber('id');
    });
});
=======
    Route::get('/agenda', [AgendaController::class, 'index']);
    Route::post('/agenda', [AgendaController::class, 'store']);
    Route::get('/agenda/{id}', [AgendaController::class, 'show'])->whereNumber('id');
    Route::put('/agenda/{id}', [AgendaController::class, 'update'])->whereNumber('id');
=======
use App\Http\Controllers\Api\AuthApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthApiController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn (Request $request) => $request->user());
    Route::post('/logout', [AuthApiController::class, 'logout']);
>>>>>>> 500f000 (memperbaiki sanctum, memasukkan role superadmin dan admin ke frontend. dan memeperbaiki beberapa fitur dari superadmin dan admin.)
});
>>>>>>> 8ebd86a205592bd9349150b291e52a9a02230151
