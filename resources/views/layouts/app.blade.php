{{-- Layout panel Super Admin & Admin (gaya sama dengan panel Guru Pengajar) --}}
@php
    use App\Support\Panel;

    $pengguna = auth()->user();
    $peranPanel = Panel::label();
    $tahunAjaranAktif = \App\Models\TahunAjaran::where('status_aktif', true)->first();

    $ikon = [
        'dashboard' => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/>',
        'pengguna' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'guru' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'siswa' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'kelas' => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/>',
        'mata_pelajaran' => '<path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>',
        'jadwal_pelajaran' => '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
        'agenda' => '<path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>',
        'impor' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="14" y2="17"/>',
        'laporan' => '<line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>',
        'tahun_ajaran' => '<circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/>',
        'staf' => '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>',
        'kurikulum' => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>',
        'penugasan_perwakilan_kelas' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><polyline points="16 11 18 13 22 9"/>',
        'ketidakhadiran_guru' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="17" y1="8" x2="22" y2="13"/><line x1="22" y1="8" x2="17" y2="13"/>',
        'presensi_siswa' => '<polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>',
        'kehadiran_guru' => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
        'login_logs' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
        'riwayat_impor_ekspor' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>',
        'default' => '<circle cx="12" cy="12" r="3"/>',
    ];

    $menu = Panel::menu();
    $resourceAktif = request()->route('resource');

    $menuAktif = function (array $m) use ($resourceAktif) {
        if ($m['route']) {
            return request()->routeIs('*.' . $m['route']) || request()->routeIs('*.' . $m['route'] . '.*');
        }

        return $resourceAktif && in_array($resourceAktif, $m['keys'], true);
    };
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard ' . $peranPanel) - EduAgenda</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-heading { font-family: 'Plus Jakarta Sans', sans-serif; }

        /* Lencana status dari CrudFormatter (Aktif / Nonaktif) */
        .badge { display: inline-flex; padding: .4rem 1rem; border-radius: .75rem; font-size: 11px; font-weight: 700; }
        .badge.ok { background: #E8F6EE; color: #15803D; }
        .badge.off { background: #E9F2FD; color: #4B6A9B; }
    </style>
</head>

<body class="bg-[#F2F7FD] text-slate-800 antialiased">

<div class="min-h-screen flex items-start">

    {{-- Overlay Mobile --}}
    <div
        id="mobileSidebarOverlay"
        onclick="toggleMobileSidebar()"
        class="fixed inset-0 z-30 bg-slate-900/40 hidden lg:hidden">
    </div>

    {{-- SIDEBAR --}}
    <aside
        id="panelSidebar"
        class="fixed lg:sticky top-0 left-0 z-40 h-screen w-[240px] shrink-0 overflow-y-auto bg-white border-r border-slate-200/70 flex flex-col justify-between transition-transform duration-200 -translate-x-full lg:translate-x-0">

        <div>
            {{-- Logo --}}
            <div class="px-6 pt-6 pb-5 border-b border-slate-100">
                <a href="{{ Panel::route('dashboard') }}" class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-[#EDF4FC] text-[#0066FF] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                        </svg>
                    </div>
                    <span class="font-heading text-lg font-extrabold text-slate-900 tracking-tight">EduAgenda</span>
                </a>
                <p class="text-[11px] text-slate-400 mt-2.5">Agenda &amp; Presensi Sekolah</p>
            </div>

            {{-- Menu Navigasi --}}
            <div class="px-4 pt-5 pb-4">
                <p class="px-3 text-[10px] font-bold tracking-wider text-slate-400 uppercase">RUANG KERJA</p>
                <p class="px-3 text-xs font-extrabold text-slate-900 mt-0.5 mb-3">{{ $peranPanel }}</p>

                <nav class="space-y-1">
                    @foreach ($menu['utama'] as $m)
                        @php $aktif = $menuAktif($m); @endphp
                        <a href="{{ $m['url'] }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs sm:text-[13px] transition
                           {{ $aktif ? 'bg-[#EDF4FC] text-[#0066FF] font-bold' : 'text-slate-500 font-medium hover:bg-slate-50 hover:text-slate-800' }}">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $ikon[$m['icon']] ?? $ikon['default'] !!}</svg>
                            <span>{{ $m['label'] }}</span>
                        </a>
                    @endforeach

                    @if (! empty($menu['lainnya']))
                        <p class="px-3 pt-5 pb-1 text-[10px] font-bold tracking-wider text-slate-400 uppercase">Lainnya</p>
                        @foreach ($menu['lainnya'] as $m)
                            @php $aktif = $menuAktif($m); @endphp
                            <a href="{{ $m['url'] }}"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs sm:text-[13px] transition
                               {{ $aktif ? 'bg-[#EDF4FC] text-[#0066FF] font-bold' : 'text-slate-500 font-medium hover:bg-slate-50 hover:text-slate-800' }}">
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $ikon[$m['icon']] ?? $ikon['default'] !!}</svg>
                                <span>{{ $m['label'] }}</span>
                            </a>
                        @endforeach
                    @endif
                </nav>
            </div>
        </div>

        {{-- Footer Sidebar --}}
        <div class="p-4 space-y-3">
            {{-- Super Admin tidak perlu kotak bantuan. --}}
            @if ($peranPanel !== 'Super Admin')
                {{-- Admin: bantuan = tiket ke Super Admin (dikirim ke email Super Admin). --}}
                <button type="button" onclick="bukaTiket(event)"
                        class="w-full text-left bg-[#F4F7FB] hover:bg-[#EAF1FB] rounded-2xl p-3.5 flex items-center gap-3 transition cursor-pointer">
                    <div class="w-7 h-7 rounded-full border-2 border-[#0066FF] text-[#0066FF] flex items-center justify-center shrink-0 text-xs font-extrabold">?</div>
                    <div>
                        <p class="text-xs font-bold text-slate-800">Butuh bantuan?</p>
                        <p class="text-[11px] text-slate-400">Hubungi Super Admin</p>
                    </div>
                </button>
            @endif

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-2.5 px-3.5 py-2 text-xs font-medium text-slate-500 hover:text-red-600 transition cursor-pointer">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- AREA KONTEN --}}
    <div class="flex-1 flex flex-col min-w-0 min-h-screen">

        {{-- Topbar --}}
        <header class="bg-white border-b border-slate-200/70 px-4 sm:px-8 py-3.5 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <button type="button" onclick="toggleMobileSidebar()" aria-label="Buka menu" aria-expanded="false" id="sidebarToggle"
                        class="lg:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="3" y1="12" x2="21" y2="12"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>
                </button>

                <div>
                    <p class="text-[10px] font-bold tracking-wider text-slate-400 uppercase">SMK INOVASI MANDIRI</p>
                    <p class="text-xs sm:text-sm font-bold text-slate-900 mt-0.5">
                        @if ($tahunAjaranAktif)
                            Tahun ajaran {{ $tahunAjaranAktif->nama_tahun_ajaran }} &middot; Semester {{ $tahunAjaranAktif->semester }}
                        @else
                            Tahun ajaran belum diatur
                        @endif
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3 sm:gap-5">
                <button type="button" title="Notifikasi" class="relative p-2 rounded-xl text-slate-500 hover:bg-slate-100 transition">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                    <span class="w-1.5 h-1.5 rounded-full bg-red-500 absolute top-2 right-2"></span>
                </button>

                <div class="flex items-center gap-3 pl-2 sm:pl-5 sm:border-l border-slate-200/70" title="{{ $pengguna->nama_lengkap }}">
                    <div class="hidden sm:block">
                        <p class="text-xs font-bold text-slate-900">{{ \Illuminate\Support\Str::limit($pengguna->nama_lengkap, 24) }}</p>
                        <p class="text-[11px] text-slate-400">Profil &amp; keamanan</p>
                    </div>
                    <svg class="w-4 h-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="9 18 15 12 9 6"/>
                    </svg>
                </div>
            </div>
        </header>

        {{-- Konten Halaman --}}
        <main class="flex-1 p-5 sm:p-8 max-w-[1280px] w-full mx-auto">
            @if (session('error'))
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs sm:text-[13px] font-semibold text-red-700">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

@if (session('success'))
    {{-- Modal sukses (seperti desain): tampil setelah simpan/ubah/hapus berhasil --}}
    <div id="modalSukses" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-[2px] p-4" onclick="if (event.target === this) this.remove()">
        <div class="relative w-full max-w-[400px] rounded-3xl bg-white p-7 shadow-2xl">
            <button type="button" onclick="document.getElementById('modalSukses').remove()" aria-label="Tutup" class="absolute right-6 top-6 text-slate-400 hover:text-slate-700 cursor-pointer">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <h2 class="font-heading text-xl font-extrabold text-[#0F2A5C] mt-5">Data berhasil disimpan</h2>
            <p class="text-xs sm:text-[13px] leading-relaxed text-slate-500 mt-4 mb-8">{{ session('success') }}</p>
            <button type="button" onclick="document.getElementById('modalSukses').remove()" class="w-full rounded-xl bg-[#0066FF] hover:bg-[#0052CC] py-3.5 text-xs sm:text-[13px] font-bold text-white transition cursor-pointer">Lihat daftar data</button>
        </div>
    </div>
@endif

<script>
    function toggleMobileSidebar() {
        const sidebar = document.getElementById('panelSidebar');
        const overlay = document.getElementById('mobileSidebarOverlay');
        const toggle = document.getElementById('sidebarToggle');
        if (!sidebar || !overlay) return;

        const isClosed = sidebar.classList.contains('-translate-x-full');
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
        if (toggle) toggle.setAttribute('aria-expanded', String(isClosed));
    }
</script>

    {{-- Pop-up tiket ke Super Admin (di luar sidebar agar tidak terpotong). --}}
    @if ($peranPanel !== 'Super Admin')
        @include('partials.modal-tiket', ['tiketTujuan' => 'Super Admin', 'tiketUser' => $pengguna])
    @endif
</body>
</html>
