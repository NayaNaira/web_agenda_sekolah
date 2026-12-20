<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

/**
 * Diagnosa pengiriman email (OTP & tiket).
 *
 *   php artisan mail:tes emailanda@gmail.com
 *
 * Menampilkan setelan email yang SEDANG DIPAKAI aplikasi lalu mengirim satu email uji,
 * dan mencetak galat aslinya bila gagal (mis. login Gmail ditolak).
 */
class MailTes extends Command
{
    protected $signature = 'mail:tes {tujuan : alamat email penerima uji}';

    protected $description = 'Kirim email uji dan tampilkan setelan/galat SMTP yang sebenarnya';

    /**
     * Menjelaskan MENGAPA isi .env tidak dipakai: konfigurasi ter-cache, variabel sistem
     * yang menimpa, atau .env yang dibaca ternyata berbeda dari yang Anda edit.
     */
    protected function periksaSumberSetelan(): void
    {
        $envFile = base_path('.env');
        $this->line('File .env    : ' . (is_file($envFile) ? $envFile : '<error>TIDAK ADA di ' . $envFile . '</error>'));

        $isiEnv = is_file($envFile) ? \Dotenv\Dotenv::parse((string) file_get_contents($envFile)) : [];
        $diEnv = $isiEnv['MAIL_MAILER'] ?? null;
        $dipakai = config('mail.default');

        $this->line('MAIL_MAILER di .env : ' . ($diEnv ?? '(tidak ada)'));

        if ($this->laravel->configurationIsCached()) {
            $this->warn('Konfigurasi sedang di-CACHE (' . $this->laravel->getCachedConfigPath() . '), sehingga isi .env diabaikan.');
            $this->warn('Jalankan: php artisan config:clear   (atau php artisan optimize:clear)');
        }

        foreach (['MAIL_MAILER', 'MAIL_HOST', 'MAIL_USERNAME', 'MAIL_FROM_ADDRESS'] as $kunci) {
            $sistem = getenv($kunci);
            if ($sistem !== false && ($isiEnv[$kunci] ?? null) !== $sistem) {
                $this->warn("Variabel lingkungan SISTEM {$kunci}={$sistem} menimpa nilai di .env. Hapus dengan (PowerShell): Remove-Item Env:{$kunci}");
            }
        }

        if ($diEnv !== null && $diEnv !== $dipakai && ! $this->laravel->configurationIsCached()) {
            $this->warn("Isi .env ({$diEnv}) berbeda dari yang dipakai Laravel ({$dipakai}). Pastikan file yang Anda edit adalah .env di folder proyek ini.");
        }

        $this->newLine();
    }

    public function handle(): int
    {
        $this->periksaSumberSetelan();

        $mailer = config('mail.default');
        $smtp = config("mail.mailers.$mailer", []);

        $this->line('Mailer aktif : <info>' . $mailer . '</info>');
        $this->line('Host / port  : ' . ($smtp['host'] ?? '-') . ' / ' . ($smtp['port'] ?? '-'));
        $this->line('Username     : ' . ($smtp['username'] ?? '-'));
        $this->line('Password     : ' . (empty($smtp['password']) ? '<error>KOSONG</error>' : 'terisi (' . strlen($smtp['password']) . ' karakter)'));
        $this->line('Pengirim     : ' . config('mail.from.address'));
        $this->newLine();

        if (in_array($mailer, ['log', 'array'], true)) {
            $this->warn("Mailer '$mailer' TIDAK mengirim email sungguhan; pesan hanya dicatat di storage/logs/laravel.log.");
            $this->warn('Ubah MAIL_MAILER=smtp di .env, lalu jalankan: php artisan config:clear');
        }

        $contoh = ['emailsekolah@gmail.com', 'akun.pengirim@gmail.com'];
        if (in_array($smtp['username'] ?? '', $contoh, true) || ($smtp['password'] ?? '') === 'abcdefghijklmnop') {
            $this->warn('MAIL_USERNAME / MAIL_PASSWORD masih berupa CONTOH. Isi dengan akun Gmail asli dan App Password miliknya.');
        }

        try {
            Mail::raw('Email uji dari E-Agenda. Jika Anda menerima ini, pengiriman email sudah berfungsi.', function ($m) {
                $m->to($this->argument('tujuan'))->subject('Email uji E-Agenda');
            });
        } catch (\Throwable $e) {
            $this->error('GAGAL mengirim: ' . $e->getMessage());

            return self::FAILURE;
        }

        $this->info('Perintah kirim selesai tanpa galat ke ' . $this->argument('tujuan') . '. Periksa kotak masuk dan folder spam.');

        return self::SUCCESS;
    }
}
