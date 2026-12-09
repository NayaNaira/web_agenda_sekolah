<?php

namespace App\Listeners;

use App\Models\LoginLog;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;

<<<<<<< HEAD
/**
 * Mencatat login/logout/gagal untuk guard web (halaman Blade).
 * Login lewat API (Sanctum) dicatat manual di AuthApiController.
 */
=======
>>>>>>> 8ebd86a205592bd9349150b291e52a9a02230151
class LogAuthEvent
{
    public function handle(Login|Failed|Logout $event): void
    {
<<<<<<< HEAD
        if ($event->guard !== 'web') {
            return;
        }

        LoginLog::create([
            'id_pengguna' => $event->user?->getAuthIdentifier(),
            'username'    => $event->user->username ?? ($event->credentials['username'] ?? null),
            'event'       => match (true) {
=======
        LoginLog::create([
            'user_id'    => $event->user?->id,
            'email'      => $event->user->email ?? ($event->credentials['email'] ?? null),
            'event'      => match (true) {
>>>>>>> 8ebd86a205592bd9349150b291e52a9a02230151
                $event instanceof Login  => 'login',
                $event instanceof Failed => 'failed',
                default                  => 'logout',
            },
<<<<<<< HEAD
            'guard'       => $event->guard,
            'ip_address'  => request()->ip(),
            'user_agent'  => request()->userAgent(),
=======
            'guard'      => $event->guard,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
>>>>>>> 8ebd86a205592bd9349150b291e52a9a02230151
        ]);
    }
}
