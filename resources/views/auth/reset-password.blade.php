@extends('auth.kerangka')
@section('title', 'Password baru')
@section('isi')
@include('partials.favicon')
    <h1 class="font-heading text-2xl font-extrabold text-[#0F172A] leading-tight">Buat password baru</h1>
    <p class="text-xs sm:text-sm leading-relaxed text-slate-500 mt-2 mb-6">
        Kode OTP terverifikasi untuk <strong class="break-all">{{ $email }}</strong>. Password minimal 8 karakter.
    </p>

    <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        <div>
            <label for="password" class="block text-xs font-semibold text-slate-700 mb-2">Password baru</label>
            <input id="password" name="password" type="password" required autofocus autocomplete="new-password" minlength="8"
                   class="w-full px-4 py-3.5 rounded-xl border @error('password') border-red-400 @else border-slate-200 focus:border-[#0047AB] @enderror bg-white text-sm focus:outline-none focus:ring-3 focus:ring-[#0047AB]/15 transition">
            @error('password')<p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-2">Konfirmasi password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" minlength="8"
                   class="w-full px-4 py-3.5 rounded-xl border border-slate-200 focus:border-[#0047AB] bg-white text-sm focus:outline-none focus:ring-3 focus:ring-[#0047AB]/15 transition">
        </div>
        <button type="submit" class="w-full bg-[#0047AB] hover:bg-blue-800 text-white font-semibold text-sm py-3.5 rounded-xl transition cursor-pointer">Simpan password baru</button>
    </form>
@endsection
