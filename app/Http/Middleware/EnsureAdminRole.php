<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Membatasi akses hanya untuk peran Super Admin dan Admin.
 */
class EnsureAdminRole
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->status_aktif || ! $user->hasRole('Super Admin', 'Admin')) {
            abort(403, 'Halaman ini hanya dapat diakses oleh Super Admin dan Admin.');
        }

        return $next($request);
    }
}
