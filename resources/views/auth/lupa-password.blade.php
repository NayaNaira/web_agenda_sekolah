@extends('auth.kerangka')
@section('title', 'Lupa password')
@section('isi')
    <h1 class="font-heading text-2xl font-extrabold text-[#0F172A] leading-tight">Lupa password?</h1>
    <p class="text-xs sm:text-sm leading-relaxed text-slate-500 mt-2 mb-6">
        Masukkan email akun Anda. Kode OTP dikirim ke email <strong>Super Admin</strong> sekolah; minta kode tersebut kepada Super Admin, lalu masukkan di langkah berikutnya.
    </p>

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="block text-xs font-semibold text-slate-700 mb-2">Email akun</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com"
                   class="w-full px-4 py-3.5 rounded-xl border @error('email') border-red-400 @else border-slate-200 focus:border-[#0047AB] @enderror bg-white text-sm placeholder:text-slate-400 focus:outline-none focus:ring-3 focus:ring-[#0047AB]/15 transition">
            @error('email')<p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
        </div>
        <button type="submit" class="w-full bg-[#0047AB] hover:bg-blue-800 text-white font-semibold text-sm py-3.5 rounded-xl transition cursor-pointer">Kirim kode OTP</button>
    </form>

    <p class="text-center text-xs text-slate-400 mt-5">
        Sudah punya kode? <a href="{{ route('password.otp') }}" class="font-semibold text-slate-600 hover:text-[#0047AB]">Masukkan kode OTP</a>
    </p>
@endsection
