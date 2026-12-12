<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Membatasi akses hanya untuk Super Admin dan Admin.
 */
class EnsureAdminRole
{
    public function handle(Request $request, Closure $next): Response
    {
        // Mengambil pengguna yang sedang login.
        $user = $request->user();

        // Memeriksa status akun dan hak akses.
        if (
            ! $user ||
            ! $user->status_aktif ||
            ! $user->hasRole('Super Admin', 'Admin')
        ) {
            abort(
                403,
                'Halaman ini hanya dapat diakses oleh Super Admin dan Admin.'
            );
        }

        return $next($request);
    }
}
