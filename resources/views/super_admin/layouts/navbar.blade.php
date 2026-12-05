<header class="sticky top-0 z-20 bg-white/95 backdrop-blur-xs border-b border-slate-200/80 px-4 sm:px-6 lg:px-8 h-16 sm:h-[72px] flex items-center justify-between gap-4">

    {{-- Kiri: Tombol Hamburger Mobile + Info Tahun Ajaran --}}
    <div class="flex items-center gap-3 min-w-0">
        <button
            type="button"
            onclick="toggleSidebar()"
            class="lg:hidden p-2 -ml-2 rounded-xl text-slate-600 hover:bg-slate-100 transition cursor-pointer"
            aria-label="Buka menu navigasi"
        >
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="3" y1="12" x2="21" y2="12"/>
                <line x1="3" y1="6" x2="21" y2="6"/>
                <line x1="3" y1="18" x2="21" y2="18"/>
            </svg>
        </button>

        <div class="truncate">
            <span class="block text-[10px] font-bold tracking-wider text-slate-400 uppercase truncate">
                SMK INOVASI MANDIRI
            </span>
            <p class="font-heading text-xs sm:text-sm font-bold text-slate-800 truncate mt-0.5">
                Tahun ajaran 2026/2027 <span class="text-slate-300 mx-1">&bull;</span> Semester Ganjil
            </p>
        </div>
    </div>

    {{-- Kanan: Notifikasi & Akun Sekolah --}}
    <div class="flex items-center gap-3 sm:gap-5 shrink-0">
        {{-- Tombol Notifikasi --}}
        <button
            type="button"
            aria-label="Notifikasi"
            class="relative p-2 rounded-xl text-slate-500 hover:text-[#0047AB] hover:bg-slate-50 transition cursor-pointer"
        >
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
            </svg>
            <span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-red-500 ring-2 ring-white"></span>
        </button>

        {{-- Profil Akun Sekolah --}}
        <a
            href="#"
            class="flex items-center gap-3 pl-3 sm:pl-4 border-l border-slate-200/80 group"
        >
            <div class="text-right hidden sm:block">
                <span class="block font-heading text-xs font-bold text-slate-800 group-hover:text-[#0047AB] transition">
                    Akun sekolah
                </span>
                <span class="block text-[11px] text-slate-400">Profil &amp; keamanan</span>
            </div>
            <div class="w-8 h-8 rounded-full bg-[#EDF4FC] text-[#0047AB] flex items-center justify-center sm:hidden font-heading font-bold text-xs">
                SA
            </div>
            <svg class="w-4 h-4 text-slate-400 group-hover:text-[#0047AB] transition hidden sm:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="9 18 15 12 9 6"/>
            </svg>
        </a>
    </div>
</header>