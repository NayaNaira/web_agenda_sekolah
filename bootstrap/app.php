<?php

use App\Http\Middleware\EnsureRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
<<<<<<< HEAD
=======
<<<<<<< HEAD
    web: __DIR__.'/../routes/web.php',
    api: __DIR__.'/../routes/api.php',
    commands: __DIR__.'/../routes/console.php',
    health: '/up',
=======
>>>>>>> 8ebd86a205592bd9349150b291e52a9a02230151
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
<<<<<<< HEAD
=======
>>>>>>> 500f000 (memperbaiki sanctum, memasukkan role superadmin dan admin ke frontend. dan memeperbaiki beberapa fitur dari superadmin dan admin.)
>>>>>>> 8ebd86a205592bd9349150b291e52a9a02230151
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => EnsureRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
