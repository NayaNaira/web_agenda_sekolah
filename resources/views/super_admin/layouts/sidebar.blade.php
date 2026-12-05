<aside
    id="adminSidebar"
    class="fixed inset-y-0 left-0 z-40 w-64 bg-white border-r border-slate-200/80 flex flex-col justify-between transition-transform duration-300 ease-in-out -translate-x-full lg:translate-x-0"
>
    {{-- Bagian Atas: Logo & Menu Navigasi --}}
    <div class="flex-1 flex flex-col min-h-0 overflow-y-auto">

        {{-- Header Logo --}}
        <div class="px-6 pt-6 pb-5 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="text-[#0047AB] shrink-0">
                    <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                        <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                    </svg>
                </div>
                <div>
                    <span class="block font-heading text-lg font-extrabold tracking-tight text-slate-900 leading-none">EduAgenda</span>
                    <span class="block text-[11px] text-slate-400 mt-1">Agenda &amp; Presensi Sekolah</span>
                </div>
            </div>

            {{-- Tombol Tutup di Mobile --}}
            <button
                type="button"
                onclick="toggleSidebar()"
                class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 cursor-pointer"
                aria-label="Tutup menu"
            >
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 6 6 18M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Label Ruang Kerja --}}
        <div class="px-6 pt-5 pb-3">
            <span class="block text-[10px] font-bold tracking-wider text-slate-400 uppercase">RUANG KERJA</span>
            <span class="block font-heading text-sm font-bold text-slate-800 mt-0.5">Super Admin</span>
        </div>

        {{-- Daftar Menu Navigasi --}}
        <nav class="px-3 space-y-1 pb-4">
            {{-- Dashboard --}}
            <a
                href="{{ url('/') }}"
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] transition {{ request()->is('/') ? 'bg-[#EDF4FC] text-[#0047AB] font-semibold' : 'font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
            >
                <svg class="w-4 h-4 shrink-0 {{ request()->is('/') ? 'text-[#0047AB]' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                    <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                    <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                    <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                </svg>
                <span>Dashboard</span>
            </a>

            {{-- Akun Pengguna --}}
            <a
                href="{{ url('/akun_pengguna') }}"
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] transition {{ request()->is('akun_pengguna*') ? 'bg-[#EDF4FC] text-[#0047AB] font-semibold' : 'font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
            >
                <svg class="w-4 h-4 shrink-0 {{ request()->is('akun_pengguna*') ? 'text-[#0047AB]' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
                <span>Akun pengguna</span>
            </a>

            {{-- Data Guru --}}
            <a
                href="{{ url('/data_guru') }}"
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] transition {{ request()->is('data_guru*') ? 'bg-[#EDF4FC] text-[#0047AB] font-semibold' : 'font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
            >
                <svg class="w-4 h-4 shrink-0 {{ request()->is('data_guru*') ? 'text-[#0047AB]' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <polyline points="16 11 18 13 22 9"/>
                </svg>
                <span>Data guru</span>
            </a>

            {{-- Data Siswa --}}
            <a href="{{ url('/data_siswa') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] transition {{ request()->is('data_siswa*') ? 'bg-[#EDF4FC] text-[#0047AB] font-semibold' : 'font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <svg class="w-4 h-4 shrink-0 {{ request()->is('data_siswa*') ? 'text-[#0047AB]' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
                <span>Data siswa</span>
            </a>

            {{-- Data Kelas --}}
            <a href="{{ url('/data_kelas') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] transition {{ request()->is('data_kelas*') ? 'bg-[#EDF4FC] text-[#0047AB] font-semibold' : 'font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <svg class="w-4 h-4 shrink-0 {{ request()->is('data_kelas*') ? 'text-[#0047AB]' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="1"/>
                    <rect x="14" y="3" width="7" height="7" rx="1"/>
                    <rect x="14" y="14" width="7" height="7" rx="1"/>
                    <rect x="3" y="14" width="7" height="7" rx="1"/>
                </svg>
                <span>Data kelas</span>
            </a>

            {{-- Mata Pelajaran --}}
            <a href="{{ url('/mata_pelajaran') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] transition {{ request()->is('mata_pelajaran*') ? 'bg-[#EDF4FC] text-[#0047AB] font-semibold' : 'font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <svg class="w-4 h-4 shrink-0 {{ request()->is('mata_pelajaran*') ? 'text-[#0047AB]' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
                </svg>
                <span>Mata pelajaran</span>
            </a>

            {{-- Jadwal Pelajaran --}}
            <a href="{{ url('/jadwal_pelajaran') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] transition {{ request()->is('jadwal_pelajaran*') ? 'bg-[#EDF4FC] text-[#0047AB] font-semibold' : 'font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <svg class="w-4 h-4 shrink-0 {{ request()->is('jadwal_pelajaran*') ? 'text-[#0047AB]' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8" y1="2" x2="8" y2="6"/>
                    <line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
                <span>Jadwal pelajaran</span>
            </a>

            {{-- Semua Agenda --}}
            <a href="{{ url('/agenda') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] transition {{ request()->is('agenda*') ? 'bg-[#EDF4FC] text-[#0047AB] font-semibold' : 'font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <svg class="w-4 h-4 shrink-0 {{ request()->is('agenda*') ? 'text-[#0047AB]' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                </svg>
                <span>Semua agenda</span>
            </a>

            {{-- Laporan --}}
            <a href="{{ url('/laporan') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition">
                <svg class="w-4 h-4 shrink-0 {{ request()->is('laporan*') ? 'text-[#0047AB]' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="20" x2="18" y2="10"/>
                    <line x1="12" y1="20" x2="12" y2="4"/>
                    <line x1="6" y1="20" x2="6" y2="14"/>
                </svg>
                <span>Laporan</span>
            </a>

            {{-- Tahun & Semester --}}
            <a href="{{ url('/tahun_ajar') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition">
                <svg class="w-4 h-4 shrink-0 {{ request()->is('tahun_ajar*') ? 'text-[#0047AB]' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="16"/>
                    <line x1="8" y1="12" x2="16" y2="12"/>
                </svg>
                <span>Tahun &amp; semester</span>
            </a>
        </nav>
    </div>

    {{-- Bagian Bawah: Kartu Bantuan & Tombol Keluar --}}
    <div class="p-4 border-t border-slate-100 space-y-3 bg-white">
        <div class="bg-[#F4F8FD] rounded-xl p-3.5 flex items-start gap-3">
            <div class="w-7 h-7 rounded-full bg-white text-[#0047AB] flex items-center justify-center shrink-0 shadow-2xs">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/>
                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
            </div>
            <div>
                <p class="font-heading text-xs font-bold text-slate-800">Butuh bantuan?</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Hubungi admin sekolah</p>
            </div>
        </div>

        <a
            href="#"
            class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] font-medium text-slate-600 hover:bg-red-50 hover:text-red-600 transition"
        >
            <svg class="w-4 h-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                <polyline points="16 17 21 12 16 7"/>
                <line x1="21" y1="12" x2="9" y2="12"/>
            </svg>
            <span>Keluar</span>
        </a>
    </div>
</aside>