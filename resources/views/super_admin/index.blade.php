@extends('super_admin.layouts.app')

@section('title', 'Dashboard Super Admin')

@section('content')
    {{-- ==================== HEADER HALAMAN ==================== --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="font-heading text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">
                Dashboard Super Admin
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Selamat pagi, Rina Anggraini. Kelola kegiatan akademik dengan lebih terarah.
            </p>
        </div>

        {{-- Badge Tanggal --}}
        <div class="self-start sm:self-auto inline-flex items-center gap-2 bg-white border border-slate-200/80 rounded-full px-4 py-2 shadow-2xs">
            <span class="text-xs font-medium text-slate-600">Selasa, 24 November 2026</span>
            <span class="w-1.5 h-1.5 rounded-full bg-[#0047AB]"></span>
        </div>
    </div>

    {{-- ==================== HERO BANNER BIRU KOBALT ==================== --}}
    <div class="bg-gradient-to-r from-[#0047AB] to-[#0066FF] rounded-2xl p-6 sm:p-8 text-white shadow-sm mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-5">
        <div>
            <h2 class="font-heading text-xl sm:text-2xl font-bold tracking-tight">
                Sekolah siap untuk hari yang produktif.
            </h2>
            <p class="text-blue-100 text-xs sm:text-sm mt-1.5">
                186 agenda minggu ini &bull; 24 kelas aktif &bull; Data diperbarui pukul 09.15
            </p>
        </div>

        <a
            href="#"
            class="inline-flex items-center justify-center gap-2 bg-white hover:bg-blue-50 text-[#0047AB] font-heading font-bold text-xs sm:text-sm px-5 py-3 rounded-xl shadow-xs transition shrink-0"
        >
            <span>Kelola data guru</span>
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 12h14"/>
                <path d="m12 5 7 7-7 7"/>
            </svg>
        </a>
    </div>

    {{-- ==================== 4 KARTU STATISTIK (KPI) ==================== --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5 mb-6">
        {{-- Card 1: Total Guru --}}
        <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/70 shadow-2xs flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">Total guru</p>
                <p class="font-heading text-3xl font-extrabold text-slate-900 mt-2 mb-1.5">64</p>
                <p class="text-[11px] font-semibold text-emerald-600">Seluruh guru aktif</p>
            </div>
            <span class="w-1.5 h-7 rounded-full bg-[#0047AB]"></span>
        </div>

        {{-- Card 2: Total Siswa --}}
        <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/70 shadow-2xs flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">Total siswa</p>
                <p class="font-heading text-3xl font-extrabold text-slate-900 mt-2 mb-1.5">864</p>
                <p class="text-[11px] font-semibold text-emerald-600">24 rombongan belajar</p>
            </div>
            <span class="w-1.5 h-7 rounded-full bg-[#06B6D4]"></span>
        </div>

        {{-- Card 3: Total Kelas --}}
        <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/70 shadow-2xs flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">Total kelas</p>
                <p class="font-heading text-3xl font-extrabold text-slate-900 mt-2 mb-1.5">24</p>
                <p class="text-[11px] font-semibold text-emerald-600">8 kelas per tingkat</p>
            </div>
            <span class="w-1.5 h-7 rounded-full bg-[#0047AB]"></span>
        </div>

        {{-- Card 4: Mata Pelajaran --}}
        <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/70 shadow-2xs flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">Mata pelajaran</p>
                <p class="font-heading text-3xl font-extrabold text-slate-900 mt-2 mb-1.5">18</p>
                <p class="text-[11px] font-semibold text-emerald-600">Semester ganjil</p>
            </div>
            <span class="w-1.5 h-7 rounded-full bg-[#06B6D4]"></span>
        </div>
    </div>

    {{-- ==================== GRAFIK TREN & AKTIVITAS TERBARU ==================== --}}
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 sm:gap-6">

        {{-- Kolom Kiri (8 Kolom): Grafik Tren Kehadiran --}}
        <div class="xl:col-span-8 flex flex-col">
            <div class="bg-white rounded-2xl p-5 sm:p-7 border border-slate-200/70 shadow-2xs flex-1 flex flex-col justify-between">
                {{-- Header Grafik & Legenda --}}
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3 mb-6">
                    <div>
                        <h3 class="font-heading text-base sm:text-lg font-bold text-slate-900">
                            Tren kehadiran sekolah
                        </h3>
                        <p class="text-xs text-slate-400 mt-0.5">
                            Persentase kehadiran &bull; 6 hari terakhir
                        </p>
                    </div>

                    {{-- Legenda Guru & Siswa --}}
                    <div class="flex items-center gap-4 text-xs font-semibold">
                        <div class="flex items-center gap-1.5 text-[#0047AB]">
                            <span class="w-2 h-2 rounded-full bg-[#0047AB]"></span>
                            <span>Guru</span>
                        </div>
                        <div class="flex items-center gap-1.5 text-[#06B6D4]">
                            <span class="w-2 h-2 rounded-full bg-[#06B6D4]"></span>
                            <span>Siswa</span>
                        </div>
                    </div>
                </div>

                {{-- SVG Grafik Garis Responsif --}}
                <div class="w-full overflow-x-auto">
                    <div class="min-w-[460px]">
                        <svg viewBox="0 0 640 240" class="w-full h-auto" fill="none" xmlns="http://www.w3.org/2000/svg">
                            {{-- Label & Garis Grid Horizontal --}}
                            <text x="8" y="34" fill="#94A3B8" font-size="11" font-family="Inter, sans-serif">100%</text>
                            <line x1="52" y1="30" x2="620" y2="30" stroke="#F1F5F9" stroke-width="1.5"/>

                            <text x="14" y="109" fill="#94A3B8" font-size="11" font-family="Inter, sans-serif">95%</text>
                            <line x1="52" y1="105" x2="620" y2="105" stroke="#F1F5F9" stroke-width="1.5"/>

                            <text x="14" y="184" fill="#94A3B8" font-size="11" font-family="Inter, sans-serif">90%</text>
                            <line x1="52" y1="180" x2="620" y2="180" stroke="#F1F5F9" stroke-width="1.5"/>

                            {{-- Garis Tren Guru (Biru Kobalt) --}}
                            <polyline
                                points="65,123 175,92 285,112 395,52 505,78 612,46"
                                stroke="#0047AB"
                                stroke-width="2.75"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />

                            {{-- Garis Tren Siswa (Cyan) --}}
                            <polyline
                                points="65,152 175,134 285,140 395,94 505,114 612,86"
                                stroke="#06B6D4"
                                stroke-width="2.75"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />

                            {{-- Label Sumbu X (Hari) --}}
                            <text x="65" y="218" text-anchor="middle" fill="#64748B" font-size="11" font-family="Inter, sans-serif">Sen</text>
                            <text x="175" y="218" text-anchor="middle" fill="#64748B" font-size="11" font-family="Inter, sans-serif">Sel</text>
                            <text x="285" y="218" text-anchor="middle" fill="#64748B" font-size="11" font-family="Inter, sans-serif">Rab</text>
                            <text x="395" y="218" text-anchor="middle" fill="#64748B" font-size="11" font-family="Inter, sans-serif">Kam</text>
                            <text x="505" y="218" text-anchor="middle" fill="#64748B" font-size="11" font-family="Inter, sans-serif">Jum</text>
                            <text x="612" y="218" text-anchor="middle" fill="#64748B" font-size="11" font-family="Inter, sans-serif">Sab</text>
                        </svg>
                    </div>
                </div>
            </div>

            <p class="text-[11px] text-slate-400 mt-3 px-1">
                Data contoh prototype &bull; Diperbarui 09.15 WIB
            </p>
        </div>

        {{-- Kolom Kanan (4 Kolom): Aktivitas Terbaru --}}
        <div class="xl:col-span-4">
            <div class="bg-white rounded-2xl p-5 sm:p-7 border border-slate-200/70 shadow-2xs h-full">
                <h3 class="font-heading text-base sm:text-lg font-bold text-slate-900">
                    Aktivitas terbaru
                </h3>
                <p class="text-xs text-slate-400 mt-0.5 mb-6">
                    Pembaruan dari ruang kelas
                </p>

                <div class="space-y-6">
                    {{-- Item 1 --}}
                    <div class="flex items-start gap-3.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#0047AB] mt-1.5 shrink-0"></span>
                        <div>
                            <p class="font-heading text-xs sm:text-sm font-bold text-slate-800">
                                Agenda Matematika tersimpan
                            </p>
                            <p class="text-[11px] text-slate-400 mt-1">
                                Siti Rahmawati &bull; X IPA 1 &bull; 09.10
                            </p>
                        </div>
                    </div>

                    {{-- Item 2 --}}
                    <div class="flex items-start gap-3.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-slate-300 mt-1.5 shrink-0"></span>
                        <div>
                            <p class="font-heading text-xs sm:text-sm font-bold text-slate-800">
                                Presensi harian diperbarui
                            </p>
                            <p class="text-[11px] text-slate-400 mt-1">
                                Lestari &bull; X IPA 1 &bull; 08.45
                            </p>
                        </div>
                    </div>

                    {{-- Item 3 --}}
                    <div class="flex items-start gap-3.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-slate-300 mt-1.5 shrink-0"></span>
                        <div>
                            <p class="font-heading text-xs sm:text-sm font-bold text-slate-800">
                                Impor data siswa selesai
                            </p>
                            <p class="text-[11px] text-slate-400 mt-1">
                                Rina Anggraini &bull; 08.20
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection