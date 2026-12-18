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

                {{-- Bantuan Admin --}}
                <p class="text-center text-xs text-slate-400 mt-6">
                    Kesulitan masuk?
                    @if (config('sekolah.kontak_admin_wa'))
                        <a href="https://wa.me/{{ config('sekolah.kontak_admin_wa') }}" target="_blank" rel="noopener"
                           class="text-slate-600 font-medium hover:text-[#0047AB] transition">Hubungi admin sekolah</a>
                    @else
                        <span class="text-slate-600 font-medium">Hubungi admin sekolah</span>
                    @endif
                </p>
            </div>

            {{-- Footer Copyright Kanan --}}
            <div class="text-center text-[11px] text-slate-400 pt-6 sm:pt-8">
                &copy; 2026 SMK INOVASI MANDIRI. Hak cipta dilindungi.
            </div>
        </div>

    </div>

    {{-- ==================== POP-UP 1: LUPA PASSWORD ==================== --}}
    @php
        $hasPasswordEmailRoute = \Illuminate\Support\Facades\Route::has('password.email');
    @endphp
    <div
        id="forgotPasswordModal"
        onclick="handleBackdropClick(event, 'forgotPasswordModal')"
        role="dialog"
        aria-modal="true"
        aria-labelledby="forgotModalTitle"
        class="animate-modal-backdrop fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/55 backdrop-blur-[2px] p-4 overflow-y-auto"
    >
        <div class="animate-modal-card bg-white rounded-3xl max-w-[440px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">

            {{-- STATE 1: FORM INPUT EMAIL RESET --}}
            <div id="forgotFormState">
                <div class="flex items-start justify-between gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-[#EDF4FC] text-[#0047AB] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    </div>

                    <button
                        type="button"
                        onclick="closeModal('forgotPasswordModal')"
                        aria-label="Tutup pop-up"
                        class="p-1.5 -mr-1.5 -mt-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                    >
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 6 6 18M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <h3 id="forgotModalTitle" class="font-heading text-xl sm:text-[22px] font-extrabold text-[#0F172A] tracking-tight mt-5">
                    Lupa password?
                </h3>

                <p class="text-xs sm:text-[13px] text-slate-500 mt-2 leading-relaxed">
                    Masukkan alamat email akun sekolah Anda. Kami akan mengirimkan tautan untuk mengatur ulang password Anda.
                </p>

                <form
                    id="forgotPasswordForm"
                    method="POST"
                    action="{{ $hasPasswordEmailRoute ? route('password.email') : '#' }}"
                    data-demo="{{ $hasPasswordEmailRoute ? '0' : '1' }}"
                    onsubmit="handleForgotPasswordSubmit(event)"
                    class="mt-5 space-y-4"
                >
                    @csrf

                    <div>
                        <label for="reset_email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Email akun sekolah
                        </label>
                        <input
                            id="reset_email"
                            name="email"
                            type="email"
                            placeholder="nama@email.com"
                            autocomplete="email"
                            required
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#0047AB] focus:ring-3 focus:ring-[#0047AB]/15 bg-white text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none transition"
                        >
                    </div>

                    {{-- Info Bantuan Admin Sekolah --}}
                    <div class="bg-[#EDF4FC]/80 rounded-xl px-4 py-3 flex items-start gap-2.5 text-[#0047AB]">
                        <svg class="w-4 h-4 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M12 16v-4"/>
                            <path d="M12 8h.01"/>
                        </svg>
                        <p class="text-[11px] sm:text-xs leading-relaxed">
                            Tidak punya akses ke email tersebut?
                            @if (config('sekolah.kontak_admin_wa'))
                                <a href="https://wa.me/{{ config('sekolah.kontak_admin_wa') }}" target="_blank" rel="noopener" class="font-bold underline hover:text-blue-900">
                                    Hubungi admin sekolah
                                </a>
                            @else
                                <span class="font-bold">Hubungi admin sekolah</span>
                            @endif
                            untuk reset manual.
                        </p>
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center gap-2.5 pt-2">
                        <button
                            type="button"
                            onclick="closeModal('forgotPasswordModal')"
                            class="sm:w-32 py-3 px-4 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0047AB] font-semibold text-xs sm:text-sm transition cursor-pointer"
                        >
                            Batal
                        </button>

                        <button
                            type="submit"
                            class="flex-1 py-3 px-5 rounded-xl bg-[#0047AB] hover:bg-blue-800 active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-sm shadow-blue-900/15 transition cursor-pointer"
                        >
                            Kirim tautan reset
                        </button>
                    </div>
                </form>
            </div>

            {{-- STATE 2: KONFIRMASI BERHASIL (MODE PROTOTYPE / JIKA route password.email BELUM ADA) --}}
            <div id="forgotSuccessState" class="hidden">
                <div class="flex items-start justify-between gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                    </div>

                    <button
                        type="button"
                        onclick="closeModal('forgotPasswordModal')"
                        aria-label="Tutup pop-up"
                        class="p-1.5 -mr-1.5 -mt-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                    >
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 6 6 18M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <h3 class="font-heading text-xl sm:text-[22px] font-extrabold text-[#0F172A] tracking-tight mt-5">
                    Permintaan terkirim
                </h3>

                <p class="text-xs sm:text-[13px] text-slate-500 mt-2.5 leading-relaxed">
                    Jika alamat <span id="resetEmailPreview" class="font-bold text-slate-800"></span> terdaftar, tautan untuk mengatur ulang password akan dikirim ke kotak masuk email Anda.
                </p>

                <button
                    type="button"
                    onclick="closeModal('forgotPasswordModal')"
                    class="w-full mt-7 py-3.5 px-5 rounded-xl bg-[#0047AB] hover:bg-blue-800 active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-sm transition cursor-pointer"
                >
                    Kembali ke halaman masuk
                </button>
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
            openModal('forgotPasswordModal', true);
        }

        function openModal(id, isForgot = false) {
            const modal = document.getElementById(id);
            if (!modal) return;

            if (isForgot) {
                document.getElementById('forgotFormState').classList.remove('hidden');
                document.getElementById('forgotSuccessState').classList.add('hidden');

                const loginEmail = document.getElementById('email').value.trim();
                const resetInput = document.getElementById('reset_email');
                if (loginEmail && !resetInput.value) {
                    resetInput.value = loginEmail;
                }
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');

            if (isForgot) {
                setTimeout(() => document.getElementById('reset_email').focus(), 50);
            }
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

        function handleForgotPasswordSubmit(event) {
            const form = event.currentTarget;
            if (form.dataset.demo === '1') {
                event.preventDefault();
                const emailVal = document.getElementById('reset_email').value.trim();
                document.getElementById('resetEmailPreview').textContent = emailVal;
                document.getElementById('forgotFormState').classList.add('hidden');
                document.getElementById('forgotSuccessState').classList.remove('hidden');
            }
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeModal('forgotPasswordModal');
                closeModal('googleInfoModal');
            }
        });
    </script>
</body>
</html>