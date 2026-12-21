<?php

use App\Http\Middleware\EnsureRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

/*
| Pengaturan email (MAIL_*), penerima tiket (TIKET_EMAIL_*), dan login Google (GOOGLE_*) selalu dibaca dari file .env
| proyek ini, walaupun ada variabel lingkungan sistem/terminal (mis. MAIL_MAILER=log) yang
| biasanya menimpa .env. Variabel lain tetap mengikuti perilaku normal Laravel.
*/
(function (): void {
    $berkasEnv = dirname(__DIR__).'/.env';
    if (! is_file($berkasEnv)) {
        return;
    }
    try {
        $nilai = \Dotenv\Dotenv::parse((string) file_get_contents($berkasEnv));
    } catch (\Throwable) {
        return;
    }
    foreach ($nilai as $kunci => $isi) {
        if ($isi !== null && (str_starts_with($kunci, 'MAIL_') || str_starts_with($kunci, 'TIKET_EMAIL_') || str_starts_with($kunci, 'GOOGLE_'))) {
            $_ENV[$kunci] = $_SERVER[$kunci] = $isi;
            putenv("{$kunci}={$isi}");
        }
    }
})();

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => EnsureRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
