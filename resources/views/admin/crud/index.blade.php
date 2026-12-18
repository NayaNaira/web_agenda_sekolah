@extends('layouts.app')

@php
    use App\Support\Panel;

    $admin = Panel::prefix() === 'admin';
    $dataMaster = Panel::tabDataMaster();

    // Judul & subjudul halaman (mengikuti desain; Admin memakai istilah menu Admin).
    $judulHalaman = $cfg['title'];
    $subjudul = [
        'pengguna' => 'Kelola akses pengguna sesuai peran dan status akun sekolah.',
        'guru' => 'Data pengajar dan identitas akademik sekolah, dalam satu daftar.',
        'siswa' => 'Kelola identitas, kelas, dan status siswa dengan mudah.',
        'kelas' => 'Atur rombongan belajar, ruang, dan wali kelas.',
        'mata_pelajaran' => 'Daftar mata pelajaran dan pengampu semester aktif.',
        'jadwal_pelajaran' => 'Susun jadwal yang selaras antara guru, kelas, dan jam pelajaran.',
        'tahun_ajaran' => 'Tetapkan periode akademik yang digunakan pada seluruh modul.',
        'agenda' => 'Pantau agenda pembelajaran yang diisi guru.',
        'ketidakhadiran_guru' => 'Catat guru yang berhalangan agar pembelajaran tetap berjalan.',
    ][$resource] ?? 'Kelola data ' . \Illuminate\Support\Str::lower($cfg['title']) . '.';

    if ($admin && isset($dataMaster[$resource])) {
        $judulHalaman = 'Data Master';
        $subjudul = 'Mengolah data Guru, Siswa, Kelas, dan Mata Pelajaran';
    } elseif ($admin && $resource === 'jadwal_pelajaran') {
        $judulHalaman = 'Penyesuaian Jadwal Pelajaran';
        $subjudul = 'Pastikan pembelajaran tetap berjalan saat guru berhalangan.';
    } elseif ($admin && $resource === 'agenda') {
        $judulHalaman = 'Pemantauan Agenda';
    } elseif ($admin && $resource === 'ketidakhadiran_guru') {
        $judulHalaman = 'Pemantauan Guru';
    }

    $labelTambah = [
        'pengguna' => 'akun', 'mata_pelajaran' => 'mapel', 'jadwal_pelajaran' => 'jadwal',
    ][$resource] ?? \Illuminate\Support\Str::lower($cfg['title']);

    $tombolBiru = 'inline-flex items-center justify-center gap-1.5 bg-[#0066FF] hover:bg-[#0052CC] text-white font-bold text-xs sm:text-[13px] px-7 py-3 rounded-xl transition';
    $tombolMuda = 'inline-flex items-center justify-center gap-1.5 bg-[#E9F2FD] hover:bg-blue-100 text-[#0066FF] font-bold text-xs sm:text-[13px] px-6 py-3 rounded-xl transition cursor-pointer';
    $dari = $rows->firstItem() ?? 0;
    $sampai = $rows->lastItem() ?? 0;
@endphp

@section('title', $judulHalaman)

@section('content')
    {{-- ==================== HEADER ==================== --}}
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="font-heading text-2xl sm:text-[28px] font-extrabold text-[#0F2A5C] tracking-tight">{{ $judulHalaman }}</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">{{ $subjudul }}</p>
        </div>

        @unless ($admin && isset($dataMaster[$resource]))
            <div class="flex flex-wrap items-center gap-2.5 self-start">
                @include('admin.crud.partials.aksi-header')
            </div>
        @endunless
    </div>

    {{-- ==================== TAB DATA MASTER (ADMIN) ==================== --}}
    @if ($admin && isset($dataMaster[$resource]))
        <div class="bg-white rounded-2xl shadow-2xs px-4 py-3 mb-5 flex flex-wrap items-center gap-1">
            @foreach ($dataMaster as $key => $label)
                <a href="{{ Panel::route('crud.index', $key) }}"
                   class="px-4 py-2 rounded-xl text-xs sm:text-[13px] font-bold transition {{ $resource === $key ? 'bg-[#EDF4FC] text-[#0066FF]' : 'text-[#0066FF] hover:bg-slate-50' }}">{{ $label }}</a>
            @endforeach
        </div>
    @endif

    {{-- ==================== RINGKASAN ==================== --}}
    @if (! ($admin && isset($dataMaster[$resource])))
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5">
            <div class="bg-[#E9F2FD] rounded-2xl px-5 py-4 text-xs font-semibold text-[#0066FF]">{{ number_format($stat['total'], 0, ',', '.') }} data</div>
            @isset($stat['aktif'])
                <div class="bg-[#E9F2FD] rounded-2xl px-5 py-4 text-xs font-semibold text-[#0066FF]">{{ number_format($stat['aktif'], 0, ',', '.') }} aktif</div>
                <div class="bg-[#E9F2FD] rounded-2xl px-5 py-4 text-xs font-semibold text-[#0066FF]">{{ number_format($stat['nonaktif'], 0, ',', '.') }} nonaktif</div>
            @endisset
        </div>
    @endif

    {{-- ==================== KARTU TABEL ==================== --}}
    <div class="bg-white rounded-2xl shadow-2xs p-4 sm:p-6">

        <form method="GET" class="flex flex-col lg:flex-row lg:items-center gap-3 mb-6">
            <div class="relative w-full lg:w-[340px]">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                </span>
                <input type="search" name="q" value="{{ $term }}" placeholder="Cari {{ \Illuminate\Support\Str::lower($cfg['title']) }}..."
                       class="w-full bg-[#F2F7FD] border border-transparent focus:border-[#0066FF] focus:bg-white rounded-xl pl-11 pr-4 py-3 text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none transition">
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="{{ $tombolMuda }}">Cari</button>
                @if ($term !== '')
                    <a href="{{ Panel::route('crud.index', $resource) }}" class="text-xs font-semibold text-slate-400 hover:text-slate-700">Reset</a>
                @endif
            </div>

            @if ($admin && isset($dataMaster[$resource]))
                <div class="flex flex-wrap items-center gap-2.5 lg:ml-auto">
                    @include('admin.crud.partials.aksi-header')
                </div>
            @else
                <p class="text-xs text-slate-400 lg:ml-auto">{{ $rows->count() }} dari {{ number_format($rows->total(), 0, ',', '.') }} data</p>
            @endif
        </form>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-left border-collapse">
                <thead>
                    <tr class="bg-[#F4F8FE] text-[10px] sm:text-[11px] font-bold tracking-wider text-slate-500 uppercase">
                        @foreach ($cfg['columns'] as $col)
                            <th class="py-3.5 px-4 {{ $loop->first ? 'rounded-l-xl' : '' }}">{{ $col['label'] }}</th>
                        @endforeach
                        <th class="py-3.5 px-4 text-center rounded-r-xl w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs sm:text-[13px] text-slate-600">
                    @forelse ($rows as $row)
                        <tr class="hover:bg-slate-50/60">
                            @foreach ($cfg['columns'] as $col)
                                <td class="py-4 px-4 {{ $loop->first ? 'font-bold text-[#0F2A5C]' : '' }}">{!! \App\Support\CrudFormatter::cell($row, $col) !!}</td>
                            @endforeach
                            <td class="py-4 px-4">
                                <div class="flex items-center justify-center gap-3 text-slate-900">
                                    <a href="{{ Panel::route('crud.show', [$resource, $row->getKey()]) }}" data-detail title="Lihat detail" aria-label="Lihat detail" class="hover:text-[#0066FF] transition">
                                        <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                    </a>
                                    @if ($canWrite)
                                        <a href="{{ Panel::route('crud.edit', [$resource, $row->getKey()]) }}" @if ($cfg['form_popup'] ?? true) data-form-popup @endif title="Ubah" aria-label="Ubah" class="hover:text-[#0066FF] transition">
                                            <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.12 2.12 0 0 1 3 3L12 15l-4 1 1-4z"/></svg>
                                        </a>
                                        <button type="button" title="Hapus" aria-label="Hapus" class="hover:text-red-600 transition cursor-pointer"
                                                onclick="bukaModalHapus('{{ Panel::route('crud.destroy', [$resource, $row->getKey()]) }}')">
                                            <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($cfg['columns']) + 1 }}" class="py-12 px-4 text-center text-xs text-slate-400">Belum ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <p class="text-xs text-slate-500">Menampilkan {{ $dari }}–{{ $sampai }} dari {{ number_format($rows->total(), 0, ',', '.') }} data</p>
            {{ $rows->links('pagination.admin') }}
        </div>
    </div>

    {{-- ==================== MODAL HAPUS ==================== --}}
    @if ($canWrite)
        <div id="modalHapus" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-[2px] p-4" onclick="if (event.target === this) tutupModalHapus()">
            <form id="formHapus" method="POST" class="relative w-full max-w-[400px] rounded-3xl bg-white p-7 shadow-2xl">
                @csrf @method('DELETE')
                <button type="button" onclick="tutupModalHapus()" aria-label="Tutup" class="absolute right-6 top-6 text-slate-400 hover:text-slate-700 cursor-pointer">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                </div>
                <h2 class="font-heading text-xl font-extrabold text-[#0F2A5C] mt-5">Hapus data ini?</h2>
                <p class="text-xs sm:text-[13px] leading-relaxed text-slate-500 mt-4 mb-8">
                    Data yang dipilih akan dihapus. Periksa kembali keterkaitan dengan jadwal, agenda, atau presensi.
                </p>
                <button type="submit" class="w-full rounded-xl bg-[#0066FF] hover:bg-[#0052CC] py-3.5 text-xs sm:text-[13px] font-bold text-white transition cursor-pointer">Ya, hapus data</button>
                <button type="button" onclick="tutupModalHapus()" class="mt-4 w-full text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer">Kembali</button>
            </form>
        </div>

        <script>
            function bukaModalHapus(url) {
                document.getElementById('formHapus').action = url;
                const m = document.getElementById('modalHapus');
                m.classList.remove('hidden');
                m.classList.add('flex');
            }
            function tutupModalHapus() {
                const m = document.getElementById('modalHapus');
                m.classList.add('hidden');
                m.classList.remove('flex');
            }
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape') tutupModalHapus(); });
        </script>
    @endif

    {{-- ==================== POP-UP DETAIL & EKSPOR ==================== --}}
    @include('admin.crud.partials.modal-detail')
    @if ($canWrite && ($cfg['form_popup'] ?? true))
        @include('admin.crud.partials.modal-form')
    @endif
    @if ($canExport)
        @include('admin.crud.partials.modal-ekspor')
    @endif

    {{-- ==================== POP-UP IMPOR ==================== --}}
    @if ($canImport)
        @include('admin.crud.partials.modal-impor')
        @if (request()->boolean('impor'))
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const tombol = document.querySelector('[data-impor]');
                    if (tombol) tombol.click();
                });
            </script>
        @endif
    @endif

    <script>
        document.addEventListener('click', function (e) {
            const menu = document.getElementById('menuEkspor');
            if (menu && menu.hasAttribute('open') && !menu.contains(e.target)) menu.removeAttribute('open');
        });
    </script>
@endsection
