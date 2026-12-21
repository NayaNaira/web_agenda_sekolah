<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Guru') - EduAgenda</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .font-heading {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        @keyframes guruFadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes guruPopIn {
            from { opacity: 0; transform: translateY(8px) scale(0.97); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .guru-animate-backdrop {
            animation: guruFadeIn 0.16s ease-out forwards;
        }

        .guru-animate-pop {
            animation: guruPopIn 0.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
<meta name="csrf-token" content="{{ csrf_token() }}">
<script>
async function api(url, method, body) {
    try {
        const r = await fetch(url, { method, headers: { 'Content-Type': 'application/json', 'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }, body: body ? JSON.stringify(body) : undefined });
        const d = await r.json().catch(() => ({}));
        if (r.ok) return { ok: true, data: d };
        const msg = d.errors ? Object.values(d.errors).flat().join(' ') : (d.message || 'Terjadi kesalahan.');
        return { ok: false, msg };
    } catch (e) { return { ok: false, msg: 'Tidak bisa terhubung ke server.' }; }
}
async function apiForm(url, fd) {
    try {
        const r = await fetch(url, { method: 'POST', body: fd, headers: { 'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content } });
        if (r.ok) return { ok: true };
        const d = await r.json().catch(() => ({}));
        return { ok: false, msg: d.errors ? Object.values(d.errors).flat().join(' ') : (d.message || 'Upload gagal.') };
    } catch (e) { return { ok: false, msg: 'Tidak bisa terhubung ke server.' }; }
}
const AGENDA_URL = "{{ url('/guru/agenda') }}";
</script>
</head>

@php
    $guruUser = auth()->user();
    $guruAttrs = ($guruUser && method_exists($guruUser, 'getAttributes'))
        ? $guruUser->getAttributes()
        : (is_object($guruUser) ? get_object_vars($guruUser) : (is_array($guruUser) ? $guruUser : []));

    $guruId = $guruAttrs['id'] ?? 'guest';
    $guruNama = trim((string) ($guruAttrs['name'] ?? '')) ?: 'Akun sekolah';
    $guruEmail = trim((string) ($guruAttrs['email'] ?? '')) ?: 'guru@smkinovasimandiri.sch.id';
    $guruNip = trim((string) ($guruAttrs['nip'] ?? ''));
    $guruPhone = trim((string) ($guruAttrs['phone'] ?? ($guruAttrs['no_hp'] ?? '')));
    $guruMapel = trim((string) ($guruAttrs['mapel'] ?? ($guruAttrs['mata_pelajaran'] ?? '')));
    $guruBio = trim((string) ($guruAttrs['bio'] ?? ''));

    $rawGuruPhoto = trim((string) ($guruAttrs['foto'] ?? ($guruAttrs['photo_url'] ?? ($guruAttrs['avatar'] ?? ''))));
    $guruPhotoSafe = (str_starts_with($rawGuruPhoto, 'http://')
        || str_starts_with($rawGuruPhoto, 'https://')
        || str_starts_with($rawGuruPhoto, 'data:image/')
        || str_starts_with($rawGuruPhoto, '/')) ? $rawGuruPhoto : '';

    $guruSafeRoute = function (array $names, string $fallback = '#') {
        foreach ($names as $name) {
            if (\Illuminate\Support\Facades\Route::has($name)) {
                return route($name);
            }
        }
        return $fallback;
    };

    $hasLogoutRoute = \Illuminate\Support\Facades\Route::has('logout');
    $logoutAction = $hasLogoutRoute ? route('logout') : $guruSafeRoute(['login'], '#');
@endphp

<body class="bg-[#F6F8FC] text-slate-800 antialiased">

<div class="min-h-screen flex items-start">

    {{-- Overlay Mobile --}}
    <div
        id="mobileSidebarOverlay"
        onclick="toggleMobileSidebar()"
        class="fixed inset-0 z-30 bg-slate-900/40 hidden lg:hidden">
    </div>

    {{-- SIDEBAR --}}
    <aside
        id="guruSidebar"
        class="fixed lg:sticky top-0 left-0 z-40 h-screen w-[240px] shrink-0 overflow-y-auto bg-white border-r border-slate-200/70 flex flex-col justify-between transition-transform duration-200 -translate-x-full lg:translate-x-0">

        <div>

            {{-- Logo Aplikasi --}}
            <div class="px-6 pt-6 pb-5 border-b border-slate-100">
                <a href="{{ $guruSafeRoute(['guru_pengajar.index', 'guru_pengajar.dashboard', 'guru.dashboard'], '#') }}" class="flex items-center gap-3">

                    <div class="w-9 h-9 rounded-xl bg-[#EDF4FC] text-[#0066FF] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                        </svg>
                    </div>

                    <span class="font-heading text-lg font-extrabold text-slate-900 tracking-tight">
                        EduAgenda
                    </span>
                </a>

                <p class="text-[11px] text-slate-400 mt-2.5">
                    Agenda &amp; Presensi Sekolah
                </p>
            </div>

            {{-- Kartu Foto Profil Identitas Guru --}}
            <div class="px-4 pt-4">
                <button
                    type="button"
                    onclick="openGuruProfileModal('profile', false)"
                    title="Lihat atau edit profil guru"
                    class="w-full flex items-center gap-3 p-3 rounded-2xl bg-[#F4F7FB] hover:bg-[#EDF4FC] border border-slate-200/60 transition text-left cursor-pointer group">

                    <div class="relative shrink-0">
                        <div class="w-11 h-11 rounded-full bg-white text-[#0066FF] flex items-center justify-center ring-2 ring-blue-100 overflow-hidden">
                            <img
                                id="guruSidebarAvatarImg"
                                src="{{ $guruPhotoSafe }}"
                                alt="Foto profil guru"
                                class="w-full h-full object-cover {{ $guruPhotoSafe ? '' : 'hidden' }}">
                            <svg
                                id="guruSidebarAvatarPlaceholder"
                                class="w-8 h-8 text-[#0066FF]/75 translate-y-1 {{ $guruPhotoSafe ? 'hidden' : '' }}"
                                viewBox="0 0 24 24"
                                fill="currentColor"
                                aria-hidden="true">
                                <circle cx="12" cy="8.5" r="4"/>
                                <path d="M4 22a8 8 0 0 1 16 0Z"/>
                            </svg>
                        </div>

                        {{-- Badge Kamera --}}
                        <span class="absolute -bottom-0.5 -right-0.5 w-4 h-4 rounded-full bg-[#0066FF] text-white flex items-center justify-center ring-2 ring-[#F4F7FB]">
                            <svg class="w-2.5 h-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                                <circle cx="12" cy="13" r="4"/>
                            </svg>
                        </span>
                    </div>

                    <div class="min-w-0 flex-1">
                        <p id="guruSidebarName" class="text-xs font-extrabold text-slate-900 truncate">{{ $guruNama }}</p>
                        <p id="guruSidebarMapel" class="text-[11px] text-slate-500 truncate">{{ $guruMapel ?: 'Guru Pengajar' }}</p>
                        <p class="text-[10px] font-semibold text-[#0066FF] mt-0.5 group-hover:underline">Lihat / edit profil</p>
                    </div>
                </button>
            </div>

            {{-- Menu Navigasi --}}
            <div class="px-4 pt-5">

                <p class="px-3 text-[10px] font-bold tracking-wider text-slate-400 uppercase">
                    RUANG KERJA
                </p>

                <p class="px-3 text-xs font-extrabold text-slate-900 mt-0.5 mb-3">
                    Guru Pengajar
                </p>

                @php
                    $navItems = [
                        [
                            'label' => 'Dashboard',
                            'url' => $guruSafeRoute(['guru_pengajar.index', 'guru_pengajar.dashboard', 'guru.dashboard'], '#'),
                            'active' => request()->routeIs('guru_pengajar.index', 'guru_pengajar.dashboard', 'guru.dashboard'),
                            'icon' => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/>',
                        ],
                        [
                            'label' => 'Jadwal hari ini',
                            'url' => $guruSafeRoute(['guru_pengajar.jadwal', 'guru.jadwal'], '#'),
                            'active' => request()->routeIs('guru_pengajar.jadwal', 'guru.jadwal'),
                            'icon' => '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
                        ],
                        [
                            'label' => 'Agenda mengajar',
                            'url' => $guruSafeRoute(['guru_pengajar.agenda', 'guru.agenda.index'], '#'),
                            'active' => request()->routeIs('guru_pengajar.agenda', 'guru.agenda.*'),
                            'icon' => '<path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>',
                        ],
                        [
                            'label' => 'Presensi siswa',
                            'url' => $guruSafeRoute(['guru_pengajar.presensi', 'guru.presensi'], '#'),
                            'active' => request()->routeIs('guru_pengajar.presensi', 'guru.presensi'),
                            'icon' => '<polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>',
                        ],
                        [
                            'label' => 'Riwayat agenda',
                            'url' => $guruSafeRoute(['guru_pengajar.riwayat', 'guru.riwayat'], '#'),
                            'active' => request()->routeIs('guru_pengajar.riwayat', 'guru.riwayat'),
                            'icon' => '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/><path d="M12 14v3l2 1"/>',
                        ],
                    ];
                @endphp

                <nav class="space-y-1">

                    @foreach ($navItems as $item)

                        <a
                            href="{{ $item['url'] }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs sm:text-[13px] transition
                            {{ $item['active']
                                ? 'bg-[#EDF4FC] text-[#0066FF] font-bold'
                                : 'text-slate-500 font-medium hover:bg-slate-50 hover:text-slate-800' }}">

                            <svg
                                class="w-4 h-4 shrink-0"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round">

                                {!! $item['icon'] !!}

                            </svg>

                            <span>{{ $item['label'] }}</span>

                        </a>

                    @endforeach

                </nav>

            </div>
        </div>

        {{-- Footer Sidebar --}}
        <div class="p-4 space-y-3">

            <button type="button" onclick="bukaTiket(event)" class="w-full text-left bg-[#F4F7FB] hover:bg-[#EAF1FB] rounded-2xl p-3.5 flex items-center gap-3 transition cursor-pointer">

                <div class="w-7 h-7 rounded-full border-2 border-[#0066FF] text-[#0066FF] flex items-center justify-center shrink-0 text-xs font-extrabold">
                    ?
                </div>

                <div>
                    <p class="text-xs font-bold text-slate-800">
                        Butuh bantuan?
                    </p>

                    <p class="text-[11px] text-slate-400">
                        Hubungi admin sekolah
                    </p>
                </div>

            </button>

            {{-- Logout (otomatis POST jika route logout ada, fallback aman ke halaman login) --}}
            <form id="guruLogoutForm" action="{{ $logoutAction }}" method="{{ $hasLogoutRoute ? 'POST' : 'GET' }}">
                @if ($hasLogoutRoute)
                    @csrf
                @endif

                <button
                    type="submit"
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

                {{-- Tombol Sidebar Mobile --}}
                <button
                    type="button"
                    onclick="toggleMobileSidebar()"
                    aria-label="Buka menu"
                    aria-expanded="false"
                    id="sidebarToggle"
                    class="lg:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100 cursor-pointer">

                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="3" y1="12" x2="21" y2="12"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>

                </button>

                <div>
                    <p class="text-[10px] font-bold tracking-wider text-slate-400 uppercase">
                        SMK INOVASI MANDIRI
                    </p>

                    <p class="text-xs sm:text-sm font-bold text-slate-900 mt-0.5">
                        Tahun ajaran 2026/2027 &middot; Semester Ganjil
                    </p>
                </div>

            </div>

            <div class="flex items-center gap-3 sm:gap-5">

                {{-- Notifikasi --}}
                <button
                    type="button"
                    title="Notifikasi"
                    class="relative p-2 rounded-xl text-slate-500 hover:bg-slate-100 transition cursor-pointer">

                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>

                    <span class="w-1.5 h-1.5 rounded-full bg-red-500 absolute top-2 right-2"></span>

                </button>

                {{-- Profil Akun + Dropdown --}}
                <div class="relative" id="guruProfileMenuWrapper">
                    <button
                        type="button"
                        id="guruProfileMenuBtn"
                        onclick="toggleGuruProfileMenu()"
                        aria-expanded="false"
                        aria-haspopup="menu"
                        class="flex items-center gap-2.5 pl-1.5 pr-2 py-1.5 rounded-xl hover:bg-slate-100/80 transition cursor-pointer">

                        <div class="relative w-9 h-9 rounded-full bg-[#EDF4FC] text-[#0066FF] flex items-center justify-center ring-1 ring-blue-100 overflow-hidden shrink-0">
                            <img
                                id="guruTopbarAvatarImg"
                                src="{{ $guruPhotoSafe }}"
                                alt="Foto profil"
                                class="w-full h-full object-cover {{ $guruPhotoSafe ? '' : 'hidden' }}">
                            <svg
                                id="guruTopbarAvatarPlaceholder"
                                class="w-6 h-6 text-[#0066FF]/75 translate-y-1 {{ $guruPhotoSafe ? 'hidden' : '' }}"
                                viewBox="0 0 24 24"
                                fill="currentColor"
                                aria-hidden="true">
                                <circle cx="12" cy="8.5" r="4"/>
                                <path d="M4 22a8 8 0 0 1 16 0Z"/>
                            </svg>
                        </div>

                        <div class="hidden sm:block text-left leading-tight">
                            <p id="guruTopbarName" class="text-xs font-bold text-slate-900 max-w-[140px] truncate">
                                {{ $guruNama }}
                            </p>

                            <p class="text-[11px] text-slate-400">
                                Profil &amp; keamanan
                            </p>
                        </div>

                        <svg
                            id="guruProfileChevron"
                            class="w-4 h-4 text-slate-400 transition-transform duration-150 hidden sm:block"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>

                    {{-- Menu Dropdown --}}
                    <div
                        id="guruProfileDropdown"
                        role="menu"
                        class="guru-animate-pop hidden absolute right-0 mt-2 w-64 rounded-2xl bg-white border border-slate-200/80 shadow-xl p-2 z-50">

                        <div class="flex items-center gap-3 px-3 py-2.5 border-b border-slate-100 mb-1.5">
                            <div class="w-10 h-10 rounded-full bg-[#EDF4FC] text-[#0066FF] flex items-center justify-center overflow-hidden shrink-0 ring-1 ring-blue-100">
                                <img
                                    id="guruDropdownAvatarImg"
                                    src="{{ $guruPhotoSafe }}"
                                    alt="Foto profil"
                                    class="w-full h-full object-cover {{ $guruPhotoSafe ? '' : 'hidden' }}">
                                <svg
                                    id="guruDropdownAvatarPlaceholder"
                                    class="w-7 h-7 text-[#0066FF]/75 translate-y-1 {{ $guruPhotoSafe ? 'hidden' : '' }}"
                                    viewBox="0 0 24 24"
                                    fill="currentColor"
                                    aria-hidden="true">
                                    <circle cx="12" cy="8.5" r="4"/>
                                    <path d="M4 22a8 8 0 0 1 16 0Z"/>
                                </svg>
                            </div>

                            <div class="min-w-0">
                                <p id="guruDropdownName" class="text-xs font-bold text-slate-900 truncate">{{ $guruNama }}</p>
                                <p id="guruDropdownEmail" class="text-[11px] text-slate-400 truncate">{{ $guruEmail }}</p>
                            </div>
                        </div>

                        <button
                            type="button"
                            role="menuitem"
                            onclick="openGuruProfileModal('profile', false)"
                            class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-[#EDF4FC] hover:text-[#0066FF] transition cursor-pointer">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M20 21a8 8 0 1 0-16 0"/>
                            </svg>
                            <span>Profil saya</span>
                        </button>

                        <button
                            type="button"
                            role="menuitem"
                            onclick="openGuruProfileModal('profile', true)"
                            class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-[#EDF4FC] hover:text-[#0066FF] transition cursor-pointer">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 20h9"/>
                                <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                            </svg>
                            <span>Edit profil &amp; foto</span>
                        </button>

                        <button
                            type="button"
                            role="menuitem"
                            onclick="openGuruProfileModal('security', false)"
                            class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-[#EDF4FC] hover:text-[#0066FF] transition cursor-pointer">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                            <span>Ubah password</span>
                        </button>

                        <div class="my-1.5 border-t border-slate-100"></div>

                        <button
                            type="button"
                            role="menuitem"
                            onclick="document.getElementById('guruLogoutForm').submit()"
                            class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-red-600 hover:bg-red-50 transition cursor-pointer">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                <polyline points="16 17 21 12 16 7"/>
                                <line x1="21" y1="12" x2="9" y2="12"/>
                            </svg>
                            <span>Keluar</span>
                        </button>
                    </div>
                </div>

            </div>

        </header>

        {{-- Konten Halaman --}}
        <main class="flex-1 p-5 sm:p-8 max-w-[1280px] w-full mx-auto">
            @yield('content')
        </main>

    </div>

</div>

{{-- ==================== MODAL PROFIL & KEAMANAN GURU ==================== --}}
<div
    id="guruProfileModal"
    onclick="handleGuruProfileBackdrop(event)"
    role="dialog"
    aria-modal="true"
    aria-labelledby="guruProfileModalTitle"
    class="guru-animate-backdrop fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/55 backdrop-blur-[2px] p-4 overflow-y-auto">

    <div class="guru-animate-pop bg-white rounded-3xl max-w-[600px] w-full shadow-2xl border border-slate-100 my-auto overflow-hidden">

        {{-- Header Modal --}}
        <div class="px-6 sm:px-8 pt-6 pb-5 border-b border-slate-100 flex items-start justify-between gap-4">
            <div>
                <h2 id="guruProfileModalTitle" class="font-heading text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">
                    Profil Guru
                </h2>
                <p class="text-xs text-slate-500 mt-1">
                    Lihat dan perbarui foto profil, informasi akun, serta keamanan login Anda.
                </p>
            </div>

            <button
                type="button"
                onclick="closeGuruProfileModal()"
                aria-label="Tutup profil"
                class="p-1.5 -mr-1.5 -mt-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Tab Navigasi Modal --}}
        <div class="px-6 sm:px-8 pt-4 flex items-center gap-2 border-b border-slate-100">
            <button
                type="button"
                id="guruTabProfileBtn"
                onclick="switchGuruProfileTab('profile')"
                class="px-4 py-2.5 text-xs sm:text-[13px] font-bold border-b-2 border-[#0066FF] text-[#0066FF] transition cursor-pointer">
                Data profil
            </button>

            <button
                type="button"
                id="guruTabSecurityBtn"
                onclick="switchGuruProfileTab('security')"
                class="px-4 py-2.5 text-xs sm:text-[13px] font-semibold border-b-2 border-transparent text-slate-500 hover:text-slate-800 transition cursor-pointer">
                Keamanan &amp; password
            </button>
        </div>

        {{-- Isi Modal --}}
        <div class="p-6 sm:p-8 max-h-[75vh] overflow-y-auto">

            {{-- TAB 1: DATA PROFIL --}}
            <div id="guruProfileTabPanel">

                {{-- Ringkasan Foto Profil & Peran --}}
                <div class="flex flex-col sm:flex-row sm:items-center gap-4 pb-5 mb-5 border-b border-slate-100">
                    <div class="relative w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-[#EDF4FC] text-[#0066FF] flex items-center justify-center overflow-hidden shrink-0 ring-1 ring-blue-100">
                        <img
                            id="guruModalAvatarImg"
                            src="{{ $guruPhotoSafe }}"
                            alt="Foto profil guru"
                            class="w-full h-full object-cover {{ $guruPhotoSafe ? '' : 'hidden' }}">
                        <svg
                            id="guruModalAvatarPlaceholder"
                            class="w-12 h-12 sm:w-14 sm:h-14 text-[#0066FF]/75 translate-y-1.5 {{ $guruPhotoSafe ? 'hidden' : '' }}"
                            viewBox="0 0 24 24"
                            fill="currentColor"
                            aria-hidden="true">
                            <circle cx="12" cy="8.5" r="4"/>
                            <path d="M4 22a8 8 0 0 1 16 0Z"/>
                        </svg>
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <p id="guruModalHeaderName" class="font-heading text-base sm:text-lg font-extrabold text-slate-900 truncate">
                                {{ $guruNama }}
                            </p>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#EDF4FC] text-[#0066FF] uppercase tracking-wider">
                                Guru Pengajar
                            </span>
                        </div>

                        <p id="guruModalHeaderEmail" class="text-xs text-slate-500 mt-0.5 truncate">
                            {{ $guruEmail }}
                        </p>

                        {{-- Kontrol Foto (muncul saat mode edit) --}}
                        <div id="guruPhotoEditControls" class="hidden flex-wrap items-center gap-2 mt-3">
                            <label
                                for="guruPhotoFileInput"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] text-[11px] font-bold transition cursor-pointer">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="17 8 12 3 7 8"/>
                                    <line x1="12" y1="3" x2="12" y2="15"/>
                                </svg>
                                <span>Pilih foto profil</span>
                            </label>

                            <input
                                id="guruPhotoFileInput"
                                name="photo"
                                form="guruProfileEditForm"
                                type="file"
                                accept="image/png,image/jpeg,image/webp"
                                onchange="handleGuruPhotoChange(event)"
                                class="hidden">

                            <button
                                type="button"
                                id="guruRemovePhotoBtn"
                                onclick="removeGuruPhoto()"
                                class="hidden px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-red-50 hover:text-red-600 text-slate-600 text-[11px] font-semibold transition cursor-pointer">
                                Hapus foto
                            </button>

                            <span class="text-[10px] text-slate-400">JPG, PNG, WebP (maks. 2 MB)</span>
                        </div>
                    </div>
                </div>

                {{-- Pesan Error Foto --}}
                <p id="guruPhotoError" class="hidden -mt-2 mb-4 text-xs font-medium text-red-600"></p>

                {{-- MODE LIHAT PROFIL --}}
                <div id="guruProfileViewMode" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div class="rounded-xl bg-[#F8FAFC] border border-slate-100 px-4 py-3">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Nama lengkap</p>
                            <p id="guruViewName" class="text-xs sm:text-sm font-semibold text-slate-800 mt-1">-</p>
                        </div>

                        <div class="rounded-xl bg-[#F8FAFC] border border-slate-100 px-4 py-3">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">NIP / NUPTK</p>
                            <p id="guruViewNip" class="text-xs sm:text-sm font-semibold text-slate-800 mt-1">-</p>
                        </div>

                        <div class="rounded-xl bg-[#F8FAFC] border border-slate-100 px-4 py-3">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Email</p>
                            <p id="guruViewEmail" class="text-xs sm:text-sm font-semibold text-slate-800 mt-1 break-all">-</p>
                        </div>

                        <div class="rounded-xl bg-[#F8FAFC] border border-slate-100 px-4 py-3">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">No. WhatsApp / Telepon</p>
                            <p id="guruViewPhone" class="text-xs sm:text-sm font-semibold text-slate-800 mt-1">-</p>
                        </div>

                        <div class="rounded-xl bg-[#F8FAFC] border border-slate-100 px-4 py-3 sm:col-span-2">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Mata pelajaran utama</p>
                            <p id="guruViewMapel" class="text-xs sm:text-sm font-semibold text-slate-800 mt-1">-</p>
                        </div>

                        <div class="rounded-xl bg-[#F8FAFC] border border-slate-100 px-4 py-3 sm:col-span-2">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Bio / catatan singkat</p>
                            <p id="guruViewBio" class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">-</p>
                        </div>
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-2.5 pt-2">
                        <button
                            type="button"
                            onclick="closeGuruProfileModal()"
                            class="sm:w-36 py-2.5 px-5 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs sm:text-sm transition cursor-pointer">
                            Tutup
                        </button>

                        <button
                            type="button"
                            onclick="setGuruProfileEditMode(true)"
                            class="sm:w-52 py-2.5 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.98] text-white font-semibold text-xs sm:text-sm shadow-sm inline-flex items-center justify-center gap-2 transition cursor-pointer">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 20h9"/>
                                <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                            </svg>
                            <span>Edit profil &amp; foto</span>
                        </button>
                    </div>
                </div>

                {{-- MODE EDIT PROFIL --}}
                <form
                    id="guruProfileEditForm"
                    method="POST"
                    action="#"
                    data-demo="1"
                    enctype="multipart/form-data"
                    onsubmit="handleGuruProfileSave(event)"
                    class="hidden space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="guruEditName" class="block text-xs font-bold text-slate-800 mb-1.5">
                                Nama lengkap <span class="text-red-500">*</span>
                            </label>
                            <input
                                id="guruEditName"
                                name="name"
                                type="text"
                                required
                                placeholder="Nama lengkap guru"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-[#0066FF] focus:ring-2 focus:ring-[#0066FF]/20 text-xs sm:text-sm text-slate-800 focus:outline-none transition">
                        </div>

                        <div>
                            <label for="guruEditNip" class="block text-xs font-bold text-slate-800 mb-1.5">
                                NIP / NUPTK
                            </label>
                            <input
                                id="guruEditNip"
                                name="nip"
                                type="text"
                                placeholder="Contoh: 19850101 201001 2 001"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-[#0066FF] focus:ring-2 focus:ring-[#0066FF]/20 text-xs sm:text-sm text-slate-800 focus:outline-none transition">
                        </div>

                        <div>
                            <label for="guruEditEmail" class="block text-xs font-bold text-slate-800 mb-1.5">
                                Email <span class="text-red-500">*</span>
                            </label>
                            <input
                                id="guruEditEmail"
                                name="email"
                                type="email"
                                required
                                placeholder="nama@sekolah.sch.id"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-[#0066FF] focus:ring-2 focus:ring-[#0066FF]/20 text-xs sm:text-sm text-slate-800 focus:outline-none transition">
                        </div>

                        <div>
                            <label for="guruEditPhone" class="block text-xs font-bold text-slate-800 mb-1.5">
                                No. WhatsApp / Telepon
                            </label>
                            <input
                                id="guruEditPhone"
                                name="phone"
                                type="tel"
                                placeholder="08xxxxxxxxxx"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-[#0066FF] focus:ring-2 focus:ring-[#0066FF]/20 text-xs sm:text-sm text-slate-800 focus:outline-none transition">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="guruEditMapel" class="block text-xs font-bold text-slate-800 mb-1.5">
                                Mata pelajaran utama
                            </label>
                            <input
                                id="guruEditMapel"
                                name="mapel"
                                type="text"
                                placeholder="Contoh: Matematika, Bahasa Indonesia"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-[#0066FF] focus:ring-2 focus:ring-[#0066FF]/20 text-xs sm:text-sm text-slate-800 focus:outline-none transition">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="guruEditBio" class="block text-xs font-bold text-slate-800 mb-1.5">
                                Bio / catatan singkat
                            </label>
                            <textarea
                                id="guruEditBio"
                                name="bio"
                                rows="2"
                                placeholder="Contoh: Wali kelas XI IPA 1 • Pengajar Matematika Peminatan"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-[#0066FF] focus:ring-2 focus:ring-[#0066FF]/20 text-xs sm:text-sm text-slate-800 focus:outline-none resize-none transition"></textarea>
                        </div>
                    </div>

                    <div class="rounded-xl bg-[#EDF4FC]/80 px-3.5 py-2.5 flex items-start gap-2 text-[#0052CC]">
                        <svg class="w-4 h-4 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="16" x2="12" y2="12"/>
                            <line x1="12" y1="8" x2="12.01" y2="8"/>
                        </svg>
                        <p class="text-[11px] leading-relaxed">
                            Perubahan disimpan sementara di browser ini agar tampilan langsung ter-update sampai route backend profil disambungkan.
                        </p>
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-2.5 pt-1">
                        <button
                            type="button"
                            onclick="setGuruProfileEditMode(false)"
                            class="sm:w-36 py-2.5 px-5 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs sm:text-sm transition cursor-pointer">
                            Batal
                        </button>

                        <button
                            type="submit"
                            class="sm:w-52 py-2.5 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.98] text-white font-semibold text-xs sm:text-sm shadow-sm transition cursor-pointer">
                            Simpan perubahan
                        </button>
                    </div>
                </form>

            </div>

            {{-- TAB 2: KEAMANAN & PASSWORD --}}
            <div id="guruSecurityTabPanel" class="hidden">
                <form
                    id="guruPasswordForm"
                    method="POST"
                    action="#"
                    data-demo="1"
                    onsubmit="handleGuruPasswordSave(event)"
                    class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="guruCurrentPassword" class="block text-xs font-bold text-slate-800 mb-1.5">
                            Password saat ini <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input
                                id="guruCurrentPassword"
                                name="current_password"
                                type="password"
                                required
                                placeholder="Masukkan password saat ini"
                                class="w-full px-3.5 py-2.5 pr-11 rounded-xl border border-slate-200 focus:border-[#0066FF] focus:ring-2 focus:ring-[#0066FF]/20 text-xs sm:text-sm text-slate-800 focus:outline-none transition">
                            <button
                                type="button"
                                onclick="toggleGuruPwVisibility('guruCurrentPassword', this)"
                                aria-label="Tampilkan password"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 cursor-pointer">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="guruNewPassword" class="block text-xs font-bold text-slate-800 mb-1.5">
                            Password baru <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input
                                id="guruNewPassword"
                                name="password"
                                type="password"
                                required
                                minlength="8"
                                placeholder="Minimal 8 karakter"
                                class="w-full px-3.5 py-2.5 pr-11 rounded-xl border border-slate-200 focus:border-[#0066FF] focus:ring-2 focus:ring-[#0066FF]/20 text-xs sm:text-sm text-slate-800 focus:outline-none transition">
                            <button
                                type="button"
                                onclick="toggleGuruPwVisibility('guruNewPassword', this)"
                                aria-label="Tampilkan password"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 cursor-pointer">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="guruConfirmPassword" class="block text-xs font-bold text-slate-800 mb-1.5">
                            Konfirmasi password baru <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input
                                id="guruConfirmPassword"
                                name="password_confirmation"
                                type="password"
                                required
                                minlength="8"
                                placeholder="Ulangi password baru"
                                class="w-full px-3.5 py-2.5 pr-11 rounded-xl border border-slate-200 focus:border-[#0066FF] focus:ring-2 focus:ring-[#0066FF]/20 text-xs sm:text-sm text-slate-800 focus:outline-none transition">
                            <button
                                type="button"
                                onclick="toggleGuruPwVisibility('guruConfirmPassword', this)"
                                aria-label="Tampilkan password"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 cursor-pointer">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </div>

                    <p id="guruPasswordError" class="hidden text-xs font-medium text-red-600"></p>

                    <div class="rounded-xl bg-[#EDF4FC]/80 px-3.5 py-2.5 flex items-start gap-2 text-[#0052CC]">
                        <svg class="w-4 h-4 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="16" x2="12" y2="12"/>
                            <line x1="12" y1="8" x2="12.01" y2="8"/>
                        </svg>
                        <p class="text-[11px] leading-relaxed">
                            Form ini hanya melakukan validasi tampilan sampai route ubah password backend dihubungkan.
                        </p>
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-2.5 pt-1">
                        <button
                            type="button"
                            onclick="closeGuruProfileModal()"
                            class="sm:w-36 py-2.5 px-5 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs sm:text-sm transition cursor-pointer">
                            Tutup
                        </button>

                        <button
                            type="submit"
                            class="sm:w-52 py-2.5 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.98] text-white font-semibold text-xs sm:text-sm shadow-sm transition cursor-pointer">
                            Perbarui password
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

{{-- Toast Notifikasi --}}
<div
    id="guruProfileToast"
    class="guru-animate-pop fixed bottom-5 right-5 z-[60] hidden items-center gap-2.5 rounded-xl bg-slate-900 text-white px-4 py-3 shadow-xl text-xs font-semibold max-w-xs">
    <span class="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0">
        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12"/>
        </svg>
    </span>
    <span id="guruProfileToastText">Profil berhasil diperbarui.</span>
</div>

{{-- JavaScript Sidebar & Profil --}}
<script>
    function toggleMobileSidebar() {
        const sidebar = document.getElementById('guruSidebar');
        const overlay = document.getElementById('mobileSidebarOverlay');
        const toggle = document.getElementById('sidebarToggle');

        if (!sidebar || !overlay) {
            return;
        }

        const isClosed = sidebar.classList.contains('-translate-x-full');

        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');

        if (toggle) {
            toggle.setAttribute('aria-expanded', String(isClosed));
        }
    }

    const GURU_PROFILE_DEFAULTS = {
        id: @json((string) $guruId),
        name: @json($guruNama),
        email: @json($guruEmail),
        nip: @json($guruNip),
        phone: @json($guruPhone),
        mapel: @json($guruMapel),
        bio: @json($guruBio),
        photo: @json($guruPhotoSafe),
    };

    const GURU_PROFILE_STORAGE_KEY = 'eduagenda_guru_profile_' + GURU_PROFILE_DEFAULTS.id;
    let guruProfileState = { ...GURU_PROFILE_DEFAULTS };
    let guruPendingPhotoData = null;
    let guruToastTimer = null;

    function isSafeImageSrc(src) {
        return typeof src === 'string' && (
            src.startsWith('data:image/') ||
            src.startsWith('http://') ||
            src.startsWith('https://') ||
            src.startsWith('/')
        );
    }

    function loadGuruProfileState() {
        const editForm = document.getElementById('guruProfileEditForm');
        if (!editForm || editForm.dataset.demo !== '1') {
            guruProfileState = { ...GURU_PROFILE_DEFAULTS };
            return;
        }

        try {
            const saved = localStorage.getItem(GURU_PROFILE_STORAGE_KEY);
            if (saved) {
                const parsed = JSON.parse(saved);
                if (parsed && typeof parsed === 'object') {
                    guruProfileState = {
                        ...GURU_PROFILE_DEFAULTS,
                        name: typeof parsed.name === 'string' && parsed.name.trim() ? parsed.name.trim() : GURU_PROFILE_DEFAULTS.name,
                        email: typeof parsed.email === 'string' && parsed.email.trim() ? parsed.email.trim() : GURU_PROFILE_DEFAULTS.email,
                        nip: typeof parsed.nip === 'string' ? parsed.nip : GURU_PROFILE_DEFAULTS.nip,
                        phone: typeof parsed.phone === 'string' ? parsed.phone : GURU_PROFILE_DEFAULTS.phone,
                        mapel: typeof parsed.mapel === 'string' ? parsed.mapel : GURU_PROFILE_DEFAULTS.mapel,
                        bio: typeof parsed.bio === 'string' ? parsed.bio : GURU_PROFILE_DEFAULTS.bio,
                        photo: isSafeImageSrc(parsed.photo) ? parsed.photo : (parsed.photo === '' ? '' : GURU_PROFILE_DEFAULTS.photo),
                    };
                }
            }
        } catch (e) {
            guruProfileState = { ...GURU_PROFILE_DEFAULTS };
        }
    }

    function renderGuruAvatar(imgId, placeholderId, photo) {
        const img = document.getElementById(imgId);
        const placeholder = document.getElementById(placeholderId);
        if (!img || !placeholder) return;

        if (isSafeImageSrc(photo)) {
            img.src = photo;
            img.classList.remove('hidden');
            placeholder.classList.add('hidden');
        } else {
            img.removeAttribute('src');
            img.classList.add('hidden');
            placeholder.classList.remove('hidden');
        }
    }

    function syncGuruProfileUI() {
        const p = guruProfileState;
        const setText = (id, val) => {
            const el = document.getElementById(id);
            if (el) el.textContent = val;
        };

        setText('guruTopbarName', p.name);
        setText('guruDropdownName', p.name);
        setText('guruDropdownEmail', p.email);
        setText('guruSidebarName', p.name);
        setText('guruSidebarMapel', p.mapel || 'Guru Pengajar');
        setText('guruModalHeaderName', p.name);
        setText('guruModalHeaderEmail', p.email);

        setText('guruViewName', p.name || '-');
        setText('guruViewNip', p.nip || 'Belum diisi');
        setText('guruViewEmail', p.email || '-');
        setText('guruViewPhone', p.phone || 'Belum diisi');
        setText('guruViewMapel', p.mapel || 'Belum diisi');
        setText('guruViewBio', p.bio || 'Belum ada bio singkat.');

        renderGuruAvatar('guruTopbarAvatarImg', 'guruTopbarAvatarPlaceholder', p.photo);
        renderGuruAvatar('guruDropdownAvatarImg', 'guruDropdownAvatarPlaceholder', p.photo);
        renderGuruAvatar('guruSidebarAvatarImg', 'guruSidebarAvatarPlaceholder', p.photo);
        renderGuruAvatar('guruModalAvatarImg', 'guruModalAvatarPlaceholder', p.photo);

        const removeBtn = document.getElementById('guruRemovePhotoBtn');
        if (removeBtn) {
            removeBtn.classList.toggle('hidden', !isSafeImageSrc(p.photo));
        }
    }

    function closeGuruProfileMenu() {
        const dropdown = document.getElementById('guruProfileDropdown');
        const btn = document.getElementById('guruProfileMenuBtn');
        const chevron = document.getElementById('guruProfileChevron');

        if (dropdown) dropdown.classList.add('hidden');
        if (btn) btn.setAttribute('aria-expanded', 'false');
        if (chevron) chevron.classList.remove('rotate-180');
    }

    function toggleGuruProfileMenu() {
        const dropdown = document.getElementById('guruProfileDropdown');
        const btn = document.getElementById('guruProfileMenuBtn');
        const chevron = document.getElementById('guruProfileChevron');
        if (!dropdown) return;

        const willOpen = dropdown.classList.contains('hidden');
        dropdown.classList.toggle('hidden', !willOpen);
        if (btn) btn.setAttribute('aria-expanded', String(willOpen));
        if (chevron) chevron.classList.toggle('rotate-180', willOpen);
    }

    function switchGuruProfileTab(tab) {
        const profilePanel = document.getElementById('guruProfileTabPanel');
        const securityPanel = document.getElementById('guruSecurityTabPanel');
        const profileBtn = document.getElementById('guruTabProfileBtn');
        const securityBtn = document.getElementById('guruTabSecurityBtn');
        const title = document.getElementById('guruProfileModalTitle');

        const isSecurity = tab === 'security';
        profilePanel.classList.toggle('hidden', isSecurity);
        securityPanel.classList.toggle('hidden', !isSecurity);

        profileBtn.classList.toggle('border-[#0066FF]', !isSecurity);
        profileBtn.classList.toggle('text-[#0066FF]', !isSecurity);
        profileBtn.classList.toggle('font-bold', !isSecurity);
        profileBtn.classList.toggle('border-transparent', isSecurity);
        profileBtn.classList.toggle('text-slate-500', isSecurity);
        profileBtn.classList.toggle('font-semibold', isSecurity);

        securityBtn.classList.toggle('border-[#0066FF]', isSecurity);
        securityBtn.classList.toggle('text-[#0066FF]', isSecurity);
        securityBtn.classList.toggle('font-bold', isSecurity);
        securityBtn.classList.toggle('border-transparent', !isSecurity);
        securityBtn.classList.toggle('text-slate-500', !isSecurity);
        securityBtn.classList.toggle('font-semibold', !isSecurity);

        if (title) {
            title.textContent = isSecurity ? 'Keamanan Akun' : 'Profil Guru';
        }
    }

    function setGuruProfileEditMode(isEdit) {
        const viewMode = document.getElementById('guruProfileViewMode');
        const editForm = document.getElementById('guruProfileEditForm');
        const photoControls = document.getElementById('guruPhotoEditControls');
        const photoErr = document.getElementById('guruPhotoError');

        if (photoErr) photoErr.classList.add('hidden');
        guruPendingPhotoData = null;

        if (isEdit) {
            document.getElementById('guruEditName').value = guruProfileState.name;
            document.getElementById('guruEditNip').value = guruProfileState.nip;
            document.getElementById('guruEditEmail').value = guruProfileState.email;
            document.getElementById('guruEditPhone').value = guruProfileState.phone;
            document.getElementById('guruEditMapel').value = guruProfileState.mapel;
            document.getElementById('guruEditBio').value = guruProfileState.bio;

            const fileInput = document.getElementById('guruPhotoFileInput');
            if (fileInput) fileInput.value = '';

            const removeBtn = document.getElementById('guruRemovePhotoBtn');
            if (removeBtn) removeBtn.classList.toggle('hidden', !isSafeImageSrc(guruProfileState.photo));

            viewMode.classList.add('hidden');
            editForm.classList.remove('hidden');
            photoControls.classList.remove('hidden');
            photoControls.classList.add('flex');
            setTimeout(() => document.getElementById('guruEditName')?.focus(), 40);
        } else {
            renderGuruAvatar('guruModalAvatarImg', 'guruModalAvatarPlaceholder', guruProfileState.photo);
            editForm.classList.add('hidden');
            photoControls.classList.add('hidden');
            photoControls.classList.remove('flex');
            viewMode.classList.remove('hidden');
        }
    }

    function openGuruProfileModal(tab = 'profile', startInEditMode = false) {
        closeGuruProfileMenu();

        const modal = document.getElementById('guruProfileModal');
        if (!modal) return;

        syncGuruProfileUI();
        switchGuruProfileTab(tab);
        setGuruProfileEditMode(tab === 'profile' && startInEditMode);

        const pwErr = document.getElementById('guruPasswordError');
        if (pwErr) pwErr.classList.add('hidden');

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeGuruProfileModal() {
        const modal = document.getElementById('guruProfileModal');
        if (!modal) return;

        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    function handleGuruProfileBackdrop(event) {
        if (event.target.id === 'guruProfileModal') {
            closeGuruProfileModal();
        }
    }

    function handleGuruPhotoChange(event) {
        const file = event.target.files?.[0];
        const photoErr = document.getElementById('guruPhotoError');
        if (!file) return;

        const allowed = ['image/jpeg', 'image/png', 'image/webp'];
        if (!allowed.includes(file.type)) {
            photoErr.textContent = 'Format foto harus JPG, PNG, atau WebP.';
            photoErr.classList.remove('hidden');
            event.target.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            photoErr.textContent = 'Ukuran foto maksimal 2 MB.';
            photoErr.classList.remove('hidden');
            event.target.value = '';
            return;
        }

        photoErr.classList.add('hidden');

        const reader = new FileReader();
        reader.onload = function (e) {
            const dataUrl = String(e.target?.result || '');
            if (!isSafeImageSrc(dataUrl)) return;
            guruPendingPhotoData = dataUrl;
            renderGuruAvatar('guruModalAvatarImg', 'guruModalAvatarPlaceholder', dataUrl);
            document.getElementById('guruRemovePhotoBtn')?.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }

    function removeGuruPhoto() {
        guruPendingPhotoData = '';
        const fileInput = document.getElementById('guruPhotoFileInput');
        if (fileInput) fileInput.value = '';
        renderGuruAvatar('guruModalAvatarImg', 'guruModalAvatarPlaceholder', '');
        document.getElementById('guruRemovePhotoBtn')?.classList.add('hidden');
    }

    function showGuruToast(message) {
        const toast = document.getElementById('guruProfileToast');
        const text = document.getElementById('guruProfileToastText');
        if (!toast || !text) return;

        text.textContent = message;
        toast.classList.remove('hidden');
        toast.classList.add('flex');

        if (guruToastTimer) clearTimeout(guruToastTimer);
        guruToastTimer = setTimeout(() => {
            toast.classList.add('hidden');
            toast.classList.remove('flex');
        }, 3000);
    }

    function handleGuruProfileSave(event) {
        const form = event.currentTarget;
        if (form.dataset.demo !== '1') {
            return;
        }
        event.preventDefault();

        const nameVal = document.getElementById('guruEditName').value.trim();
        const emailVal = document.getElementById('guruEditEmail').value.trim();

        if (!nameVal || !emailVal) {
            showGuruToast('Nama lengkap dan email wajib diisi.');
            return;
        }

        const updated = {
            ...guruProfileState,
            name: nameVal,
            nip: document.getElementById('guruEditNip').value.trim(),
            email: emailVal,
            phone: document.getElementById('guruEditPhone').value.trim(),
            mapel: document.getElementById('guruEditMapel').value.trim(),
            bio: document.getElementById('guruEditBio').value.trim(),
            photo: guruPendingPhotoData !== null ? guruPendingPhotoData : guruProfileState.photo,
        };

        guruProfileState = updated;
        guruPendingPhotoData = null;

        try {
            localStorage.setItem(GURU_PROFILE_STORAGE_KEY, JSON.stringify({
                name: updated.name,
                nip: updated.nip,
                email: updated.email,
                phone: updated.phone,
                mapel: updated.mapel,
                bio: updated.bio,
                photo: updated.photo,
            }));
        } catch (e) {
            showGuruToast('Profil diperbarui (foto terlalu besar untuk cache lokal).');
            syncGuruProfileUI();
            setGuruProfileEditMode(false);
            return;
        }

        syncGuruProfileUI();
        setGuruProfileEditMode(false);
        showGuruToast('Profil berhasil diperbarui.');
    }

    function handleGuruPasswordSave(event) {
        const form = event.currentTarget;
        const newPw = document.getElementById('guruNewPassword').value;
        const confirmPw = document.getElementById('guruConfirmPassword').value;
        const err = document.getElementById('guruPasswordError');

        if (newPw.length < 8) {
            event.preventDefault();
            err.textContent = 'Password baru minimal 8 karakter.';
            err.classList.remove('hidden');
            return;
        }

        if (newPw !== confirmPw) {
            event.preventDefault();
            err.textContent = 'Konfirmasi password baru tidak cocok.';
            err.classList.remove('hidden');
            return;
        }

        err.classList.add('hidden');

        if (form.dataset.demo !== '1') {
            return;
        }
        event.preventDefault();

        form.reset();
        showGuruToast('Validasi berhasil (hubungkan ke backend untuk menyimpan password).');
    }

    function toggleGuruPwVisibility(inputId, btn) {
        const input = document.getElementById(inputId);
        if (!input) return;
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
        btn.classList.toggle('text-[#0066FF]', show);
    }

    document.addEventListener('click', function (event) {
        const wrapper = document.getElementById('guruProfileMenuWrapper');
        if (wrapper && !wrapper.contains(event.target)) {
            closeGuruProfileMenu();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') return;
        const modal = document.getElementById('guruProfileModal');
        if (modal && modal.classList.contains('flex')) {
            closeGuruProfileModal();
        } else {
            closeGuruProfileMenu();
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        loadGuruProfileState();
        syncGuruProfileUI();
    });
</script>

    {{-- Pop-up tiket: guru/kepala sekolah/siswa menghubungi ADMIN sekolah (bukan Super Admin). --}}
    @include('partials.modal-tiket', ['tiketTujuan' => 'admin sekolah', 'tiketUser' => auth()->user()])
</body>
</html>