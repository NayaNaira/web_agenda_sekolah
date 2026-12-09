<?php

namespace App\Listeners;

use App\Models\LoginLog;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;

class LogAuthEvent
{
    public function handle(Login|Failed|Logout $event): void
    {
        LoginLog::create([
            'user_id'    => $event->user?->id,
            'email'      => $event->user->email ?? ($event->credentials['email'] ?? null),
            'event'      => match (true) {
                $event instanceof Login  => 'login',
                $event instanceof Failed => 'failed',
                default                  => 'logout',
            },
            'guard'      => $event->guard,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
