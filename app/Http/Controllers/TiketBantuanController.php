<?php

namespace App\Http\Controllers;

use App\Mail\TiketBantuanMail;
use App\Models\Pengguna;
use App\Models\TiketBantuan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

/**
 * Tiket bantuan (dari siapa + apa masalahnya).
 *
 *  - Tamu di halaman login            -> tiket untuk Admin sekolah.
 *  - Admin yang sudah masuk (panel)   -> tiket untuk Super Admin.
 * Tiket disimpan, lalu diteruskan lewat email ke penerimanya.
 */
class TiketBantuanController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $user = Auth::user();
        $tujuan = ($user && $user->hasRole('Admin')) ? 'Super Admin' : 'Admin';

        $aturan = ['masalah' => ['required', 'string', 'min:10', 'max:2000']];
        if (! $user) {
            $aturan['nama'] = ['required', 'string', 'max:100'];
            $aturan['email'] = ['required', 'email', 'max:150'];
        }

        $data = $request->validate($aturan, [
            'nama.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi agar kami bisa membalas.',
            'email.email' => 'Format email tidak valid.',
            'masalah.required' => 'Tuliskan masalah yang Anda alami.',
            'masalah.min' => 'Jelaskan masalahnya minimal 10 karakter.',
            'masalah.max' => 'Masalah maksimal 2000 karakter.',
        ]);

        $tiket = TiketBantuan::create([
            'tujuan' => $tujuan,
            'id_pengguna' => $user?->getKey(),
            'nama_pengirim' => $user ? $user->nama_lengkap : trim($data['nama']),
            'email_pengirim' => $user ? $user->email : mb_strtolower(trim($data['email'])),
            'masalah' => trim($data['masalah']),
        ]);
        $tiket->update(['nomor' => sprintf('TKT-%s-%04d', now()->format('Ymd'), $tiket->id_tiket)]);

        $penerima = $this->penerima($tujuan);
        $terkirim = false;

        // Mailer 'log'/'array' hanya mencatat email (bukan mengirim): jangan dilaporkan "terkirim".
        $mailerAktif = ! in_array(config('mail.default'), ['log', 'array'], true);

        if ($penerima) {
            try {
                Mail::to($penerima)->send(new TiketBantuanMail($tiket));
                $terkirim = $mailerAktif;
            } catch (\Throwable $e) {
                report($e);
            }
        }
        $tiket->update(['email_terkirim' => $terkirim]);

        $tujuanLabel = $tujuan === 'Admin' ? 'admin sekolah' : 'Super Admin';

        return response()->json([
            'ok' => true,
            'nomor' => $tiket->nomor,
            'terkirim' => $terkirim,
            'message' => $terkirim
                ? "Tiket {$tiket->nomor} sudah dikirim ke email {$tujuanLabel}. Balasan akan dikirim ke {$tiket->email_pengirim}."
                : "Tiket {$tiket->nomor} sudah tercatat, tetapi email pemberitahuan ke {$tujuanLabel} belum terkirim. Mohon sampaikan nomor tiket ini langsung.",
        ], 201);
    }

    /**
     * Email penerima tiket. Tiket untuk Admin yang tidak punya penerima
     * (belum ada Admin dengan email) dialihkan ke Super Admin.
     *
     * @return array<int, string>
     */
    protected function penerima(string $tujuan): array
    {
        // 1) Alamat yang diatur di .env (TIKET_EMAIL_ADMIN / TIKET_EMAIL_SUPER_ADMIN) didahulukan.
        $kunci = $tujuan === 'Admin' ? 'sekolah.tiket_email_admin' : 'sekolah.tiket_email_super_admin';
        $diEnv = (array) config($kunci, []);
        if ($diEnv) {
            return $diEnv;
        }

        // 2) Cadangan: email akun dari database, tanpa alamat contoh (.test/.local) yang tidak nyata.
        $ambil = fn (string $peran) => Pengguna::query()
            ->where('status_aktif', 1)
            ->whereNotNull('email')
            ->where('email', 'not like', '%@belum-diisi.local')
            ->where('email', 'not like', '%.test')
            ->where('email', 'not like', '%.local')
            ->whereHas('peran', fn ($q) => $q->where('nama_peran', $peran))
            ->pluck('email')
            ->all();

        $daftar = $ambil($tujuan);

        return $daftar ?: ($tujuan === 'Admin' ? $ambil('Super Admin') : []);
    }
}
