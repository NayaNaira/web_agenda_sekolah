@extends('auth.kerangka')
@section('title', 'Verifikasi OTP')
@section('isi')
    <h1 class="font-heading text-2xl font-extrabold text-[#0F172A] leading-tight">Masukkan kode OTP</h1>
    <p class="text-xs sm:text-sm leading-relaxed text-slate-500 mt-2 mb-6">
        Kode 6 angka diterima dari Super Admin sekolah dan berlaku {{ config('sekolah.otp_menit') }} menit.
    </p>

    <form method="POST" action="{{ route('password.otp.verify') }}" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="block text-xs font-semibold text-slate-700 mb-2">Email akun</label>
            <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required placeholder="nama@email.com"
                   class="w-full px-4 py-3.5 rounded-xl border border-slate-200 focus:border-[#0047AB] bg-white text-sm placeholder:text-slate-400 focus:outline-none focus:ring-3 focus:ring-[#0047AB]/15 transition">
            @error('email')<p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="kode" class="block text-xs font-semibold text-slate-700 mb-2">Kode OTP</label>
            <input id="kode" name="kode" type="text" inputmode="numeric" maxlength="6" autocomplete="one-time-code" required autofocus placeholder="••••••"
                   class="w-full px-4 py-3.5 rounded-xl border @error('kode') border-red-400 @else border-slate-200 focus:border-[#0047AB] @enderror bg-white text-center text-xl font-bold tracking-[0.5em] placeholder:text-slate-300 focus:outline-none focus:ring-3 focus:ring-[#0047AB]/15 transition">
            @error('kode')<p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
        </div>
        <button type="submit" class="w-full bg-[#0047AB] hover:bg-blue-800 text-white font-semibold text-sm py-3.5 rounded-xl transition cursor-pointer">Verifikasi</button>
    </form>

    <p class="text-center text-xs text-slate-400 mt-5">
        Belum menerima kode? <a href="{{ route('password.request') }}" class="font-semibold text-slate-600 hover:text-[#0047AB]">Minta kode baru</a>
    </p>
@endsection
