<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — E-Agenda Sekolah</title>

    {{-- Google Fonts: Plus Jakarta Sans (Judul) & Inter (Isi) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Animasi Halus Ringan untuk Pop-up Modal --}}
    <style>
        @keyframes modalFadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes modalScaleIn {
            from { opacity: 0; transform: translateY(10px) scale(0.96); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .animate-modal-backdrop {
            animation: modalFadeIn 0.18s ease-out forwards;
        }
        .animate-modal-card {
            animation: modalScaleIn 0.22s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
</head>
<body class="min-h-screen bg-white font-sans text-slate-900 antialiased selection:bg-[#0047AB] selection:text-white overflow-x-hidden">

    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">

        {{-- ==================== PANEL KIRI: BRANDING & FOTO GURU ==================== --}}
        <div class="bg-[#EDF4FC] flex flex-col p-6 sm:p-10 lg:p-12 xl:px-16 xl:py-12">

            {{-- Header Logo Sekolah --}}
            <div class="flex items-center gap-3">
                <div class="text-[#0047AB] shrink-0">
                    <svg class="w-8 h-8 sm:w-9 sm:h-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                        <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                    </svg>
                </div>
                <div>
                    <span class="block font-heading text-lg sm:text-xl font-extrabold tracking-tight text-slate-900 leading-none">E-Agenda</span>
                    <span class="block text-[10px] font-semibold tracking-wider text-slate-500 uppercase mt-1">SMK INOVASI MANDIRI</span>
                </div>
            </div>

            {{-- Konten Utama & Foto Guru (Diberi jarak atas lebih lega dari logo) --}}
            <div class="mt-12 sm:mt-16 lg:mt-20 mb-8 max-w-lg">
                {{-- Badge Pill --}}
                <div class="inline-flex items-center bg-white rounded-full px-3.5 py-1.5 shadow-2xs mb-5">
                    <span class="text-[10px] sm:text-[11px] font-bold tracking-wider text-[#0047AB] uppercase">
                        SATU RUANG, SEMUA TERHUBUNG
                    </span>
                </div>

                {{-- Headline (Plus Jakarta Sans) --}}
                <h1 class="font-heading text-2xl sm:text-4xl xl:text-[42px] font-extrabold text-[#0F172A] leading-[1.15] tracking-tight mb-3.5">
                    Belajar terarah.<br>
                    Kehadiran tercatat.
                </h1>

                {{-- Subheadline (Inter) --}}
                <p class="text-slate-500 text-xs sm:text-base leading-relaxed mb-6 sm:mb-8">
                    Dari agenda kelas hingga presensi sekolah,<br class="hidden sm:inline">
                    lebih mudah dikelola setiap hari.
                </p>

                {{-- Container Foto Karakter Guru --}}
                <div class="w-full max-w-md rounded-2xl overflow-hidden bg-white p-1.5 sm:p-2 shadow-md ring-1 ring-slate-200/70">
                    <img> foto...
                </div>
            </div>

            {{-- Footer Kiri (Otomatis terdorong ke bawah dengan mt-auto) --}}
            <div class="mt-auto flex flex-wrap items-center gap-2 sm:gap-3 text-xs pt-4">
                <span class="font-bold tracking-wider text-[#0047AB] uppercase text-[10px] sm:text-[11px]">TERINTEGRASI</span>
                <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 text-slate-500 text-[11px] sm:text-xs">
                    <span>Agenda pembelajaran</span>
                    <span class="text-slate-300">/</span>
                    <span>Presensi</span>
                    <span class="text-slate-300">/</span>
                    <span>Laporan sekolah</span>
                </div>
            </div>
        </div>

        {{-- ==================== PANEL KANAN: FORM LOGIN ==================== --}}
        <div class="bg-white flex flex-col justify-between p-6 sm:p-10 lg:p-12 xl:px-20 xl:py-12">

            <div class="hidden lg:block"></div>

            {{-- Kontainer Form --}}
            <div class="w-full max-w-md mx-auto my-auto py-4 lg:py-0">
                <span class="block text-[10px] sm:text-[11px] font-bold tracking-wider text-[#0047AB] uppercase mb-2.5 sm:mb-3">
                    PORTAL AKADEMIK SEKOLAH
                </span>

                {{-- Judul Form (Plus Jakarta Sans) --}}
                <h2 class="font-heading text-2xl sm:text-4xl font-extrabold text-[#0F172A] leading-[1.15] tracking-tight mb-2.5 sm:mb-3">
                    Selamat Datang<br>
                    Kembali!
                </h2>

                {{-- Deskripsi Form (Inter) --}}
                <p class="text-slate-500 text-xs sm:text-sm leading-relaxed mb-6 sm:mb-8">
                    Masuk untuk mengelola data akademik, agenda pembelajaran, dan presensi sekolah dalam satu tempat.
                </p>

                @if (session('status'))
                    <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-700">{{ session('status') }}</div>
                @endif
                @if ($errors->has('google'))
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-semibold text-red-700">{{ $errors->first('google') }}</div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="space-y-4 sm:space-y-5">
                    @csrf

                    {{-- Input Email --}}
                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5 sm:mb-2">
                            Email
                        </label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            autocomplete="email"
                            required
                            autofocus
                            class="w-full px-4 py-3 sm:py-3.5 rounded-xl border @error('email') border-red-400 focus:border-red-500 focus:ring-red-500/15 @else border-slate-200 focus:border-[#0047AB] focus:ring-[#0047AB]/15 @enderror bg-white text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-3 transition"
                        >
                        @error('email')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Input Password --}}
                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5 sm:mb-2">
                            Password
                        </label>
                        <div class="relative">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                placeholder="••••••••••••"
                                required
                                class="w-full px-4 py-3 sm:py-3.5 pr-12 rounded-xl border @error('password') border-red-400 focus:border-red-500 focus:ring-red-500/15 @else border-slate-200 focus:border-[#0047AB] focus:ring-[#0047AB]/15 @enderror bg-white text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-3 transition"
                            >
                            <button
                                type="button"
                                onclick="togglePassword()"
                                aria-label="Tampilkan atau sembunyikan password"
                                class="absolute right-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition cursor-pointer"
                            >
                                {{-- Ikon Mata Terbuka --}}
                                <svg id="eyeOpen" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                {{-- Ikon Mata Tertutup --}}
                                <svg id="eyeClosed" class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/>
                                    <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/>
                                    <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/>
                                    <line x1="2" x2="22" y1="2" y2="22"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Ingat Saya & Lupa Password (href backend tetap utuh, klik kiri buka pop-up) --}}
                    <div class="flex items-center justify-between pt-1">
                        <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                                {{ old('remember') ? 'checked' : '' }}
                                class="w-4 h-4 rounded border-slate-300 text-[#0047AB] accent-[#0047AB] focus:ring-[#0047AB]"
                            >
                            <span class="text-xs text-slate-600">Ingat saya</span>
                        </label>

                        <a
                            href="{{ route('password.request') }}"
                            onclick="openForgotModal(event)"
                            class="text-xs font-semibold text-[#0047AB] hover:text-blue-800 hover:underline transition"
                        >
                            Lupa password?
                        </a>
                    </div>

                    {{-- Tombol Submit --}}
                    <button
                        type="submit"
                        class="w-full bg-[#0047AB] hover:bg-blue-800 active:scale-[0.99] text-white font-semibold text-sm py-3.5 px-6 rounded-xl shadow-sm shadow-blue-900/20 flex items-center justify-center gap-2 transition cursor-pointer"
                    >
                        <span>Masuk</span>
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14"/>
                            <path d="m12 5 7 7-7 7"/>
                        </svg>
                    </button>
                </form>

                {{-- ==================== PEMISAH & TOMBOL LOGIN GOOGLE (SELALU TAMPIL) ==================== --}}
                <div class="flex items-center gap-3 my-5 text-[11px] font-medium text-slate-400">
                    <span class="flex-1 h-px bg-slate-200"></span>
                    <span>atau</span>
                    <span class="flex-1 h-px bg-slate-200"></span>
                </div>

                @if (config('services.google.client_id') && \Illuminate\Support\Facades\Route::has('auth.google'))
                    <a href="{{ route('auth.google') }}"
                       class="w-full inline-flex items-center justify-center gap-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 active:scale-[0.99] py-3 px-4 text-sm font-semibold text-slate-700 shadow-2xs transition cursor-pointer">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M22.5 12.2c0-.8-.1-1.5-.2-2.2H12v4.2h5.9a5 5 0 0 1-2.2 3.3v2.7h3.5c2.1-1.9 3.3-4.7 3.3-8z"/>
                            <path fill="#34A853" d="M12 23c3 0 5.4-1 7.2-2.7l-3.5-2.7c-1 .7-2.2 1-3.7 1-2.8 0-5.2-1.9-6-4.5H2.4v2.8A11 11 0 0 0 12 23z"/>
                            <path fill="#FBBC05" d="M6 14.1a6.6 6.6 0 0 1 0-4.2V7.1H2.4a11 11 0 0 0 0 9.8z"/>
                            <path fill="#EA4335" d="M12 5.4c1.6 0 3 .6 4.2 1.6l3.1-3.1A11 11 0 0 0 2.4 7.1L6 9.9c.8-2.6 3.2-4.5 6-4.5z"/>
                        </svg>
                        <span>Masuk dengan Google</span>
                    </a>
                @else
                    <button
                        type="button"
                        onclick="openModal('googleInfoModal')"
                        class="w-full inline-flex items-center justify-center gap-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 active:scale-[0.99] py-3 px-4 text-sm font-semibold text-slate-700 shadow-2xs transition cursor-pointer"
                    >
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M22.5 12.2c0-.8-.1-1.5-.2-2.2H12v4.2h5.9a5 5 0 0 1-2.2 3.3v2.7h3.5c2.1-1.9 3.3-4.7 3.3-8z"/>
                            <path fill="#34A853" d="M12 23c3 0 5.4-1 7.2-2.7l-3.5-2.7c-1 .7-2.2 1-3.7 1-2.8 0-5.2-1.9-6-4.5H2.4v2.8A11 11 0 0 0 12 23z"/>
                            <path fill="#FBBC05" d="M6 14.1a6.6 6.6 0 0 1 0-4.2V7.1H2.4a11 11 0 0 0 0 9.8z"/>
                            <path fill="#EA4335" d="M12 5.4c1.6 0 3 .6 4.2 1.6l3.1-3.1A11 11 0 0 0 2.4 7.1L6 9.9c.8-2.6 3.2-4.5 6-4.5z"/>
                        </svg>
                        <span>Masuk dengan Google</span>
                    </button>
                @endif

                {{-- Bantuan Admin: tiket (nama, email, masalah) yang dikirim ke email admin sekolah --}}
                <p class="text-center text-xs text-slate-400 mt-6">
                    Kesulitan masuk?
                    <a href="#" onclick="bukaTiket(event)" class="text-slate-600 font-medium hover:text-[#0047AB] hover:underline transition">Hubungi admin sekolah</a>
                </p>
            </div>

            {{-- Footer Copyright Kanan --}}
            <div class="text-center text-[11px] text-slate-400 pt-6 sm:pt-8">
                &copy; 2026 SMK INOVASI MANDIRI. Hak cipta dilindungi.
            </div>
        </div>

    </div>

    {{-- ==================== POP-UP 1: LUPA PASSWORD (email -> kode OTP -> password baru) ==================== --}}
    <div
        id="forgotPasswordModal"
        onclick="handleBackdropClick(event, 'forgotPasswordModal')"
        role="dialog"
        aria-modal="true"
        aria-labelledby="forgotModalTitle"
        class="animate-modal-backdrop fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/55 backdrop-blur-[2px] p-4 overflow-y-auto"
    >
        <div class="animate-modal-card bg-white rounded-3xl max-w-[440px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">

            {{-- Kepala pop-up (sama dengan pop-up Google): ikon kiri, tombol tutup kanan --}}
            <div class="flex items-start justify-between gap-3">
                <div id="fpIkon" class="w-12 h-12 rounded-2xl bg-[#EDF4FC] text-[#0047AB] flex items-center justify-center shrink-0">
                    <svg data-fp-ikon="email" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
                    <svg data-fp-ikon="otp" class="w-5 h-5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                    <svg data-fp-ikon="baru" class="w-5 h-5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    <svg data-fp-ikon="selesai" class="w-5 h-5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                </div>

                <button
                    type="button"
                    onclick="closeModal('forgotPasswordModal')"
                    aria-label="Tutup pop-up"
                    class="p-1.5 -mr-1.5 -mt-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>

            <input type="hidden" id="fpToken" value="{{ csrf_token() }}">

            {{-- ===== LANGKAH 1: EMAIL ===== --}}
            <div data-fp-langkah="email">
                <h3 id="forgotModalTitle" class="font-heading text-xl sm:text-[22px] font-extrabold text-[#0F172A] tracking-tight mt-5">Lupa password?</h3>
                <p class="text-xs sm:text-[13px] text-slate-500 mt-2 leading-relaxed">
                    Masukkan email akun Anda. Kami akan mengirim kode OTP 6 digit ke email tersebut.
                </p>

                <div class="mt-5">
                    <label for="fpEmail" class="block text-xs font-semibold text-slate-700 mb-1.5">Email akun</label>
                    <input id="fpEmail" type="email" placeholder="nama@email.com" autocomplete="email"
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#0047AB] focus:ring-3 focus:ring-[#0047AB]/15 bg-white text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none transition">
                </div>

                <div class="bg-[#EDF4FC]/80 rounded-xl px-4 py-3 mt-4 flex items-start gap-2.5 text-[#0047AB]">
                    <svg class="w-4 h-4 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                    <p class="text-[11px] sm:text-xs leading-relaxed">
                        Tidak punya akses ke email tersebut?
                        <a href="#" onclick="bukaTiket(event)" class="font-bold underline hover:text-blue-900">Hubungi admin sekolah</a>.
                    </p>
                </div>
            </div>

            {{-- ===== LANGKAH 2: KODE OTP ===== --}}
            <div data-fp-langkah="otp" class="hidden">
                <h3 class="font-heading text-xl sm:text-[22px] font-extrabold text-[#0F172A] tracking-tight mt-5">Masukkan kode OTP</h3>
                <p class="text-xs sm:text-[13px] text-slate-500 mt-2 leading-relaxed">
                    Jika akunnya terdaftar, kode 6 digit sudah dikirim ke <span id="fpEmailTampil" class="font-bold text-slate-800 break-all"></span>.
                    Periksa kotak masuk dan folder spam. Kode berlaku {{ config('sekolah.otp_menit', 15) }} menit.
                </p>

                <div class="mt-5">
                    <label for="fpKode" class="block text-xs font-semibold text-slate-700 mb-1.5">Kode OTP</label>
                    <input id="fpKode" type="text" inputmode="numeric" maxlength="6" autocomplete="one-time-code" placeholder="••••••"
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#0047AB] focus:ring-3 focus:ring-[#0047AB]/15 bg-white text-center text-xl font-bold tracking-[0.5em] text-slate-800 placeholder:text-slate-300 focus:outline-none transition">
                </div>

                <div class="flex items-center justify-between mt-3 text-xs">
                    <button type="button" id="fpKembaliEmail" class="font-semibold text-slate-500 hover:text-slate-800 cursor-pointer">Ganti email</button>
                    <button type="button" id="fpKirimUlang" class="font-semibold text-[#0047AB] hover:underline disabled:text-slate-400 disabled:no-underline disabled:cursor-not-allowed cursor-pointer">Kirim ulang kode</button>
                </div>
            </div>

            {{-- ===== LANGKAH 3: PASSWORD BARU ===== --}}
            <div data-fp-langkah="baru" class="hidden">
                <h3 class="font-heading text-xl sm:text-[22px] font-extrabold text-[#0F172A] tracking-tight mt-5">Buat password baru</h3>
                <p class="text-xs sm:text-[13px] text-slate-500 mt-2 leading-relaxed">Kode terverifikasi. Password minimal 8 karakter.</p>

                <div class="mt-5 space-y-4">
                    <div>
                        <label for="fpPassBaru" class="block text-xs font-semibold text-slate-700 mb-1.5">Password baru</label>
                        <input id="fpPassBaru" type="password" autocomplete="new-password" minlength="8"
                               class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#0047AB] focus:ring-3 focus:ring-[#0047AB]/15 bg-white text-sm text-slate-800 focus:outline-none transition">
                    </div>
                    <div>
                        <label for="fpPassUlang" class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi password</label>
                        <input id="fpPassUlang" type="password" autocomplete="new-password" minlength="8"
                               class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#0047AB] focus:ring-3 focus:ring-[#0047AB]/15 bg-white text-sm text-slate-800 focus:outline-none transition">
                    </div>
                </div>
            </div>

            {{-- ===== LANGKAH 4: SELESAI ===== --}}
            <div data-fp-langkah="selesai" class="hidden">
                <h3 class="font-heading text-xl sm:text-[22px] font-extrabold text-[#0F172A] tracking-tight mt-5">Password berhasil diubah</h3>
                <p class="text-xs sm:text-[13px] text-slate-500 mt-2.5 leading-relaxed">Silakan masuk dengan password baru Anda.</p>
            </div>

            {{-- Peringatan (mis. email belum aktif di server) --}}
            <div id="fpInfo" role="status" class="hidden mt-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs font-semibold leading-relaxed text-amber-800"></div>

            {{-- Pesan galat --}}
            <div id="fpGalat" role="alert" class="hidden mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-semibold leading-relaxed text-red-700"></div>

            {{-- Tombol aksi --}}
            <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center gap-2.5 pt-6">
                <button type="button" id="fpBatal" onclick="closeModal('forgotPasswordModal')"
                        class="sm:w-32 py-3 px-4 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0047AB] font-semibold text-xs sm:text-sm transition cursor-pointer">Batal</button>
                <button type="button" id="fpLanjut"
                        class="flex-1 py-3 px-5 rounded-xl bg-[#0047AB] hover:bg-blue-800 active:scale-[0.99] disabled:opacity-60 disabled:cursor-wait text-white font-semibold text-xs sm:text-sm shadow-sm shadow-blue-900/15 transition cursor-pointer">Kirim kode OTP</button>
            </div>
        </div>
    </div>

    {{-- ==================== POP-UP 2: INFO GOOGLE OAUTH BELUM DIKONFIGURASI ==================== --}}
    <div
        id="googleInfoModal"
        onclick="handleBackdropClick(event, 'googleInfoModal')"
        role="dialog"
        aria-modal="true"
        aria-labelledby="googleInfoTitle"
        class="animate-modal-backdrop fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/55 backdrop-blur-[2px] p-4 overflow-y-auto"
    >
        <div class="animate-modal-card bg-white rounded-3xl max-w-[400px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <div class="flex items-start justify-between gap-3">
                <div class="w-12 h-12 rounded-2xl bg-[#EDF4FC] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M22.5 12.2c0-.8-.1-1.5-.2-2.2H12v4.2h5.9a5 5 0 0 1-2.2 3.3v2.7h3.5c2.1-1.9 3.3-4.7 3.3-8z"/>
                        <path fill="#34A853" d="M12 23c3 0 5.4-1 7.2-2.7l-3.5-2.7c-1 .7-2.2 1-3.7 1-2.8 0-5.2-1.9-6-4.5H2.4v2.8A11 11 0 0 0 12 23z"/>
                        <path fill="#FBBC05" d="M6 14.1a6.6 6.6 0 0 1 0-4.2V7.1H2.4a11 11 0 0 0 0 9.8z"/>
                        <path fill="#EA4335" d="M12 5.4c1.6 0 3 .6 4.2 1.6l3.1-3.1A11 11 0 0 0 2.4 7.1L6 9.9c.8-2.6 3.2-4.5 6-4.5z"/>
                    </svg>
                </div>

                <button
                    type="button"
                    onclick="closeModal('googleInfoModal')"
                    aria-label="Tutup pop-up"
                    class="p-1.5 -mr-1.5 -mt-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <h3 id="googleInfoTitle" class="font-heading text-lg sm:text-xl font-extrabold text-[#0F172A] tracking-tight mt-5">
                Login Google belum aktif
            </h3>

            <p class="text-xs sm:text-[13px] text-slate-500 mt-2.5 leading-relaxed">
                Layanan masuk menggunakan akun Google belum dikonfigurasi pada sistem. Silakan masuk dengan email dan password atau hubungi admin sekolah.
            </p>

            <button
                type="button"
                onclick="closeModal('googleInfoModal')"
                class="w-full mt-7 py-3 px-5 rounded-xl bg-[#0047AB] hover:bg-blue-800 active:scale-[0.99] text-white font-semibold text-xs sm:text-sm transition cursor-pointer"
            >
                Mengerti
            </button>
        </div>
    </div>

    {{-- ==================== POP-UP 3: TIKET BANTUAN ==================== --}}
    @include('partials.modal-tiket', ['tiketTujuan' => 'admin sekolah', 'tiketUser' => null])

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeOpen = document.getElementById('eyeOpen');
            const eyeClosed = document.getElementById('eyeClosed');
            const isPassword = passwordInput.type === 'password';

            passwordInput.type = isPassword ? 'text' : 'password';
            eyeOpen.classList.toggle('hidden', isPassword);
            eyeClosed.classList.toggle('hidden', !isPassword);
        }

        function openForgotModal(event) {
            if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) {
                return;
            }
            event.preventDefault();
            forgot.mulai();
            openModal('forgotPasswordModal');
            setTimeout(() => document.getElementById('fpEmail').focus(), 50);
        }

        function openModal(id) {
            const modal = document.getElementById(id);
            if (!modal) return;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            if (!modal) return;

            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        function handleBackdropClick(event, id) {
            if (event.target.id === id) {
                closeModal(id);
            }
        }

        // ---- Lupa password: email -> kode OTP -> password baru -> selesai ----
        const forgot = (function () {
            const $ = (id) => document.getElementById(id);
            const URL_EMAIL = @json(route('password.email'));
            const URL_OTP = @json(route('password.otp.verify'));
            const URL_BARU = @json(route('password.update'));
            const TOMBOL = { email: 'Kirim kode OTP', otp: 'Verifikasi', baru: 'Simpan password', selesai: 'Masuk sekarang' };

            let langkah = 'email';
            let email = '';
            let sibuk = false;
            let jeda = null;

            function galat(pesan) {
                const g = $('fpGalat');
                g.textContent = pesan || '';
                g.classList.toggle('hidden', !pesan);
            }

            function info(pesan) {
                const i = $('fpInfo');
                i.textContent = pesan || '';
                i.classList.toggle('hidden', !pesan);
            }

            function tampil(nama) {
                langkah = nama;
                galat(null);
                info(null);
                document.querySelectorAll('[data-fp-langkah]').forEach((el) => el.classList.toggle('hidden', el.dataset.fpLangkah !== nama));
                document.querySelectorAll('[data-fp-ikon]').forEach((el) => el.classList.toggle('hidden', el.dataset.fpIkon !== nama));
                $('fpIkon').className = 'w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 '
                    + (nama === 'selesai' ? 'bg-emerald-50 text-emerald-600' : 'bg-[#EDF4FC] text-[#0047AB]');
                $('fpLanjut').textContent = TOMBOL[nama];
                $('fpBatal').classList.toggle('hidden', nama === 'selesai');
            }

            async function kirim(url, data) {
                const fd = new FormData();
                Object.keys(data).forEach((k) => fd.append(k, data[k]));
                let res;
                try {
                    res = await fetch(url, {
                        method: 'POST', body: fd, credentials: 'same-origin',
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': $('fpToken').value },
                    });
                } catch (e) {
                    throw new Error('Tidak dapat terhubung ke server. Periksa koneksi Anda, lalu coba lagi.');
                }
                let d = null;
                try { d = await res.json(); } catch (e) { /* bukan JSON */ }
                if (!res.ok) {
                    let pesan = d && d.errors ? Object.values(d.errors)[0][0] : (d && d.message);
                    if (res.status === 419) pesan = 'Sesi halaman habis. Muat ulang halaman, lalu coba lagi.';
                    if (res.status === 429) pesan = 'Terlalu banyak percobaan. Tunggu sebentar, lalu coba lagi.';
                    throw new Error(pesan || 'Terjadi kesalahan. Silakan coba lagi.');
                }
                return d;
            }

            function mulaiJeda() {
                const tombol = $('fpKirimUlang');
                let sisa = 60;
                clearInterval(jeda);
                tombol.disabled = true;
                tombol.textContent = 'Kirim ulang (' + sisa + ')';
                jeda = setInterval(() => {
                    sisa--;
                    if (sisa <= 0) { clearInterval(jeda); tombol.disabled = false; tombol.textContent = 'Kirim ulang kode'; return; }
                    tombol.textContent = 'Kirim ulang (' + sisa + ')';
                }, 1000);
            }

            async function kirimKode(ulang) {
                const d = await kirim(URL_EMAIL, { email: email });
                $('fpEmailTampil').textContent = d.email || email;
                if (!ulang) { $('fpKode').value = ''; tampil('otp'); setTimeout(() => $('fpKode').focus(), 50); }
                info(d.peringatan);
                mulaiJeda();
            }

            async function lanjut() {
                if (sibuk) return;
                galat(null);

                if (langkah === 'selesai') {
                    closeModal('forgotPasswordModal');
                    const login = document.getElementById('email');
                    if (login) { login.value = email; document.getElementById('password').focus(); }
                    return;
                }

                const tombol = $('fpLanjut');
                const label = tombol.textContent;
                sibuk = true;
                tombol.disabled = true;
                tombol.textContent = 'Memproses…';

                try {
                    if (langkah === 'email') {
                        email = $('fpEmail').value.trim().toLowerCase();
                        if (!email) throw new Error('Email wajib diisi.');
                        await kirimKode(false);
                    } else if (langkah === 'otp') {
                        await kirim(URL_OTP, { email: email, kode: $('fpKode').value.trim() });
                        $('fpPassBaru').value = ''; $('fpPassUlang').value = '';
                        tampil('baru');
                        setTimeout(() => $('fpPassBaru').focus(), 50);
                    } else if (langkah === 'baru') {
                        await kirim(URL_BARU, { password: $('fpPassBaru').value, password_confirmation: $('fpPassUlang').value });
                        tampil('selesai');
                    }
                } catch (e) {
                    galat(e.message);
                } finally {
                    sibuk = false;
                    tombol.disabled = false;
                    if (!tombol.textContent || tombol.textContent === 'Memproses…') tombol.textContent = TOMBOL[langkah] || label;
                }
            }

            $('fpLanjut').addEventListener('click', lanjut);
            ['fpEmail', 'fpKode', 'fpPassBaru', 'fpPassUlang'].forEach((id) =>
                $(id).addEventListener('keydown', (e) => { if (e.key === 'Enter') { e.preventDefault(); lanjut(); } }));
            $('fpKode').addEventListener('input', (e) => { e.target.value = e.target.value.replace(/\D/g, '').slice(0, 6); });
            $('fpKembaliEmail').addEventListener('click', () => tampil('email'));
            $('fpKirimUlang').addEventListener('click', async () => {
                if (sibuk) return;
                galat(null);
                try { sibuk = true; await kirimKode(true); } catch (e) { galat(e.message); } finally { sibuk = false; }
            });

            return {
                mulai() {
                    clearInterval(jeda);
                    const dariLogin = document.getElementById('email').value.trim();
                    if (dariLogin && !$('fpEmail').value) $('fpEmail').value = dariLogin;
                    tampil('email');
                },
            };
        })();

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeModal('forgotPasswordModal');
                closeModal('googleInfoModal');
            }
        });
    </script>
</body>
</html>