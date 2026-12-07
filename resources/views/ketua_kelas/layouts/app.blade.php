<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Ketua Kelas') - EduAgenda</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F6F8FC] text-slate-800 antialiased">
    <div class="min-h-screen flex items-start">
        {{-- Overlay Mobile Sidebar --}}
        <div
            id="mobileSidebarOverlay"
            onclick="toggleMobileSidebar()"
            class="fixed inset-0 z-30 bg-slate-900/40 hidden lg:hidden"
        ></div>

        {{-- ==================== SIDEBAR KETUA KELAS (DIAM / STICKY) ==================== --}}
        <aside
            id="ketuaSidebar"
            class="fixed lg:sticky top-0 left-0 z-40 h-screen w-[240px] shrink-0 overflow-y-auto bg-white border-r border-slate-200/70 flex flex-col justify-between transition-transform duration-200 -translate-x-full lg:translate-x-0"
        >
            <div>
                 {{-- Brand Logo --}}
                <div class="px-5 pt-6 pb-5 border-b border-slate-100">
                    <a href="{{ url('/ketua_kelas') }}" class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-[#EDF4FC] text-[#0066FF] flex items-center justify-center shrink-0">
                            <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                                <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                            </svg>
                        </span>
                        <span class="font-heading text-base font-extrabold text-[#0F172A] tracking-tight">EduAgenda</span>
                    </a>
                    <p class="text-[11px] text-slate-400 mt-2">Agenda &amp; Presensi Sekolah</p>
                </div>

                {{-- Menu Navigasi --}}
                <div class="px-3.5 py-5">
                    <p class="px-2.5 text-[10px] font-bold tracking-wider text-slate-400 uppercase">Ruang Kerja</p>
                    <p class="px-2.5 text-xs font-bold text-slate-800 mt-0.5 mb-3">Ketua Kelas</p>

                    <nav class="space-y-1">
                        {{-- Dashboard --}}
                        <a
                            href="{{ url('/ketua_kelas') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->is('ketua_kelas') ? 'bg-[#EDF4FC] text-[#0066FF]' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                        >
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="7" height="7" x="3" y="3" rx="1"/>
                                <rect width="7" height="7" x="14" y="3" rx="1"/>
                                <rect width="7" height="7" x="14" y="14" rx="1"/>
                                <rect width="7" height="7" x="3" y="14" rx="1"/>
                            </svg>
                            <span>Dashboard</span>
                        </a>

                        {{-- Jadwal kelas --}}
                        <a
                            href="{{ url('/ketua_kelas/jadwal_kelas') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->is('ketua_kelas/jadwal_kelas*') ? 'bg-[#EDF4FC] text-[#0066FF]' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                        >
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="18" height="18" x="3" y="4" rx="2" ry="2"/>
                                <line x1="16" x2="16" y1="2" y2="6"/>
                                <line x1="8" x2="8" y1="2" y2="6"/>
                                <line x1="3" x2="21" y1="10" y2="10"/>
                            </svg>
                            <span>Jadwal kelas</span>
                        </a>

                        {{-- Konfirmasi guru --}}
                        <a
                            href="{{ url('/ketua_kelas/konfirmasi_guru') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->is('ketua_kelas/konfirmasi_guru*') ? 'bg-[#EDF4FC] text-[#0066FF]' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                        >
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="9 11 12 14 22 4"/>
                                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                            </svg>
                            <span>Konfirmasi guru</span>
                        </a>

                        {{-- Presensi --}}
                        <a
                            href="{{ url('/ketua_kelas/presensi') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->is('ketua_kelas/presensi*') ? 'bg-[#EDF4FC] text-[#0066FF]' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                        >
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="9 11 12 14 22 4"/>
                                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                            </svg>
                            <span>Presensi</span>
                        </a>

                        {{-- Riwayat konfirmasi --}}
                        <a
                            href="{{ url('/ketua_kelas/riwayat_konfirmasi') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->is('ketua_kelas/riwayat_konfirmasi*') ? 'bg-[#EDF4FC] text-[#0066FF]' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                        >
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="18" height="18" x="3" y="4" rx="2" ry="2"/>
                                <line x1="16" x2="16" y1="2" y2="6"/>
                                <line x1="8" x2="8" y1="2" y2="6"/>
                                <line x1="3" x2="21" y1="10" y2="10"/>
                                <path d="M12 14v3l2 1"/>
                            </svg>
                            <span>Riwayat konfirmasi</span>
                        </a>
                    </nav>
                </div>
                
            
            {{-- Footer Sidebar --}}
            <div class="p-4 space-y-3">
                <div class="bg-[#F4F7FB] rounded-2xl p-3.5 flex items-center gap-3">
                    <div class="w-7 h-7 rounded-full border-2 border-[#0066FF] text-[#0066FF] flex items-center justify-center shrink-0 text-xs font-extrabold">
                        ?
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-800">Butuh bantuan?</p>
                        <p class="text-[11px] text-slate-400">Hubungi admin sekolah</p>
                    </div>
                </div>

                <a
                    href="{{ url('/login') }}"
                    class="flex items-center gap-2.5 px-3.5 py-2 text-xs font-medium text-slate-500 hover:text-red-600 transition"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    <span>Keluar</span>
                </a>
            </div>
        </aside>

        {{-- ==================== AREA KONTEN KANAN ==================== --}}
        <div class="flex-1 flex flex-col min-w-0 min-h-screen">
            {{-- Topbar --}}
            <header class="bg-white border-b border-slate-200/70 px-4 sm:px-8 py-3.5 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        onclick="toggleMobileSidebar()"
                        aria-label="Buka menu"
                        class="lg:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100"
                    >
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="3" y1="12" x2="21" y2="12"/>
                            <line x1="3" y1="6" x2="21" y2="6"/>
                            <line x1="3" y1="18" x2="21" y2="18"/>
                        </svg>
                    </button>

                    <div>
                        <p class="text-[10px] font-bold tracking-wider text-slate-400 uppercase">SMK INOVASI MANDIRI</p>
                        <p class="text-xs sm:text-sm font-bold text-slate-900 mt-0.5">
                            Tahun ajaran 2026/2027 &middot; Semester Ganjil
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3 sm:gap-5">
                    <button
                        type="button"
                        title="Notifikasi"
                        class="relative p-2 rounded-xl text-slate-500 hover:bg-slate-100 transition cursor-pointer"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                        </svg>
                        <span class="w-1.5 h-1.5 rounded-full bg-red-500 absolute top-2 right-2"></span>
                    </button>

                    <a
                        href="{{ url('/ketua_kelas') }}"
                        class="flex items-center gap-3 pl-2 text-left hover:opacity-80 transition"
                    >
                        <div class="hidden sm:block">
                            <p class="text-xs font-bold text-slate-900">Akun sekolah</p>
                            <p class="text-[11px] text-slate-400">Profil &amp; keamanan</p>
                        </div>
                        <svg class="w-4 h-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 18 15 12 9 6"/>
                        </svg>
                    </a>
                </div>
            </header>

            {{-- Konten Utama --}}
            <main class="flex-1 p-5 sm:p-8 max-w-[1280px] w-full mx-auto">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function toggleMobileSidebar() {
            const sidebar = document.getElementById('ketuaSidebar');
            const overlay = document.getElementById('mobileSidebarOverlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
    </script>
</body>
</html>
