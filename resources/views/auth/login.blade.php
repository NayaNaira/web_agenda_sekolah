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

                <form method="POST" action="{{ route('login.store') }}" class="space-y-4 sm:space-y-5">
                    @csrf

                    {{-- Input Username --}}
                    <div>
                        <label for="username" class="block text-xs font-semibold text-slate-700 mb-1.5 sm:mb-2">
                            Username
                        </label>
                        <input
                            id="username"
                            name="username"
                            type="text"
                            value="{{ old('username') }}"
                            placeholder="Masukkan username Anda"
                            required
                            autofocus
                            class="w-full px-4 py-3 sm:py-3.5 rounded-xl border @error('username') border-red-400 focus:border-red-500 focus:ring-red-500/15 @else border-slate-200 focus:border-[#0047AB] focus:ring-[#0047AB]/15 @enderror bg-white text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-3 transition"
                        >
                        @error('username')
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

                    {{-- Ingat Saya & Lupa Password --}}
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

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[#0047AB] hover:text-blue-800 hover:underline">
                                Lupa password?
                            </a>
                        @else
                            <a href="#" class="text-xs font-semibold text-[#0047AB] hover:text-blue-800 hover:underline">
                                Lupa password?
                            </a>
                        @endif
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

                {{-- Bantuan Admin --}}
                <p class="text-center text-xs text-slate-400 mt-6">
                    Kesulitan masuk?
                    <a href="#" class="text-slate-600 font-medium hover:text-[#0047AB] transition">
                        Hubungi admin sekolah
                    </a>
                </p>
            </div>

            {{-- Footer Copyright Kanan --}}
            <div class="text-center text-[11px] text-slate-400 pt-6 sm:pt-8">
                &copy; 2026 SMK INOVASI MANDIRI. Hak cipta dilindungi.
            </div>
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
    </script>
</body>
</html>