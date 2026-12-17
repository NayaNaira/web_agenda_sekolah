<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Memproses login pengguna.
     */
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $credentials['email'] = mb_strtolower(trim($credentials['email']));

        // Hanya akun aktif yang dapat login.
        $attempt = array_merge($credentials, [
            'status_aktif' => 1,
        ]);

        if (!Auth::attempt($attempt, $request->boolean('remember'))) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password salah, atau akun tidak aktif.',
                ])
                ->onlyInput('email');
        }

        // Regenerasi session setelah login berhasil.
        $request->session()->regenerate();

        $pengguna = Auth::user();

        // Super Admin.
        if ($pengguna->hasRole('Super Admin')) {
        return redirect()->route('super-admin.dashboard');
        }

        // Admin.
        if ($pengguna->hasRole('Admin')) {
        return redirect()->route('admin.dashboard');
        }

        // Guru Pengajar.
        if ($pengguna->hasRole('Guru Pengajar')) {
            return redirect()->route('guru.dashboard');
        }

        // Kepala Sekolah.
        if ($pengguna->hasRole('Kepala Sekolah')) {
            return redirect()->route('kepala-sekolah.dashboard');
        }

        // Perwakilan Kelas.
        if ($pengguna->hasRole('Perwakilan Kelas')) {
            return redirect()->route('kelas.dashboard');
        }

        // Jika role tidak memiliki akses panel.
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        abort(403, 'Role akun belum memiliki halaman tujuan.');
    }

    /**
     * Memproses logout pengguna.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
