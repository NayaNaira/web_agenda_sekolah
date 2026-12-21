<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Kepala Sekolah') - EduAgenda</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F6F8FC] text-slate-800 antialiased">

    {{-- Overlay Sidebar Mobile --}}
    <div
        id="mobileSidebarOverlay"
        onclick="toggleMobileSidebar()"
        class="fixed inset-0 z-30 bg-slate-900/40 backdrop-blur-2xs hidden lg:hidden"
    ></div>

    <div class="min-h-screen flex">
        {{-- ==================== SIDEBAR KEPALA SEKOLAH ==================== --}}
        <aside
            id="sidebarNav"
            aria-label="Navigasi utama Kepala Sekolah"
            class="fixed lg:sticky top-0 left-0 z-40 h-screen w-[240px] shrink-0 bg-white border-r border-slate-200/70 flex flex-col justify-between overflow-y-auto -translate-x-full lg:translate-x-0 transition-transform duration-200"
        >
            <div>
                {{-- Brand Logo --}}
                <div class="px-5 pt-6 pb-5 border-b border-slate-100">
                    <a href="{{ route('kepala-sekolah.dashboard') }}" class="flex items-center gap-2.5">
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

                {{-- Role & Menu --}}
                <div class="px-3.5 py-5">
                    <p class="px-2.5 text-[10px] font-bold tracking-wider text-slate-400 uppercase">Ruang Kerja</p>
                    <p class="px-2.5 text-xs font-bold text-slate-800 mt-0.5 mb-3">Kepala Sekolah</p>

                    <nav class="space-y-1">
                        {{-- Dashboard --}}
                        <a
                            href="{{ route('kepala-sekolah.dashboard') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('kepala-sekolah.dashboard') ? 'bg-[#EDF4FC] text-[#0066FF]' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                        >
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="7" height="7" x="3" y="3" rx="1"/>
                                <rect width="7" height="7" x="14" y="3" rx="1"/>
                                <rect width="7" height="7" x="14" y="14" rx="1"/>
                                <rect width="7" height="7" x="3" y="14" rx="1"/>
                            </svg>
                            <span>Dashboard</span>
                        </a>

                        {{-- Monitoring Agenda --}}
                        <a
                            href="{{ route('kepala-sekolah.monitoring') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('kepala-sekolah.monitoring') ? 'bg-[#EDF4FC] text-[#0066FF]' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                        >
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 3v18h18"/>
                                <path d="M18 17V9"/>
                                <path d="M13 17V5"/>
                                <path d="M8 17v-3"/>
                            </svg>
                            <span>Monitoring Agenda</span>
                        </a>

                        {{-- Rekap seluruh kelas --}}
                        <a
                            href="{{ route('kepala-sekolah.rekap-kelas') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('kepala-sekolah.rekap-kelas') ? 'bg-[#EDF4FC] text-[#0066FF]' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                        >
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 3v18h18"/>
                                <path d="M7 16v-4"/>
                                <path d="M12 16V8"/>
                                <path d="M17 16v-6"/>
                            </svg>
                            <span>Rekap seluruh kelas</span>
                        </a>

                        {{-- Rekap guru --}}
                        <a
                            href="{{ route('kepala-sekolah.rekap-guru') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('kepala-sekolah.rekap-guru') ? 'bg-[#EDF4FC] text-[#0066FF]' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                        >
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                            <span>Rekap guru</span>
                        </a>

                        {{-- Laporan & ekspor --}}
                        <a
                            href="{{ route('kepala-sekolah.laporan') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('kepala-sekolah.laporan*') ? 'bg-[#EDF4FC] text-[#0066FF]' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                        >
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                <polyline points="14 2 14 8 20 8"/>
                                <line x1="16" y1="13" x2="8" y2="13"/>
                                <line x1="16" y1="17" x2="8" y2="17"/>
                            </svg>
                            <span>Laporan &amp; ekspor</span>
                        </a>
                    </nav>
                </div>
            </div>

            {{-- Footer Sidebar --}}
            <div class="p-3.5 space-y-2">
                <button type="button" onclick="bukaTiket(event)" class="w-full text-left bg-[#F8FAFC] hover:bg-[#EDF4FC] rounded-xl p-3 flex items-center gap-2.5 transition cursor-pointer">
                    <span class="w-7 h-7 rounded-full bg-[#EDF4FC] text-[#0066FF] flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/>
                            <path d="M12 17h.01"/>
                        </svg>
                    </span>
                    <div>
                        <p class="text-[11px] font-bold text-slate-700">Butuh bantuan?</p>
                        <p class="text-[10px] text-slate-400">Hubungi admin sekolah</p>
                    </div>
                </button>

                <a
                    href="#" onclick="event.preventDefault(); document.getElementById('logoutForm').submit();"
                    class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-slate-500 hover:bg-slate-50 hover:text-slate-800 transition"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    <span>Keluar</span>
                </a>
            </div>
        </aside>
        <form id="logoutForm" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>

        {{-- ==================== AREA KONTEN UTAMA ==================== --}}
        <div class="flex-1 min-w-0 flex flex-col">
            {{-- Topbar --}}
            <header class="sticky top-0 z-20 bg-white/95 backdrop-blur-xs border-b border-slate-200/70 px-4 sm:px-8 py-3.5 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        onclick="toggleMobileSidebar()"
                        aria-label="Buka menu navigasi"
                        class="lg:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                    >
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="3" y1="12" x2="21" y2="12"/>
                            <line x1="3" y1="6" x2="21" y2="6"/>
                            <line x1="3" y1="18" x2="21" y2="18"/>
                        </svg>
                    </button>

                    <div>
                        <p class="text-[10px] font-bold tracking-wider text-slate-400 uppercase">SMK INOVASI MANDIRI</p>
                        <p class="text-xs sm:text-[13px] font-bold text-slate-800">Tahun ajaran 2026/2027 &middot; Semester Ganjil</p>
                    </div>
                </div>

                <div class="flex items-center gap-3 sm:gap-5">
                    @yield('topbar_extra')

                    <button
                        type="button"
                        aria-label="Notifikasi"
                        class="relative p-2 rounded-xl text-slate-500 hover:bg-slate-100 transition cursor-pointer"
                    >
                        <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
                            <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
                        </svg>
                        <span class="w-2 h-2 rounded-full bg-rose-500 absolute top-2 right-2"></span>
                    </button>

                    <div class="flex items-center gap-2 text-left cursor-pointer">
                        <div>
                            <p class="text-xs font-bold text-slate-800 leading-tight">Akun sekolah</p>
                            <p class="text-[10px] text-slate-400 leading-tight">Profil &amp; keamanan</p>
                        </div>
                        <svg class="w-3.5 h-3.5 text-slate-400 hidden sm:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m9 18 6-6-6-6"/>
                        </svg>
                    </div>
                </div>
            </header>

            {{-- Konten Halaman --}}
            <main class="flex-1 p-4 sm:p-8 max-w-[1400px] w-full mx-auto">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function toggleMobileSidebar() {
            const sidebar = document.getElementById('sidebarNav');
            const overlay = document.getElementById('mobileSidebarOverlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
    </script>
    {{-- Pop-up tiket: guru/kepala sekolah/siswa menghubungi ADMIN sekolah (bukan Super Admin). --}}
    @include('partials.modal-tiket', ['tiketTujuan' => 'admin sekolah', 'tiketUser' => auth()->user()])
</body>
</html>