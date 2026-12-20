<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OtpResetPasswordMail;
use App\Models\Pengguna;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Lupa password dengan OTP.
 *
 *  1. Pengguna memasukkan email akunnya.
 *  2. Kode OTP 6 digit dikirim ke EMAIL YANG DITULIS tersebut (bila akunnya terdaftar dan aktif).
 *  3. Pengguna memasukkan kode (sekali pakai, ada batas waktu & percobaan).
 *  4. Kode benar -> pengguna membuat password baru.
 *
 * Semua langkah melayani dua cara: JSON (pop-up di halaman login) dan redirect biasa
 * (halaman cadangan bila JavaScript tidak aktif).
 */
class LupaPasswordController extends Controller
{
    public function request(): View
    {
        return view('auth.lupa-password');
    }

    public function kirim(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate(
            ['email' => ['required', 'email']],
            ['email.required' => 'Email wajib diisi.', 'email.email' => 'Format email tidak valid.']
        );
        $email = mb_strtolower(trim($data['email']));

        // Respons selalu sama agar email yang terdaftar tidak bisa ditebak.
        $user = Pengguna::where('email', $email)->where('status_aktif', 1)->first();

        if ($user) {
            $menit = (int) config('sekolah.otp_menit', 15);
            $kode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

            DB::table('otp_reset_password')->where('email', $email)->delete();
            DB::table('otp_reset_password')->insert([
                'email' => $email,
                'kode_hash' => $this->hash($kode, $email),
                'percobaan' => 0,
                'kedaluwarsa_pada' => now()->addMinutes($menit),
                'created_at' => now(),
            ]);

            try {
                Mail::to($user->email)->send(new OtpResetPasswordMail($user, $kode, $menit));
            } catch (\Throwable $e) {
                report($e);
                DB::table('otp_reset_password')->where('email', $email)->delete();

                return $this->gagal($request, 'email',
                    'Kode OTP gagal dikirim ke email tersebut. Pengaturan email sekolah (SMTP) mungkin belum benar; hubungi admin sekolah.', 503);
            }
        }

        session(['otp_email' => $email]);
        $pesan = "Jika email terdaftar, kode OTP 6 digit sudah dikirim ke {$email}. Periksa kotak masuk dan folder spam.";

        // Mailer 'log'/'array' tidak mengirim email sungguhan: jangan berpura-pura berhasil.
        $peringatan = in_array(config('mail.default'), ['log', 'array'], true)
            ? 'Pengiriman email belum aktif di server ini (MAIL_MAILER=' . config('mail.default') . '), jadi kode TIDAK dikirim ke email. '
                . 'Kode hanya tercatat di storage/logs/laravel.log. Atur SMTP di file .env lalu jalankan: php artisan config:clear.'
            : null;

        return $request->expectsJson()
            ? response()->json(['ok' => true, 'message' => $pesan, 'email' => $email, 'peringatan' => $peringatan])
            : redirect()->route('password.otp')->with('status', $peringatan ?: $pesan);
    }

    public function formOtp(): View
    {
        return view('auth.verifikasi-otp', ['email' => session('otp_email')]);
    }

    public function periksaOtp(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate(
            ['email' => ['required', 'email'], 'kode' => ['required', 'digits:6']],
            [
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'kode.required' => 'Kode OTP wajib diisi.',
                'kode.digits' => 'Kode OTP terdiri dari 6 angka.',
            ]
        );
        $email = mb_strtolower(trim($data['email']));

        $otp = DB::table('otp_reset_password')
            ->where('email', $email)->whereNull('digunakan_pada')
            ->orderByDesc('id_otp')->first();

        if (! $otp || now()->gt($otp->kedaluwarsa_pada)) {
            return $this->gagal($request, 'kode', 'Kode OTP tidak valid atau sudah kedaluwarsa. Minta kode baru.');
        }

        if ($otp->percobaan >= (int) config('sekolah.otp_maks_percobaan', 5)) {
            return $this->gagal($request, 'kode', 'Terlalu banyak percobaan. Minta kode OTP baru.');
        }

        if (! hash_equals($otp->kode_hash, $this->hash($data['kode'], $email))) {
            DB::table('otp_reset_password')->where('id_otp', $otp->id_otp)->increment('percobaan');

            return $this->gagal($request, 'kode', 'Kode OTP salah.');
        }

        // Sekali pakai.
        DB::table('otp_reset_password')->where('id_otp', $otp->id_otp)->update(['digunakan_pada' => now()]);

        // Ganti ID sesi (anti session-fixation) TANPA mengganti token CSRF: pop-up login masih
        // memakai token yang sama untuk langkah berikutnya dan untuk tombol Masuk.
        $request->session()->migrate(false);
        session(['reset_email' => $email, 'reset_sampai' => now()->addMinutes(10)->timestamp]);

        return $request->expectsJson()
            ? response()->json(['ok' => true])
            : redirect()->route('password.reset');
    }

    public function formReset(Request $request): View|RedirectResponse
    {
        if (! $this->izinReset($request)) {
            return redirect()->route('password.request')->withErrors(['email' => 'Sesi verifikasi habis. Ulangi permintaan reset password.']);
        }

        return view('auth.reset-password', ['email' => session('reset_email')]);
    }

    public function perbarui(Request $request): JsonResponse|RedirectResponse
    {
        if (! $this->izinReset($request)) {
            return $this->gagal($request, 'password', 'Sesi verifikasi habis. Ulangi permintaan reset password.', 419);
        }

        $data = $request->validate(
            ['password' => ['required', 'string', 'min:8', 'confirmed']],
            [
                'password.required' => 'Password baru wajib diisi.',
                'password.min' => 'Password minimal 8 karakter.',
                'password.confirmed' => 'Konfirmasi password tidak sama.',
            ]
        );

        $email = session('reset_email');
        $user = Pengguna::where('email', $email)->where('status_aktif', 1)->first();

        if (! $user) {
            return $this->gagal($request, 'password', 'Akun tidak ditemukan atau tidak aktif.', 404);
        }

        $user->password = $data['password']; // di-hash oleh cast 'hashed'
        $user->setRememberToken(Str::random(60));
        $user->save();
        $user->tokens()->delete(); // cabut token API lama

        DB::table('otp_reset_password')->where('email', $email)->delete();
        $request->session()->forget(['reset_email', 'reset_sampai', 'otp_email']);

        $pesan = 'Password berhasil diubah. Silakan masuk dengan password baru.';

        return $request->expectsJson()
            ? response()->json(['ok' => true, 'message' => $pesan, 'email' => $email])
            : redirect()->route('login')->with('status', $pesan);
    }

    protected function izinReset(Request $request): bool
    {
        return session('reset_email') && (int) session('reset_sampai', 0) >= now()->timestamp;
    }

    /** Galat: JSON untuk pop-up, kembali dengan pesan untuk halaman biasa. */
    protected function gagal(Request $request, string $kolom, string $pesan, int $status = 422): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['ok' => false, 'message' => $pesan, 'errors' => [$kolom => [$pesan]]], $status);
        }

        return back()->withInput($request->only('email'))->withErrors([$kolom => $pesan]);
    }

    protected function hash(string $kode, string $email): string
    {
        return hash_hmac('sha256', $kode . '|' . $email, (string) config('app.key'));
    }
}
