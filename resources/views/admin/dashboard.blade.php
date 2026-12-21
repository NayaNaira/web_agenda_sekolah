@extends('layouts.app')

@section('title', 'Dashboard ' . $peran)

@include('partials.favicon')

@section('content')
    @php
        use App\Support\Panel;

        $judul = 'font-heading text-2xl sm:text-[28px] font-extrabold text-[#0F2A5C] tracking-tight';
        $statusWarna = [
            'Hadir' => 'bg-emerald-50 text-emerald-700',
            'Belum konfirmasi' => 'bg-amber-50 text-amber-700',
            'Tidak Hadir' => 'bg-red-100 text-red-600',
        ];
    @endphp

    {{-- ==================== HEADER ==================== --}}
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="{{ $judul }}">Dashboard {{ $peran }}</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                @if ($mode === 'super')
                    Selamat datang, {{ $pengguna->nama_lengkap }}. Kelola kegiatan akademik dengan lebih terarah.
                @else
                    Selamat datang, {{ $pengguna->nama_lengkap }}. Pantau pembelajaran secara langsung.
                @endif
            </p>
        </div>

        <div class="self-start inline-flex items-center gap-2 bg-white rounded-full px-5 py-2.5 text-xs font-semibold text-slate-700 shadow-2xs">
            {{ $hariIni }}
        </div>
    </div>

    {{-- ==================== BANNER BIRU ==================== --}}
    <div class="bg-[#0066FF] rounded-2xl px-6 py-6 sm:px-7 sm:py-7 mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 shadow-xs">
        <div>
            @if ($mode === 'super')
                <h2 class="font-heading text-lg sm:text-[22px] font-extrabold text-white tracking-tight">Sekolah siap untuk hari yang produktif.</h2>
                <p class="text-xs sm:text-[13px] text-blue-100 mt-1.5">
                    {{ $agendaMinggu }} agenda minggu ini &middot; {{ $kelasAktif }} kelas aktif &middot; Data diperbarui pukul {{ $jam }}
                </p>
            @else
                <h2 class="font-heading text-lg sm:text-[22px] font-extrabold text-white tracking-tight">
                    @if ($kelasPerhatian > 0)
                        {{ $kelasPerhatian }} kelas membutuhkan perhatian Anda.
                    @else
                        Semua kelas berjalan lancar hari ini.
                    @endif
                </h2>
                <p class="text-xs sm:text-[13px] text-blue-100 mt-1.5">
                    {{ $jumlahBelumKonfirmasi }} guru belum terkonfirmasi &middot; {{ $jumlahPerluPengganti }} kelas membutuhkan guru pengganti.
                </p>
            @endif
        </div>

        @if ($mode === 'super')
            <a href="{{ Panel::route('crud.index', 'guru') }}"
               class="self-start sm:self-auto inline-flex items-center justify-center gap-1.5 bg-white hover:bg-blue-50 text-[#0066FF] font-bold text-xs sm:text-[13px] px-6 py-3.5 rounded-xl transition shrink-0">
                <span>Kelola data guru</span><span>&rarr;</span>
            </a>
        @else
            <a href="{{ Panel::route('crud.index', 'agenda') }}"
               class="self-start sm:self-auto inline-flex items-center justify-center gap-1.5 bg-white hover:bg-blue-50 text-[#0066FF] font-bold text-xs sm:text-[13px] px-6 py-3.5 rounded-xl transition shrink-0">
                <span>Pantau seluruh kelas</span><span>&rarr;</span>
            </a>
        @endif
    </div>

    {{-- ==================== 4 KARTU RINGKASAN ==================== --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        @foreach ($kartu as $k)
            <div class="bg-white rounded-2xl shadow-2xs p-5 flex items-start justify-between">
                <div>
                    <p class="text-xs font-medium text-slate-500">{{ $k['label'] }}</p>
                    <p class="font-heading text-[30px] font-extrabold text-[#0F2A5C] mt-2 leading-none">{{ number_format($k['nilai'], 0, ',', '.') }}</p>
                    <p class="text-[11px] font-semibold text-[#10B981] mt-3">{{ $k['sub'] }}</p>
                </div>
                <span class="w-1 h-6 rounded-full shrink-0 {{ $loop->odd ? 'bg-[#0066FF]' : 'bg-[#06B6D4]' }}"></span>
            </div>
        @endforeach
    </div>

    @if ($mode === 'super')
        {{-- ==================== SUPER ADMIN: TREN + AKTIVITAS ==================== --}}
        @php
            // Grafik garis sederhana (SVG), sumbu Y 90-100% (turun bila ada nilai lebih rendah).
            $nilai = array_filter(array_merge($tren['guru'], $tren['siswa']), fn ($v) => $v !== null);
            $min = $nilai ? min(90, floor(min($nilai) / 5) * 5) : 90;
            $W = 640; $H = 240; $kiri = 44; $kanan = 12; $atas = 12; $bawah = 28;
            $x = fn ($i) => $kiri + $i * (($W - $kiri - $kanan) / 5);
            $y = fn ($v) => $atas + (100 - $v) / (100 - $min) * ($H - $atas - $bawah);
            $garis = function (array $seri) use ($x, $y) {
                $titik = [];
                foreach ($seri as $i => $v) {
                    if ($v !== null) $titik[] = round($x($i), 1) . ',' . round($y($v), 1);
                }
                return implode(' ', $titik);
            };
        @endphp

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            <div class="lg:col-span-8 bg-white rounded-2xl shadow-2xs p-5 sm:p-6">
                <div class="flex items-start justify-between gap-3 mb-4">
                    <div>
                        <h2 class="font-heading text-base sm:text-lg font-extrabold text-[#0F2A5C] tracking-tight">Tren kehadiran sekolah</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Persentase kehadiran &middot; 6 hari terakhir</p>
                    </div>
                    <div class="flex items-center gap-4 text-[11px] font-semibold text-[#0066FF]">
                        <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-[#0066FF]"></span>Guru</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-[#06B6D4]"></span>Siswa</span>
                    </div>
                </div>

                @if ($tren['ada'])
                    <svg viewBox="0 0 {{ $W }} {{ $H }}" class="w-full h-auto" role="img" aria-label="Grafik tren kehadiran guru dan siswa">
                        @foreach ([100, ($min + 100) / 2, $min] as $g)
                            <line x1="{{ $kiri }}" x2="{{ $W - $kanan }}" y1="{{ $y($g) }}" y2="{{ $y($g) }}" stroke="#E2E8F0" stroke-width="1"/>
                            <text x="{{ $kiri - 8 }}" y="{{ $y($g) + 3 }}" text-anchor="end" font-size="10" fill="#94A3B8">{{ rtrim(rtrim(number_format($g, 1), '0'), '.') }}%</text>
                        @endforeach
                        @foreach ($tren['label'] as $i => $lb)
                            <text x="{{ $x($i) }}" y="{{ $H - 8 }}" text-anchor="middle" font-size="10" fill="#94A3B8">{{ $lb }}</text>
                        @endforeach
                        <polyline points="{{ $garis($tren['siswa']) }}" fill="none" stroke="#06B6D4" stroke-width="3" stroke-linejoin="round" stroke-linecap="round"/>
                        <polyline points="{{ $garis($tren['guru']) }}" fill="none" stroke="#0066FF" stroke-width="3" stroke-linejoin="round" stroke-linecap="round"/>
                    </svg>
                @else
                    <p class="py-16 text-center text-xs text-slate-400">Belum ada catatan kehadiran pada 6 hari terakhir.</p>
                @endif
            </div>

            <div class="lg:col-span-4 bg-white rounded-2xl shadow-2xs p-5 sm:p-6">
                <h2 class="font-heading text-base sm:text-lg font-extrabold text-[#0F2A5C] tracking-tight">Aktivitas terbaru</h2>
                <p class="text-xs text-slate-400 mt-0.5 mb-5">Pembaruan dari ruang kelas</p>

                @forelse ($aktivitas as $a)
                    <div class="flex items-start gap-3 py-3">
                        <span class="mt-1.5 w-2 h-2 rounded-full shrink-0 {{ $loop->first ? 'bg-[#0066FF]' : 'bg-slate-300' }}"></span>
                        <div>
                            <p class="text-xs sm:text-[13px] font-bold text-[#0F2A5C]">{{ $a['judul'] }}</p>
                            <p class="text-[11px] text-slate-400 mt-1">{{ $a['sub'] }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">Belum ada aktivitas.</p>
                @endforelse
            </div>
        </div>
    @else
        {{-- ==================== ADMIN: JADWAL HARI INI + TINDAK LANJUT ==================== --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            <div class="lg:col-span-8 bg-white rounded-2xl shadow-2xs p-5 sm:p-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                    <div>
                        <h2 class="font-heading text-base sm:text-lg font-extrabold text-[#0F2A5C] tracking-tight">Jadwal hari ini</h2>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $hariIni }}</p>
                    </div>
                    <a href="{{ Panel::route('crud.index', 'jadwal_pelajaran') }}"
                       class="self-start sm:self-auto inline-flex items-center gap-1.5 bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs px-4 py-2.5 rounded-xl transition">
                        <span>Lihat semua</span><span>&rarr;</span>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[540px] text-left border-collapse">
                        <thead>
                            <tr class="bg-[#F4F8FE] text-[10px] sm:text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                                <th class="py-3 px-4 rounded-l-xl">WAKTU</th>
                                <th class="py-3 px-4">MATA PELAJARAN / KELAS</th>
                                <th class="py-3 px-4 text-center rounded-r-xl">STATUS</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs sm:text-[13px]">
                            @forelse ($jadwalHariIni as $b)
                                @php
                                    $j = $b['jadwal'];
                                    $warna = $statusWarna[$b['status']] ?? 'bg-amber-50 text-amber-700';
                                @endphp
                                <tr>
                                    <td class="py-4 px-4 font-bold text-[#0F2A5C] whitespace-nowrap">{{ $b['waktu'] }}</td>
                                    <td class="py-4 px-4">
                                        <p class="font-bold text-[#0F2A5C]">{{ $j->mapel?->nama_mapel }} &middot; {{ $j->kelas?->nama_kelas }}</p>
                                        <p class="text-[11px] text-slate-400 mt-1">
                                            {{ $j->guru?->nama_guru }}@if ($b['butuh_pengganti']) &middot; Perlu pengganti @endif
                                        </p>
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        <span class="inline-flex rounded-lg px-3.5 py-1.5 text-[11px] font-bold {{ $warna }}">{{ $b['status'] }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="py-10 text-center text-xs text-slate-400">Tidak ada jadwal pelajaran hari ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="lg:col-span-4 bg-white rounded-2xl shadow-2xs p-5 sm:p-6">
                <h2 class="font-heading text-base sm:text-lg font-extrabold text-[#0F2A5C] tracking-tight">Perlu ditindaklanjuti</h2>
                <p class="text-xs text-slate-400 mt-0.5 mb-5">Prioritas pencatatan hari ini</p>

                <div class="space-y-6">
                    <div>
                        @if ($pengganti)
                            <p class="text-xs sm:text-[13px] font-bold text-[#0F2A5C]">01&nbsp; {{ $pengganti['jadwal']->kelas?->nama_kelas }} butuh pengganti</p>
                            <p class="text-xs text-slate-400 mt-1">{{ $pengganti['jadwal']->guru?->nama_guru }} &middot; {{ $pengganti['status'] }}</p>
                        @else
                            <p class="text-xs sm:text-[13px] font-bold text-[#0F2A5C]">01&nbsp; Tidak ada kelas yang butuh pengganti</p>
                            <p class="text-xs text-slate-400 mt-1">Semua jadwal hari ini terisi guru</p>
                        @endif
                        <a href="{{ Panel::route('crud.index', 'jadwal_pelajaran') }}"
                           class="w-full mt-3 inline-flex items-center justify-center gap-1.5 bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs py-3 px-4 rounded-xl transition">
                            <span>Tugaskan pengganti</span><span>&rarr;</span>
                        </a>
                    </div>

                    <div>
                        <p class="text-xs sm:text-[13px] font-bold text-[#0F2A5C]">02&nbsp; Agenda belum diisi</p>
                        <p class="text-xs text-slate-400 mt-1">{{ $agendaBelum }} agenda perlu ditindaklanjuti</p>
                        <a href="{{ Panel::route('crud.index', 'agenda') }}"
                           class="w-full mt-3 inline-flex items-center justify-center gap-1.5 bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs py-3 px-4 rounded-xl transition">
                            <span>Lihat pemantauan</span><span>&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <p class="text-[11px] text-slate-400 mt-5">Diperbarui {{ $jam }} WIB</p>
@endsection
