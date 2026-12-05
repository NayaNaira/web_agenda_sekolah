<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') - EduAgenda</title>

    {{-- Google Fonts: Plus Jakarta Sans & Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    {{-- Vite / Tailwind CSS --}}
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .font-heading {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased">

    {{-- Backdrop Sidebar Mobile --}}
    <div
        id="adminSidebarBackdrop"
        onclick="toggleAdminSidebar()"
        class="fixed inset-0 z-30 hidden bg-slate-900/50 backdrop-blur-2xs lg:hidden"
    ></div>

    <div class="min-h-screen flex">
        {{-- ==================== SIDEBAR RUANG KERJA ADMIN ==================== --}}
        <aside
            id="adminSidebar"
            class="fixed inset-y-0 left-0 z-40 w-64 bg-white border-r border-slate-200/70 flex flex-col justify-between transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out"
        >
            <div>
                {{-- Logo & Nama Aplikasi --}}
                <div class="px-6 pt-6 pb-5 border-b border-slate-100">
                    <a href="{{ Route::has('admin.index') ? route('admin.index') : url('/admin/index') }}" class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-[#EDF4FC] text-[#0066FF] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                                <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                            </svg>
                        </div>
                        <span class="font-heading text-lg font-extrabold text-[#0F172A] tracking-tight">
                            EduAgenda
                        </span>
                    </a>
                    <p class="text-[11px] text-slate-400 mt-2">
                        Agenda &amp; Presensi Sekolah
                    </p>
                </div>

                {{-- Label Ruang Kerja --}}
                <div class="px-6 pt-5 pb-3">
                    <p class="text-[10px] font-bold tracking-wider text-slate-400 uppercase">
                        RUANG KERJA
                    </p>
                    <p class="font-heading text-sm font-extrabold text-[#0F172A] mt-0.5">
                        Admin
                    </p>
                </div>

                {{-- Menu Navigasi Admin --}}
                @php
                    $adminMenus = [
                        [
                            'label' => 'Dashboard',
                            'route' => 'admin.index',
                            'url'   => '/admin/index',
                            'match' => 'admin/index*',
                            'icon'  => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/>',
                        ],
                        [
                            'label' => 'Data Master',
                            'route' => 'admin.data_master',
                            'url'   => '/admin/data_master',
                            'match' => 'admin/data_master*',
                            'icon'  => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
                        ],
                        [
                            'label' => 'Penyesuaian Jadwal',
                            'route' => 'admin.penyesuaian_jadwal',
                            'url'   => '/admin/penyesuaian_jadwal',
                            'match' => 'admin/penyesuaian_jadwal*',
                            'icon'  => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><polyline points="16 11 18 13 22 9"/>',
                        ],
                        [
                            'label' => 'Pemantauan Agenda',
                            'route' => 'admin.pemantauan_agenda',
                            'url'   => '/admin/pemantauan_agenda',
                            'match' => 'admin/pemantauan_agenda*',
                            'icon'  => '<path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>',
                        ],
                        [
                            'label' => 'Pusat Laporan',
                            'route' => 'admin.pusat_laporan',
                            'url'   => '/admin/pusat_laporan',
                            'match' => 'admin/pusat_laporan*',
                            'icon'  => '<line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>',
                        ],
                    ];
                @endphp

                <nav class="px-3.5 space-y-1">
                    @foreach ($adminMenus as $menu)
                        @php
                            $isActive = request()->routeIs($menu['route'] . '*') || request()->is($menu['match']);
                            $href = Route::has($menu['route']) ? route($menu['route']) : url($menu['url']);
                        @endphp

                        <a
                            href="{{ $href }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs sm:text-[13px] transition {{ $isActive ? 'bg-[#EDF4FC] text-[#0066FF] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}"
                        >
                            <svg class="w-4 h-4 shrink-0 {{ $isActive ? 'text-[#0066FF]' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                {!! $menu['icon'] !!}
                            </svg>
                            <span>{{ $menu['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            {{-- Bagian Bawah Sidebar: Butuh Bantuan & Keluar --}}
            <div class="p-4 space-y-3">
                <div class="bg-[#F4F8FD] rounded-2xl p-4 flex items-start gap-3">
                    <div class="w-7 h-7 rounded-full bg-[#0066FF] text-white flex items-center justify-center shrink-0 mt-0.5">
                        <span class="text-xs font-bold">?</span>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-[#0F172A]">
                            Butuh bantuan?
                        </p>
                        <p class="text-[11px] text-slate-400 mt-0.5 leading-snug">
                            Hubungi admin sekolah
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ Route::has('logout') ? route('logout') : '#' }}">
                    @csrf
                    <button
                        type="{{ Route::has('logout') ? 'submit' : 'button' }}"
                        class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs sm:text-[13px] font-medium text-slate-500 hover:text-red-600 hover:bg-red-50/70 transition cursor-pointer"
                    >
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                            <polyline points="16 17 21 12 16 7"/>
                            <line x1="21" y1="12" x2="9" y2="12"/>
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- ==================== KONTEN UTAMA KANAN ==================== --}}
        <div class="flex-1 lg:pl-64 flex flex-col min-w-0">

            {{-- Topbar Sekolah & Akun --}}
            <header class="sticky top-0 z-20 bg-white/95 backdrop-blur-xs border-b border-slate-200/70 px-4 sm:px-8 py-3.5">
                <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        {{-- Tombol Menu Mobile --}}
                        <button
                            type="button"
                            onclick="toggleAdminSidebar()"
                            aria-label="Buka menu navigasi"
                            class="lg:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                        >
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="3" y1="12" x2="21" y2="12"/>
                                <line x1="3" y1="6" x2="21" y2="6"/>
                                <line x1="3" y1="18" x2="21" y2="18"/>
                            </svg>
                        </button>

                        <div>
                            <p class="text-[10px] sm:text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                                SMK INOVASI MANDIRI
                            </p>
                            <p class="text-xs sm:text-[13px] font-bold text-[#0F172A] mt-0.5">
                                Tahun ajaran 2026/2027 &bull; Semester Ganjil
                            </p>
                        </div>
                    </div>

                    {{-- Notifikasi & Akun Sekolah --}}
                    <div class="flex items-center gap-3 sm:gap-5">
                        {{-- Ikon Lonceng Notifikasi --}}
                        <div class="relative">
                            <button
                                type="button"
                                onclick="toggleTopbarDropdown('adminNotificationMenu')"
                                aria-label="Notifikasi"
                                class="relative p-2 rounded-xl text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                            >
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                                    <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                                </svg>
                                <span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-red-500 ring-2 ring-white"></span>
                            </button>

                            {{-- Dropdown Notifikasi --}}
                            <div
                                id="adminNotificationMenu"
                                class="hidden absolute right-0 mt-2 w-72 sm:w-80 bg-white rounded-2xl shadow-xl border border-slate-100 p-4 z-50"
                            >
                                <div class="flex items-center justify-between pb-2.5 border-b border-slate-100">
                                    <p class="text-xs font-bold text-[#0F172A]">Notifikasi hari ini</p>
                                    <span class="text-[11px] font-semibold text-[#0066FF]">2 baru</span>
                                </div>
                                <div class="divide-y divide-slate-100 text-xs mt-1">
                                    <div class="py-2.5">
                                        <p class="font-semibold text-slate-800">XI IPS 1 butuh pengganti</p>
                                        <p class="text-slate-400 mt-0.5">Maya Putri &bull; Sakit tugas (08.30&ndash;10.00)</p>
                                    </div>
                                    <div class="py-2.5">
                                        <p class="font-semibold text-slate-800">1 guru belum konfirmasi hadir</p>
                                        <p class="text-slate-400 mt-0.5">Ahmad Fauzi &bull; Fisika X IPA 2</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="h-6 w-px bg-slate-200/80 hidden sm:block"></div>

                        {{-- Akun Sekolah --}}
                        <div class="relative">
                            <button
                                type="button"
                                onclick="toggleTopbarDropdown('adminAccountMenu')"
                                class="flex items-center gap-3 text-left hover:bg-slate-50 px-2.5 py-1.5 rounded-xl transition cursor-pointer"
                            >
                                <div>
                                    <p class="text-xs font-bold text-[#0F172A]">
                                        Akun sekolah
                                    </p>
                                    <p class="text-[11px] text-slate-400">
                                        Profil &amp; keamanan
                                    </p>
                                </div>
                                <svg class="w-4 h-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="9 18 15 12 9 6"/>
                                </svg>
                            </button>

                            <div
                                id="adminAccountMenu"
                                class="hidden absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 p-2 z-50 text-xs"
                            >
                                <div class="px-3 py-2 border-b border-slate-100 mb-1">
                                    <p class="font-bold text-slate-800">Pak Agus Hidayat</p>
                                    <p class="text-[11px] text-slate-400">Admin Sekolah</p>
                                </div>
                                <a href="#" onclick="event.preventDefault()" class="block px-3 py-2 rounded-xl text-slate-600 hover:bg-slate-50 font-medium">
                                    Profil akun
                                </a>
                                <a href="#" onclick="event.preventDefault()" class="block px-3 py-2 rounded-xl text-slate-600 hover:bg-slate-50 font-medium">
                                    Ganti password
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Area Konten Halaman --}}
            <main class="flex-1 px-4 sm:px-8 py-6 sm:py-7">
                <div class="max-w-7xl mx-auto">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script>
        function toggleAdminSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('adminSidebarBackdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }

        function toggleTopbarDropdown(id) {
            const target = document.getElementById(id);
            const allDropdowns = ['adminNotificationMenu', 'adminAccountMenu'];

            allDropdowns.forEach(menuId => {
                if (menuId !== id) {
                    document.getElementById(menuId)?.classList.add('hidden');
                }
            });

            target?.classList.toggle('hidden');
        }

        document.addEventListener('click', function (event) {
            if (!event.target.closest('#adminNotificationMenu') && !event.target.closest('button[onclick*="adminNotificationMenu"]')) {
                document.getElementById('adminNotificationMenu')?.classList.add('hidden');
            }
            if (!event.target.closest('#adminAccountMenu') && !event.target.closest('button[onclick*="adminAccountMenu"]')) {
                document.getElementById('adminAccountMenu')?.classList.add('hidden');
            }
        });
    </script>
</body>
</html>