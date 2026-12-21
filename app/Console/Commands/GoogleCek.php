<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

/**
 * Periksa setelan login Google dan tampilkan alamat redirect yang HARUS didaftarkan
 * di Google Cloud Console (Credentials -> OAuth client -> Authorized redirect URIs).
 *
 *   php artisan google:cek
 */
class GoogleCek extends Command
{
    protected $signature = 'google:cek';

    protected $description = 'Periksa setelan login Google (client ID, secret, alamat redirect)';

    public function handle(): int
    {
        $id = (string) config('services.google.client_id');
        $secret = (string) config('services.google.client_secret');
        $appUrl = rtrim((string) config('app.url'), '/');
        $redirect = (string) config('services.google.redirect') ?: $appUrl.'/auth/google/callback';
        $masalah = 0;

        $this->line('GOOGLE_CLIENT_ID     : '.($id === '' ? '<error>KOSONG</error>' : $this->samarkan($id)));
        if ($id === '') {
            $this->warn('  Isi GOOGLE_CLIENT_ID di .env (dari Google Cloud Console -> Credentials), lalu php artisan config:clear.');
            $masalah++;
        } elseif (! str_ends_with($id, '.apps.googleusercontent.com')) {
            $this->warn('  Client ID biasanya berakhiran .apps.googleusercontent.com. Pastikan yang disalin benar (bukan nama client).');
            $masalah++;
        }

        $this->line('GOOGLE_CLIENT_SECRET : '.($secret === '' ? '<error>KOSONG</error>' : 'terisi ('.strlen($secret).' karakter)'));
        if ($secret === '') {
            $this->warn('  Isi GOOGLE_CLIENT_SECRET di .env.');
            $masalah++;
        } elseif (! str_starts_with($secret, 'GOCSPX-')) {
            $this->warn('  Client secret biasanya berawalan GOCSPX-. Periksa lagi salinannya (tanpa spasi).');
            $masalah++;
        }

        $this->newLine();
        $this->line("APP_URL              : {$appUrl}");
        $this->line('GOOGLE_REDIRECT_URI  : '.(config('services.google.redirect') ?: '(kosong, memakai alamat browser + /auth/google/callback)'));
        $this->newLine();
        $this->info('Daftarkan alamat ini PERSIS di "Authorized redirect URIs" Google Cloud:');
        $this->line("  {$redirect}");

        $host = strtolower((string) parse_url($redirect, PHP_URL_HOST));
        $skema = strtolower((string) parse_url($redirect, PHP_URL_SCHEME));
        $lokal = in_array($host, ['localhost', '127.0.0.1'], true);

        if (preg_match('/\.(test|local|localhost|internal|lan)$/', $host)) {
            $this->warn("  Google TIDAK menerima alamat berakhiran .{$this->akhiran($host)} sebagai redirect. Buka aplikasi lewat http://localhost atau http://127.0.0.1.");
            $masalah++;
        }
        if ($skema === 'http' && ! $lokal) {
            $this->warn('  Alamat http hanya diterima Google untuk localhost / 127.0.0.1. Selain itu wajib https.');
            $masalah++;
        }

        $this->newLine();
        $this->line('Catatan:');
        $this->line('  - Buka aplikasi dari alamat yang SAMA dengan host di atas (localhost dan 127.0.0.1 dianggap berbeda).');
        $this->line('  - Akun Google yang dipakai harus ada di "Test users" (OAuth consent screen) selama status Testing.');
        $this->line('  - Email akun Google harus sudah terdaftar dan aktif di tabel pengguna (akun tidak dibuat otomatis).');

        $this->newLine();
        $masalah === 0 ? $this->info('Setelan terlihat benar.') : $this->error("{$masalah} hal perlu diperbaiki.");

        return $masalah === 0 ? self::SUCCESS : self::FAILURE;
    }

    private function samarkan(string $nilai): string
    {
        return strlen($nilai) > 18 ? substr($nilai, 0, 8).'…'.substr($nilai, -26) : $nilai;
    }

    private function akhiran(string $host): string
    {
        return substr($host, (int) strrpos($host, '.') + 1);
    }
}
