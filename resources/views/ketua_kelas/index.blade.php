@extends('ketua_kelas.layouts.app')

@section('title', 'Dashboard Ketua Kelas')

@include('partials.favicon')

@section('content')
    {{-- ==================== HEADER DASHBOARD KETUA KELAS ==================== --}}
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="font-heading text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">
                Dashboard Ketua Kelas
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Halo, {{ $siswa->nama_siswa }}. Pastikan pembelajaran kelasmu tercatat.
            </p>
        </div>

        {{-- Tombol Pemilih Tanggal --}}
        <div class="relative self-start">
            <button
                type="button"
                onclick="openKetuaDatePicker()"
                class="inline-flex items-center gap-2 bg-white border border-slate-200/80 hover:border-[#0066FF] rounded-full px-4 py-2 text-xs font-semibold text-slate-700 shadow-2xs transition cursor-pointer"
            >
                <span id="ketuaHeaderDateText">{{ $hariLabel }}</span>
                <svg class="w-3 h-3 text-slate-400" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M7 10l5 5 5-5z"/>
                </svg>
            </button>
            <input
                id="ketuaHeaderDateInput"
                type="date"
                value="{{ $tanggal }}"
                onchange="syncKetuaHeaderDate()"
                class="sr-only"
            >
        </div>
    </div>

    {{-- ==================== BANNER BIRU KONFIRMASI KEHADIRAN ==================== --}}
    <div class="bg-[#0066FF] rounded-2xl px-6 py-5 sm:px-7 sm:py-6 mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 shadow-xs">
        <div>
            <h2 class="font-heading text-lg sm:text-[20px] font-extrabold text-white tracking-tight">
                Sudahkah guru hadir di kelas?
            </h2>
            <p class="text-xs sm:text-[13px] text-blue-100 mt-1">
                {{ $banner }}
            </p>
        </div>

        <a
            href="{{ route('kelas.konfirmasi') }}"
            class="self-start sm:self-auto inline-flex items-center justify-center gap-1.5 bg-white hover:bg-blue-50 active:scale-[0.99] text-[#0066FF] font-bold text-xs sm:text-[13px] px-5 py-3 rounded-xl shadow-2xs transition shrink-0"
        >
            <span>Konfirmasi kehadiran</span>
            <span>&rarr;</span>
        </a>
    </div>

    {{-- ==================== 4 KARTU RINGKASAN ==================== --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">Pelajaran hari ini</p>
                <p class="font-heading text-[26px] font-extrabold text-slate-900 mt-1.5 leading-none">{{ $jumlah }}</p>
                <p class="text-[11px] font-semibold text-[#10B981] mt-2.5">{{ $totalJam }} jam pelajaran</p>
            </div>
            <span class="w-1 h-6 rounded-full bg-[#0066FF] shrink-0"></span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">Jadwal hari ini</p>
                <p class="font-heading text-[26px] font-extrabold text-slate-900 mt-1.5 leading-none">{{ $terkonfirmasi }}</p>
                <p class="text-[11px] font-semibold text-[#10B981] mt-2.5">Dari {{ $jumlah }} pelajaran</p>
            </div>
            <span class="w-1 h-6 rounded-full bg-[#06B6D4] shrink-0"></span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">Perlu konfirmasi</p>
                <p class="font-heading text-[26px] font-extrabold text-slate-900 mt-1.5 leading-none">{{ $perluKonfirmasi }}</p>
                <p class="text-[11px] font-semibold text-[#10B981] mt-2.5">Tugas ketua kelas</p>
            </div>
            <span class="w-1 h-6 rounded-full bg-[#0066FF] shrink-0"></span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">Agenda belum diisi</p>
                <p class="font-heading text-[26px] font-extrabold text-slate-900 mt-1.5 leading-none">{{ $agendaBelum }}</p>
                <p class="text-[11px] font-semibold text-[#10B981] mt-2.5">Bantu isi agenda kelas</p>
            </div>
            <span class="w-1 h-6 rounded-full bg-[#06B6D4] shrink-0"></span>
        </div>
    </div>

    {{-- ==================== KONTEN UTAMA 2 KOLOM ==================== --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

        {{-- Kolom Kiri (8 Kolom): Jadwal hari ini --}}
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                <div>
                    <h2 class="font-heading text-base sm:text-lg font-extrabold text-slate-900 tracking-tight">
                        Jadwal hari ini
                    </h2>
                    <p id="ketuaScheduleDateSub" class="text-xs text-slate-400 mt-0.5">
                        {{ $hariLabel }}
                    </p>
                </div>

                <a
                    href="{{ route('kelas.jadwal') }}"
                    class="self-start sm:self-auto inline-flex items-center gap-1.5 bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs px-4 py-2 rounded-xl transition"
                >
                    <span>Lihat semua</span>
                    <span>&rarr;</span>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[540px] text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F8FAFC] text-[10px] sm:text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                            <th class="py-3 px-4 rounded-l-xl">WAKTU</th>
                            <th class="py-3 px-4">MATA PELAJARAN / KELAS</th>
                            <th class="py-3 px-4 text-center rounded-r-xl">STATUS</th>
                        </tr>
                    </thead>
                    <tbody id="ketuaTodayScheduleBody" class="divide-y divide-slate-100 text-xs sm:text-[13px]"></tbody>
                </table>
            </div>
        </div>

        {{-- Kolom Kanan (4 Kolom): Tugas ketua kelas --}}
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 sm:p-6">
            <div class="mb-5">
                <h2 class="font-heading text-base sm:text-lg font-extrabold text-slate-900 tracking-tight">
                    Tugas ketua kelas
                </h2>
                <p class="text-xs text-slate-400 mt-0.5">
                    Prioritas pencatatan hari ini
                </p>
            </div>

           
<div class="space-y-6">
    @if ($perluKonfirmasi > 0)
        <div>
            <p class="text-xs sm:text-[13px] font-bold text-slate-900">
                01 Konfirmasi kehadiran guru
            </p>
            <p class="text-xs text-slate-400 mt-1">
                Catat sesuai kondisi kelas.
            </p>
            <a
                href="{{ route('kelas.konfirmasi') }}"
                class="w-full mt-3 inline-flex items-center justify-center gap-1.5 bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs py-2.5 px-4 rounded-xl transition"
            >
                <span>Konfirmasi guru ({{ $perluKonfirmasi }})</span>
                <span>&rarr;</span>
            </a>
        </div>
    @else
        <div>
            <p class="text-xs sm:text-[13px] font-bold text-emerald-700">
                <span class="mr-1">✓</span> Konfirmasi kehadiran selesai
            </p>
            <p class="text-xs text-slate-400 mt-1">
                Semua pelajaran hari ini sudah dikonfirmasi.
            </p>
        </div>
    @endif

    @if ($agendaBelum > 0)
        <div>
            <p class="text-xs sm:text-[13px] font-bold text-slate-900">
                02 Agenda belum terisi
            </p>
            <p class="text-xs text-slate-400 mt-1">
                Menunggu guru mengisi agenda pembelajaran.
                Setelah tersedia, kamu dapat membantu mencatat presensi siswa.
            </p>
        </div>
    @else
        <div>
            <p class="text-xs sm:text-[13px] font-bold text-emerald-700">
                <span class="mr-1">✓</span> Agenda pembelajaran tersedia
            </p>
            <p class="text-xs text-slate-400 mt-1">
                Agenda seluruh pelajaran hari ini sudah diisi guru.
            </p>
            <a
                href="{{ route('kelas.presensi') }}"
                class="w-full mt-3 inline-flex items-center justify-center gap-1.5 bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs py-2.5 px-4 rounded-xl transition"
            >
                <span>Catat presensi siswa</span>
                <span>&rarr;</span>
            </a>
        </div>
    @endif
</div>

        </div>
    </div>

    {{-- Footer Prototype --}}
    <p class="text-[11px] text-slate-400 mt-5">
        Diperbarui {{ now()->format('H.i') }} WIB
    </p>

    <script>
        const hariIndoKetua = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const bulanIndoKetua = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        const ketuaTodaySchedules = @json($jadwalHariIni);

        function openKetuaDatePicker() {
            const input = document.getElementById('ketuaHeaderDateInput');
            if (typeof input.showPicker === 'function') {
                input.showPicker();
            } else {
                input.focus();
                input.click();
            }
        }

        function syncKetuaHeaderDate() {
            const val = document.getElementById('ketuaHeaderDateInput').value;
            if (!val) return;
            location.href = '?tanggal=' + val;
            return;
            const dateObj = new Date(val + 'T00:00:00');
            const formatted = `${hariIndoKetua[dateObj.getDay()]}, ${dateObj.getDate()} ${bulanIndoKetua[dateObj.getMonth()]} ${dateObj.getFullYear()}`;
            document.getElementById('ketuaHeaderDateText').textContent = formatted;
            document.getElementById('ketuaScheduleDateSub').textContent = formatted;
        }

        function renderKetuaTodaySchedules() {
            const tbody = document.getElementById('ketuaTodayScheduleBody');
            tbody.innerHTML = ketuaTodaySchedules.map(item => {
                const badge = item.status === 'Hadir'
                    ? `<span class="inline-flex items-center justify-center min-w-[82px] px-3 py-1 rounded-lg text-[11px] font-bold bg-[#ECFDF5] text-[#10B981]">Hadir</span>`
                    : `<span class="inline-flex items-center justify-center min-w-[82px] px-3 py-1 rounded-lg text-[11px] font-bold bg-[#FEF3C7] text-[#D97706]">${item.status}</span>`;

                return `
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-4 font-bold text-slate-800 whitespace-nowrap align-top">${item.waktu}</td>
                        <td class="py-4 px-4 align-top">
                            <p class="font-bold text-slate-800">${item.judul}</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">${item.sub}</p>
                        </td>
                        <td class="py-4 px-4 text-center whitespace-nowrap align-top">${badge}</td>
                    </tr>
                `;
            }).join('');
        }

        document.addEventListener('DOMContentLoaded', renderKetuaTodaySchedules);
    </script>
@endsection