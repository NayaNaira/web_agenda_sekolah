<?php

namespace App\Console\Commands;

use App\Http\Controllers\TiketBantuanController;
use App\Mail\TiketBantuanMail;
use App\Models\TiketBantuan;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

/**
 * Kirim ulang email pemberitahuan untuk tiket yang sudah tercatat di database
 * tetapi emailnya belum terkirim (email_terkirim = 0), mis. karena SMTP sempat bermasalah.
 *
 *   php artisan tiket:kirim-ulang            (semua tiket yang belum terkirim)
 *   php artisan tiket:kirim-ulang --id=5     (satu tiket saja, mis. id_tiket 5)
 */
class TiketKirimUlang extends Command
{
    protected $signature = 'tiket:kirim-ulang {--id= : id_tiket tertentu (opsional)}';

    protected $description = 'Kirim ulang email tiket bantuan yang tercatat tetapi belum terkirim';

    public function handle(TiketBantuanController $penerimaTiket): int
    {
        $mailer = config('mail.default');
        if (in_array($mailer, ['log', 'array'], true)) {
            $this->error("Mailer aktif '{$mailer}' tidak mengirim email sungguhan. Atur MAIL_MAILER=smtp di .env, lalu php artisan config:clear.");

            return self::FAILURE;
        }

        $daftar = TiketBantuan::query()
            ->when($this->option('id'), fn ($q, $id) => $q->where('id_tiket', $id))
            ->when(! $this->option('id'), fn ($q) => $q->where('email_terkirim', false))
            ->orderBy('id_tiket')
            ->get();

        if ($daftar->isEmpty()) {
            $this->info('Tidak ada tiket yang perlu dikirim ulang.');

            return self::SUCCESS;
        }

        $berhasil = 0;
        $gagal = 0;
        foreach ($daftar as $tiket) {
            $penerima = $penerimaTiket->penerima($tiket->tujuan);
            if (! $penerima) {
                $this->warn("{$tiket->nomor}: dilewati, tidak ada email penerima untuk tujuan {$tiket->tujuan} (isi TIKET_EMAIL_* di .env).");
                $gagal++;

                continue;
            }

            try {
                Mail::to($penerima)->send(new TiketBantuanMail($tiket));
                $tiket->update(['email_terkirim' => true]);
                $this->info("{$tiket->nomor}: terkirim ke ".implode(', ', $penerima));
                $berhasil++;
            } catch (\Throwable $e) {
                $this->error("{$tiket->nomor}: GAGAL - ".$e->getMessage());
                $gagal++;
            }
        }

        $this->line("Selesai: {$berhasil} terkirim, {$gagal} gagal/dilewati.");

        return $gagal ? self::FAILURE : self::SUCCESS;
    }
}
