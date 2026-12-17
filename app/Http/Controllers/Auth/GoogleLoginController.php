<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use App\Support\Panel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Masuk dengan akun Google (OAuth 2.0 authorization code), tanpa paket tambahan.
 *
 * Akun tidak dibuat otomatis: email Google harus sudah terdaftar di tabel pengguna
 * dan akunnya aktif. Nama lengkap diambil dari profil Google (nama yang diatur di
 * akun Google tersebut), sehingga pengguna dipanggil dengan nama itu.
 */
class GoogleLoginController extends Controller
{
    public function redirect(Request $request): RedirectResponse
    {
        abort_unless(config('services.google.client_id'), 404);

        $state = Str::random(40);
        $request->session()->put('google_state', $state);

        return redirect('https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
            'client_id' => config('services.google.client_id'),
            'redirect_uri' => $this->redirectUri(),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
        ]));
    }

    public function callback(Request $request): RedirectResponse
    {
        abort_unless(config('services.google.client_id'), 404);

        $gagal = fn (string $pesan) => redirect()->route('login')->withErrors(['google' => $pesan]);

        $state = $request->session()->pull('google_state');
        if ($request->query('error') || ! $state || ! hash_equals($state, (string) $request->query('state'))) {
            return $gagal('Masuk dengan Google dibatalkan atau tidak valid. Silakan coba lagi.');
        }

        try {
            $token = Http::asForm()->timeout(15)->post('https://oauth2.googleapis.com/token', [
                'code' => $request->query('code'),
                'client_id' => config('services.google.client_id'),
                'client_secret' => config('services.google.client_secret'),
                'redirect_uri' => $this->redirectUri(),
                'grant_type' => 'authorization_code',
            ]);

            if (! $token->ok()) {
                return $gagal('Google menolak permintaan masuk. Silakan coba lagi.');
            }

            $profil = Http::withToken($token->json('access_token'))->timeout(15)
                ->get('https://openidconnect.googleapis.com/v1/userinfo');
        } catch (\Throwable $e) {
            report($e);

            return $gagal('Tidak dapat terhubung ke Google. Silakan coba lagi.');
        }

        $email = mb_strtolower((string) $profil->json('email'));
        if (! $profil->ok() || ! $email || ! $profil->json('email_verified')) {
            return $gagal('Email akun Google belum terverifikasi.');
        }

        $user = Pengguna::where('email', $email)->where('status_aktif', 1)->first();
        if (! $user) {
            return $gagal("Email {$email} belum terdaftar atau akunnya tidak aktif. Hubungi admin sekolah.");
        }

        if ($nama = trim((string) $profil->json('name'))) {
            $user->forceFill(['nama_lengkap' => $nama])->save();
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        $tujuan = Panel::home($user);
        if ($tujuan === 'login') {
            Auth::logout();

            return $gagal('Peran akun belum memiliki halaman tujuan.');
        }

        return redirect()->route($tujuan);
    }

    protected function redirectUri(): string
    {
        return config('services.google.redirect') ?: url('/auth/google/callback');
    }
}
