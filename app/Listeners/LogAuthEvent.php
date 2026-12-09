<?php

namespace App\Listeners;

use App\Models\LoginLog;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;

/**
 * Mencatat login/logout/gagal untuk guard web (halaman Blade).
 * Login lewat API (Sanctum) dicatat manual di AuthApiController.
 */
class LogAuthEvent
{
    public function handle(Login|Failed|Logout $event): void
    {
        if ($event->guard !== 'web') {
            return;
        }

        LoginLog::create([
            'id_pengguna' => $event->user?->getAuthIdentifier(),
            'username'    => $event->user->username ?? ($event->credentials['username'] ?? null),
            'event'       => match (true) {
                $event instanceof Login  => 'login',
                $event instanceof Failed => 'failed',
                default                  => 'logout',
            },
            'guard'       => $event->guard,
            'ip_address'  => request()->ip(),
            'user_agent'  => request()->userAgent(),
        ]);
    }
}
