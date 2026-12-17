<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OtpResetPasswordMail;
use App\Models\Pengguna;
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
 *  2. Kode OTP 6 digit dikirim ke email SEMUA Super Admin (bukan ke pemilik akun).
 *  3. Super Admin meneruskan kode; pengguna memasukkannya di halaman verifikasi.
 *  4. Kode benar (sekali pakai, ada batas waktu & percobaan) -> pengguna membuat password baru.
 */
class LupaPasswordController extends Controller
{
    public function request(): View
    {
        return view('auth.lupa-password');
    }

    public function kirim(Request $request): RedirectResponse
    {
        $data = $request->validate(
            ['email' => ['required', 'email']],
            ['email.required' => 'Email wajib diisi.', 'email.email' => 'Format email tidak valid.']
        );
        $email = mb_strtolower(trim($data['email']));

        $penerima = Pengguna::query()
            ->where('status_aktif', 1)
            ->whereNotNull('email')
            ->whereHas('peran', fn ($q) => $q->where('nama_peran', 'Super Admin'))
            ->pluck('email')
            ->all();

        if (! $penerima) {
            return back()->withInput()->withErrors([
                'email' => 'Belum ada Super Admin aktif yang punya email. Hubungi admin sekolah.',
            ]);
        }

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
                Mail::to($penerima)->send(new OtpResetPasswordMail($user, $kode, $menit));
            } catch (\Throwable $e) {
                report($e);
                DB::table('otp_reset_password')->where('email', $email)->delete();

                return back()->withInput()->withErrors([
                    'email' => 'Kode OTP gagal dikirim. Coba lagi beberapa saat lagi atau hubungi admin sekolah.',
                ]);
            }
        }

        session(['otp_email' => $email]);

        return redirect()->route('password.otp')->with('status',
            'Jika email terdaftar, kode OTP sudah dikirim ke email Super Admin. Minta kode tersebut kepada Super Admin sekolah.');
    }

    public function formOtp(): View
    {
        return view('auth.verifikasi-otp', ['email' => session('otp_email')]);
    }

    public function periksaOtp(Request $request): RedirectResponse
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

        $gagal = fn (string $pesan) => back()->withInput(['email' => $email])->withErrors(['kode' => $pesan]);

        $otp = DB::table('otp_reset_password')
            ->where('email', $email)->whereNull('digunakan_pada')
            ->orderByDesc('id_otp')->first();

        if (! $otp || now()->gt($otp->kedaluwarsa_pada)) {
            return $gagal('Kode OTP tidak valid atau sudah kedaluwarsa. Minta kode baru.');
        }

        if ($otp->percobaan >= (int) config('sekolah.otp_maks_percobaan', 5)) {
            return $gagal('Terlalu banyak percobaan. Minta kode OTP baru.');
        }

        if (! hash_equals($otp->kode_hash, $this->hash($data['kode'], $email))) {
            DB::table('otp_reset_password')->where('id_otp', $otp->id_otp)->increment('percobaan');

            return $gagal('Kode OTP salah.');
        }

        // Sekali pakai.
        DB::table('otp_reset_password')->where('id_otp', $otp->id_otp)->update(['digunakan_pada' => now()]);

        $request->session()->regenerate();
        session(['reset_email' => $email, 'reset_sampai' => now()->addMinutes(10)->timestamp]);

        return redirect()->route('password.reset');
    }

    public function formReset(Request $request): View|RedirectResponse
    {
        if (! $this->izinReset($request)) {
            return redirect()->route('password.request')->withErrors(['email' => 'Sesi verifikasi habis. Ulangi permintaan reset password.']);
        }

        return view('auth.reset-password', ['email' => session('reset_email')]);
    }

    public function perbarui(Request $request): RedirectResponse
    {
        if (! $this->izinReset($request)) {
            return redirect()->route('password.request')->withErrors(['email' => 'Sesi verifikasi habis. Ulangi permintaan reset password.']);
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
            return redirect()->route('password.request')->withErrors(['email' => 'Akun tidak ditemukan atau tidak aktif.']);
        }

        $user->password = $data['password']; // di-hash oleh cast 'hashed'
        $user->setRememberToken(Str::random(60));
        $user->save();
        $user->tokens()->delete(); // cabut token API lama

        DB::table('otp_reset_password')->where('email', $email)->delete();
        $request->session()->forget(['reset_email', 'reset_sampai', 'otp_email']);

        return redirect()->route('login')->with('status', 'Password berhasil diubah. Silakan masuk dengan password baru.');
    }

    protected function izinReset(Request $request): bool
    {
        return session('reset_email') && (int) session('reset_sampai', 0) >= now()->timestamp;
    }

    protected function hash(string $kode, string $email): string
    {
        return hash_hmac('sha256', $kode . '|' . $email, (string) config('app.key'));
    }
}
