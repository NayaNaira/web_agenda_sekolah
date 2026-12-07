@extends('kepala_sekolah.layouts.app')

@section('title', 'Dashboard Kepala Sekolah')

@section('content')
    {{-- ==================== HEADER HALAMAN & PILIH TANGGAL ==================== --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <div>
            <h1 class="font-heading text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">
                Dashboard Kepala Sekolah
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Selamat pagi, Ibu Ratna Wulandari. Berikut ringkasan sekolah hari ini.
            </p>
        </div>

        <div class="relative self-start sm:self-auto">
            <select
                id="dashboardDateSelect"
                onchange="updateDashboardPeriod()"
                aria-label="Pilih tanggal ringkasan"
                class="appearance-none bg-white border border-slate-200/80 hover:border-slate-300 rounded-xl pl-4 pr-9 py-2.5 text-xs font-semibold text-slate-600 focus:outline-none focus:border-[#0066FF] shadow-2xs cursor-pointer transition"
            >
                <option value="24-nov" selected>Selasa, 24 November 2026</option>
                <option value="23-nov">Senin, 23 November 2026</option>
                <option value="21-nov">Sabtu, 21 November 2026</option>
            </select>
            <svg class="w-3 h-3 text-slate-500 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M7 10l5 5 5-5z"/>
            </svg>
        </div>
    </div>

    {{-- ==================== HERO BANNER BIRU ==================== --}}
    <div class="bg-[#0066FF] rounded-2xl p-6 sm:px-8 sm:py-7 text-white flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6 shadow-xs">
        <div>
            <h2 class="font-heading text-xl sm:text-[22px] font-extrabold tracking-tight">
                Gambaran sekolah, dalam satu pandangan.
            </h2>
            <p id="heroSummarySubtitle" class="text-xs sm:text-sm text-blue-100 mt-1.5">
                Kehadiran siswa 95,4% &middot; Kehadiran guru 93,8% &middot; 24 kelas terpantau.
            </p>
        </div>

        <a
            href="{{ url('/kepala_sekolah/laporan') }}"
            class="inline-flex items-center justify-center gap-2 bg-white hover:bg-blue-50 text-[#0066FF] font-bold text-xs sm:text-sm px-5 py-3 rounded-xl shadow-xs shrink-0 transition"
        >
            <span>Unduh laporan</span>
            <span aria-hidden="true">&rarr;</span>
        </a>
    </div>

    {{-- ==================== 4 KARTU KPI ==================== --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        {{-- KPI 1: Kehadiran guru --}}
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">Kehadiran guru</p>
                <p id="kpiGuruPct" class="font-heading text-2xl sm:text-[28px] font-extrabold text-slate-900 mt-2 leading-none">
                    93,8%
                </p>
                <p id="kpiGuruSub" class="text-[11px] font-semibold text-[#10B981] mt-2.5">
                    60 dari 64 guru hadir
                </p>
            </div>
            <span class="w-1 h-7 rounded-full bg-[#0066FF]"></span>
        </div>

        {{-- KPI 2: Kehadiran siswa --}}
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">Kehadiran siswa</p>
                <p id="kpiSiswaPct" class="font-heading text-2xl sm:text-[28px] font-extrabold text-slate-900 mt-2 leading-none">
                    95,4%
                </p>
                <p id="kpiSiswaSub" class="text-[11px] font-semibold text-[#10B981] mt-2.5">
                    824 dari 864 siswa
                </p>
            </div>
            <span class="w-1 h-7 rounded-full bg-[#06B6D4]"></span>
        </div>

        {{-- KPI 3: Kelas terpantau --}}
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">Kelas terpantau</p>
                <p class="font-heading text-2xl sm:text-[28px] font-extrabold text-slate-900 mt-2 leading-none">
                    24
                </p>
                <p class="text-[11px] font-semibold text-[#10B981] mt-2.5">
                    Seluruh kelas
                </p>
            </div>
            <span class="w-1 h-7 rounded-full bg-[#0066FF]"></span>
        </div>

        {{-- KPI 4: Agenda minggu ini --}}
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">Agenda minggu ini</p>
                <p id="kpiAgendaCount" class="font-heading text-2xl sm:text-[28px] font-extrabold text-slate-900 mt-2 leading-none">
                    186
                </p>
                <p class="text-[11px] font-semibold text-[#10B981] mt-2.5">
                    Pembelajaran tercatat
                </p>
            </div>
            <span class="w-1 h-7 rounded-full bg-[#06B6D4]"></span>
        </div>
    </div>

    {{-- ==================== GRAFIK TREN & DONUT KEHADIRAN GURU ==================== --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

        {{-- KIRI: TREN KEHADIRAN SEKOLAH --}}
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 sm:p-7 flex flex-col justify-between">
            <div>
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2 mb-6">
                    <div>
                        <h3 class="font-heading text-base sm:text-lg font-extrabold text-[#0F172A] tracking-tight">
                            Tren kehadiran sekolah
                        </h3>
                        <p class="text-xs text-slate-400 mt-0.5">
                            Persentase kehadiran &middot; 6 hari terakhir
                        </p>
                    </div>

                    <div class="flex items-center gap-4 text-xs font-semibold">
                        <span class="inline-flex items-center gap-1.5 text-[#0066FF]">
                            <span class="w-2 h-2 rounded-full bg-[#0066FF]"></span>
                            Guru
                        </span>
                        <span class="inline-flex items-center gap-1.5 text-[#06B6D4]">
                            <span class="w-2 h-2 rounded-full bg-[#06B6D4]"></span>
                            Siswa
                        </span>
                    </div>
                </div>

                {{-- Line Chart SVG Responsif --}}
                <div class="w-full overflow-x-auto">
                    <svg viewBox="0 0 640 240" class="w-full min-w-[460px] h-auto" role="img" aria-label="Grafik tren kehadiran guru dan siswa 6 hari terakhir">
                        {{-- Garis Grid Horizontal --}}
                        <line x1="48" y1="28"  x2="615" y2="28"  stroke="#F1F5F9" stroke-width="1"/>
                        <line x1="48" y1="108" x2="615" y2="108" stroke="#F1F5F9" stroke-width="1"/>
                        <line x1="48" y1="188" x2="615" y2="188" stroke="#F1F5F9" stroke-width="1"/>

                        {{-- Label Sumbu Y --}}
                        <text x="10" y="32"  fill="#94A3B8" font-size="11" font-family="Inter, sans-serif">100%</text>
                        <text x="14" y="112" fill="#94A3B8" font-size="11" font-family="Inter, sans-serif">95%</text>
                        <text x="14" y="192" fill="#94A3B8" font-size="11" font-family="Inter, sans-serif">90%</text>

                        {{-- Garis Guru (Biru #0066FF) --}}
                        <polyline
                            fill="none"
                            stroke="#0066FF"
                            stroke-width="2.75"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            points="62,126 170,96 278,116 386,52 494,82 602,44"
                        />

                        {{-- Garis Siswa (Cyan #06B6D4) --}}
                        <polyline
                            fill="none"
                            stroke="#06B6D4"
                            stroke-width="2.75"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            points="62,158 170,138 278,144 386,98 494,114 602,80"
                        />

                        {{-- Label Sumbu X --}}
                        <text x="54"  y="220" fill="#94A3B8" font-size="11" font-family="Inter, sans-serif">Sen</text>
                        <text x="162" y="220" fill="#94A3B8" font-size="11" font-family="Inter, sans-serif">Sel</text>
                        <text x="268" y="220" fill="#94A3B8" font-size="11" font-family="Inter, sans-serif">Rab</text>
                        <text x="376" y="220" fill="#94A3B8" font-size="11" font-family="Inter, sans-serif">Kam</text>
                        <text x="485" y="220" fill="#94A3B8" font-size="11" font-family="Inter, sans-serif">Jum</text>
                        <text x="593" y="220" fill="#94A3B8" font-size="11" font-family="Inter, sans-serif">Sab</text>
                    </svg>
                </div>
            </div>

            <p class="text-[11px] text-slate-400 mt-4">
                Data contoh prototipe &middot; Diperbarui 09.15 WIB
            </p>
        </div>

        {{-- KANAN: KEHADIRAN GURU (DONUT CHART) --}}
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 sm:p-7 flex flex-col justify-between">
            <div>
                <h3 class="font-heading text-base sm:text-lg font-extrabold text-[#0F172A] tracking-tight">
                    Kehadiran guru
                </h3>
                <p class="text-xs text-slate-400 mt-0.5">
                    Status terkini &middot; 64 guru
                </p>

                {{-- Donut Chart SVG --}}
                <div class="my-7 flex items-center justify-center">
                    <div class="relative w-40 h-40 flex items-center justify-center">
                        <svg viewBox="0 0 120 120" class="w-full h-full -rotate-90" role="img" aria-label="Persentase kehadiran guru 93,8%">
                            {{-- Track abu-abu --}}
                            <circle cx="60" cy="60" r="46" fill="none" stroke="#F1F5F9" stroke-width="14"/>
                            {{-- Segment Hadir (Hijau ~93.8%) --}}
                            <circle
                                cx="60"
                                cy="60"
                                r="46"
                                fill="none"
                                stroke="#10B981"
                                stroke-width="14"
                                stroke-dasharray="255 289"
                                stroke-dashoffset="0"
                            />
                            {{-- Segment Izin / sakit tugas (Biru) --}}
                            <circle
                                cx="60"
                                cy="60"
                                r="46"
                                fill="none"
                                stroke="#0066FF"
                                stroke-width="14"
                                stroke-dasharray="14 289"
                                stroke-dashoffset="-259"
                            />
                            {{-- Segment Belum konfirmasi (Amber) --}}
                            <circle
                                cx="60"
                                cy="60"
                                r="46"
                                fill="none"
                                stroke="#D97706"
                                stroke-width="14"
                                stroke-dasharray="6 289"
                                stroke-dashoffset="-277"
                            />
                        </svg>

                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                            <span id="donutGuruPct" class="font-heading text-2xl font-extrabold text-slate-900 leading-none">
                                93,8%
                            </span>
                            <span class="text-[10px] font-bold tracking-wider text-slate-400 uppercase mt-1">
                                HADIR
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Legend Bawah --}}
            <div class="space-y-3 text-xs">
                <div class="flex items-center justify-between">
                    <span class="inline-flex items-center gap-2 text-slate-600">
                        <span class="w-2 h-2 rounded-full bg-[#10B981]"></span>
                        Hadir
                    </span>
                    <span id="legendHadirCount" class="font-bold text-slate-800">60</span>
                </div>

                <div class="flex items-center justify-between">
                    <span class="inline-flex items-center gap-2 text-slate-600">
                        <span class="w-2 h-2 rounded-full bg-[#0066FF]"></span>
                        Izin / sakit tugas
                    </span>
                    <span id="legendIzinCount" class="font-bold text-slate-800">3</span>
                </div>

                <div class="flex items-center justify-between">
                    <span class="inline-flex items-center gap-2 text-slate-600">
                        <span class="w-2 h-2 rounded-full bg-[#D97706]"></span>
                        Belum konfirmasi
                    </span>
                    <span id="legendBelumCount" class="font-bold text-slate-800">1</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== JAVASCRIPT INTERAKTIF ==================== --}}
    <script>
        const dashboardSnapshots = {
            '24-nov': {
                guruPct: '93,8%',
                guruSub: '60 dari 64 guru hadir',
                siswaPct: '95,4%',
                siswaSub: '824 dari 864 siswa',
                agendaCount: '186',
                hadir: 60,
                izin: 3,
                belum: 1
            },
            '23-nov': {
                guruPct: '95,3%',
                guruSub: '61 dari 64 guru hadir',
                siswaPct: '96,1%',
                siswaSub: '830 dari 864 siswa',
                agendaCount: '154',
                hadir: 61,
                izin: 2,
                belum: 1
            },
            '21-nov': {
                guruPct: '92,2%',
                guruSub: '59 dari 64 guru hadir',
                siswaPct: '94,7%',
                siswaSub: '818 dari 864 siswa',
                agendaCount: '122',
                hadir: 59,
                izin: 4,
                belum: 1
            }
        };

        function updateDashboardPeriod() {
            const key = document.getElementById('dashboardDateSelect').value;
            const data = dashboardSnapshots[key] || dashboardSnapshots['24-nov'];

            document.getElementById('kpiGuruPct').textContent = data.guruPct;
            document.getElementById('kpiGuruSub').textContent = data.guruSub;
            document.getElementById('kpiSiswaPct').textContent = data.siswaPct;
            document.getElementById('kpiSiswaSub').textContent = data.siswaSub;
            document.getElementById('kpiAgendaCount').textContent = data.agendaCount;
            document.getElementById('donutGuruPct').textContent = data.guruPct;
            document.getElementById('legendHadirCount').textContent = data.hadir;
            document.getElementById('legendIzinCount').textContent = data.izin;
            document.getElementById('legendBelumCount').textContent = data.belum;
            document.getElementById('heroSummarySubtitle').textContent =
                `Kehadiran siswa ${data.siswaPct} · Kehadiran guru ${data.guruPct} · 24 kelas terpantau.`;
        }
    </script>
@endsection