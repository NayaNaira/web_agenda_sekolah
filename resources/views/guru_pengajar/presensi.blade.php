@extends('guru_pengajar.layouts.app')

@section('title', 'Presensi Siswa')

@include('partials.favicon')

@section('content')
@php
    $field = 'bg-white border border-slate-200/90 focus:border-[#0066FF] rounded-xl px-3.5 py-2.5 text-xs sm:text-sm text-slate-600 font-medium focus:outline-none transition';
    $pill = 'bg-[#EDF4FC] hover:bg-blue-100/70 text-[#0052CC] font-semibold text-xs sm:text-sm rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#0066FF]/40 cursor-pointer transition';
    $warna = ['Hadir' => 'text-[#10B981]', 'Izin' => 'text-[#0066FF]', 'Sakit' => 'text-[#D97706]', 'Alpa' => 'text-[#EF4444]', 'Alpha' => 'text-[#EF4444]'];
    // Setelah berhasil disimpan, form tidak ditampilkan lagi walau URL masih memuat ?edit=
    $tampilModal = $dipilih && ! session('sukses');
    $urlTutup = route('guru.presensi', request()->except('edit'));
@endphp

<div class="mb-5">
    <h1 class="font-heading text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">Presensi siswa</h1>
    <p class="text-xs sm:text-sm text-slate-500 mt-1">Lihat dan perbaiki presensi yang diisi perwakilan kelas.</p>
</div>

@if (session('sukses'))
    <div role="status" class="mb-4 rounded-xl bg-[#ECFDF5] text-[#10B981] text-xs sm:text-sm font-bold px-5 py-3.5">{{ session('sukses') }}</div>
@endif
@if ($errors->any() && ! $tampilModal)
    <div role="alert" class="mb-4 rounded-xl bg-[#FEF2F2] text-[#EF4444] text-xs sm:text-sm font-bold px-5 py-3.5">{{ $errors->first() }}</div>
@endif

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    @foreach ([$sesi->total().' pertemuan', count($daftarKelas).' kelas', 'Semester ganjil'] as $ringkas)
        <div class="bg-[#EDF4FC]/85 rounded-xl px-5 py-3.5">
            <p class="text-xs sm:text-[13px] font-bold text-[#0066FF]">{{ $ringkas }}</p>
        </div>
    @endforeach
</div>

<div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-4 sm:p-6">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 mb-5">
        <form method="GET" action="{{ route('guru.presensi') }}" class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-3">
            <select name="kelas" aria-label="Filter kelas" onchange="this.form.submit()" class="{{ $pill }}">
                <option value="">Semua kelas</option>
                @foreach ($daftarKelas as $k)
                    <option value="{{ $k->id_kelas }}" @selected(($filter['kelas'] ?? '') == $k->id_kelas)>{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
            <label class="flex items-center gap-2 text-xs text-slate-400">Dari
                <input type="date" name="dari" value="{{ $filter['dari'] ?? '' }}" class="{{ $field }} flex-1">
            </label>
            <label class="flex items-center gap-2 text-xs text-slate-400">Sampai
                <input type="date" name="sampai" value="{{ $filter['sampai'] ?? '' }}" class="{{ $field }} flex-1">
            </label>
            <button class="{{ $pill }}">Terapkan</button>
            <a href="{{ route('guru.presensi') }}" class="text-xs font-semibold text-slate-400 hover:text-slate-600 text-center">Reset</a>
        </form>
        <p class="text-xs text-slate-400 self-end lg:self-auto">{{ $sesi->count() }} dari {{ $sesi->total() }} data</p>
    </div>

    <div class="overflow-x-auto min-h-[380px]">
        <table class="w-full min-w-[760px] text-left border-collapse">
            <thead>
                <tr class="bg-[#F8FAFC] text-[10px] sm:text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                    <th class="py-3.5 px-4 rounded-l-xl">Tanggal</th>
                    <th class="py-3.5 px-4">Kelas</th>
                    <th class="py-3.5 px-4">Mata pelajaran</th>
                    <th class="py-3.5 px-4">Jam</th>
                    @foreach ($opsiStatus as $o) <th class="py-3.5 px-3 text-center">{{ $o }}</th> @endforeach
                    <th class="py-3.5 px-4 text-center rounded-r-xl">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs sm:text-[13px]">
            @forelse ($sesi as $a)
                @php $jumlah = $a->presensiSiswa->countBy('status'); @endphp
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="py-4 px-4 font-bold text-slate-800 whitespace-nowrap">{{ $a->tanggal->locale('id')->translatedFormat('d M Y') }}</td>
                    <td class="py-4 px-4 text-slate-500 whitespace-nowrap">{{ $a->jadwal?->kelas?->nama_kelas }}</td>
                    <td class="py-4 px-4 text-slate-500">{{ $a->jadwal?->mapel?->nama_mapel }}</td>
                    <td class="py-4 px-4 text-slate-500 whitespace-nowrap">{{ $a->jadwal?->jam_ke_mulai }}–{{ $a->jadwal?->jam_ke_selesai }}</td>
                    @foreach ($opsiStatus as $o)
                        <td class="py-4 px-3 text-center font-bold {{ $warna[$o] ?? 'text-slate-600' }}">{{ $jumlah->get($o, 0) }}</td>
                    @endforeach
                    <td class="py-4 px-4 text-center">
                        <a href="{{ route('guru.presensi', ['edit' => $a->id_agenda] + request()->query()) }}"
                           title="Edit presensi" aria-label="Edit presensi"
                           class="inline-flex p-1.5 rounded-lg text-slate-700 hover:text-[#0066FF] hover:bg-blue-50 transition">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                            </svg>
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ 5 + count($opsiStatus) }}" class="py-10 text-center text-xs text-slate-400">Belum ada pertemuan. Isi agenda terlebih dahulu.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @php
        $sesi->appends(request()->except(['edit', $sesi->getPageName()]));
        $kini = $sesi->currentPage();
        $akhir = $sesi->lastPage();
        $kotak = 'w-8 h-8 rounded-lg flex items-center justify-center text-xs font-semibold transition';
        $biasa = $kotak.' bg-[#F4F7FB] text-[#0052CC] hover:bg-blue-100/70';
        $mati = $kotak.' bg-[#F4F7FB] text-slate-300 cursor-not-allowed';
    @endphp
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-5 mt-2">
        <p class="text-xs text-slate-400">Menampilkan {{ $sesi->firstItem() ?? 0 }}–{{ $sesi->lastItem() ?? 0 }} dari {{ $sesi->total() }} data</p>
        <nav aria-label="Halaman" class="flex items-center gap-1.5 self-end sm:self-auto">
            @if ($sesi->onFirstPage())
                <span class="{{ $mati }}">&lsaquo;</span>
            @else
                <a href="{{ $sesi->previousPageUrl() }}" aria-label="Halaman sebelumnya" class="{{ $biasa }}">&lsaquo;</a>
            @endif

            @foreach ($sesi->getUrlRange(max(1, $kini - 2), min($akhir, $kini + 2)) as $hal => $url)
                @if ($hal == $kini)
                    <span aria-current="page" class="{{ $kotak }} bg-[#0066FF] text-white shadow-2xs">{{ $hal }}</span>
                @else
                    <a href="{{ $url }}" class="{{ $biasa }}">{{ $hal }}</a>
                @endif
            @endforeach

            @if ($sesi->hasMorePages())
                <a href="{{ $sesi->nextPageUrl() }}" aria-label="Halaman berikutnya" class="{{ $biasa }}">&rsaquo;</a>
            @else
                <span class="{{ $mati }}">&rsaquo;</span>
            @endif
        </nav>
    </div>
</div>

<p class="text-[11px] text-slate-400 mt-4">Data tahun ajaran 2026/2027 &middot; Semester Ganjil</p>

@if ($tampilModal)
<div id="modalPresensi" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4">
    <form id="formPresensi" method="POST"
          action="{{ route('guru.presensi.simpan', ['id' => $dipilih->id_agenda] + request()->except('edit')) }}"
          class="bg-white rounded-2xl w-full max-w-[680px] max-h-[90vh] flex flex-col p-6 sm:p-8 shadow-2xl border border-slate-100">
        @csrf
        <h2 class="font-heading text-lg sm:text-xl font-extrabold text-[#0F172A] tracking-tight">Edit presensi</h2>
        <p class="text-xs text-slate-400 mt-1 mb-4">
            {{ $dipilih->jadwal->kelas?->nama_kelas }} &middot; {{ $dipilih->jadwal->mapel?->nama_mapel }} &middot;
            {{ $dipilih->tanggal->locale('id')->translatedFormat('d F Y') }}
        </p>
        @if ($errors->any())
            <p role="alert" class="mb-3 rounded-xl bg-[#FEF2F2] text-[#EF4444] text-xs font-bold px-4 py-3">{{ $errors->first() }}</p>
        @endif

        <div class="overflow-y-auto min-h-0 flex-1 space-y-2">
            @forelse ($siswa as $s)
                @php $p = $presensi->get($s->id_siswa); @endphp
                <div class="bg-[#F8FAFC] rounded-xl p-3 grid grid-cols-1 sm:grid-cols-[1fr_130px_1fr] sm:items-center gap-2">
                    <div>
                        <p class="text-xs sm:text-sm font-bold text-slate-800">{{ $s->nama_siswa }}</p>
                        <p class="text-[11px] text-slate-400">{{ $s->nis }}</p>
                    </div>
                    <select name="presensi[{{ $s->id_siswa }}][status]" aria-label="Status {{ $s->nama_siswa }}" class="{{ $field }}">
                        @unless ($p) <option value="">Belum diisi</option> @endunless
                        @foreach ($opsiStatus as $o)
                            <option @selected(old("presensi.$s->id_siswa.status", $p?->status) === $o)>{{ $o }}</option>
                        @endforeach
                    </select>
                    <input name="presensi[{{ $s->id_siswa }}][keterangan]" maxlength="500" placeholder="Keterangan"
                           aria-label="Keterangan {{ $s->nama_siswa }}" class="{{ $field }} w-full"
                           value="{{ old("presensi.$s->id_siswa.keterangan", $p?->keterangan) }}">
                </div>
            @empty
                <p class="py-8 text-center text-xs text-slate-400">Belum ada siswa di kelas ini.</p>
            @endforelse
        </div>

        <div class="flex justify-end gap-2.5 pt-5">
            <a href="{{ $urlTutup }}" class="{{ $pill }}">Batal</a>
            <button id="btnSimpan" class="bg-[#0066FF] hover:bg-[#0052CC] disabled:opacity-60 text-white font-semibold text-xs sm:text-sm rounded-xl px-6 py-2.5 cursor-pointer transition">Simpan perubahan</button>
        </div>
    </form>
</div>
@endif

<script>
    @if (session('sukses'))
        // Buang ?edit= dari URL agar refresh tidak membuka form lagi
        const url = new URL(window.location.href);
        url.searchParams.delete('edit');
        history.replaceState(null, '', url);
    @endif

    @if ($tampilModal)
        const tutup = () => window.location.href = @json($urlTutup);
        document.addEventListener('keydown', e => { if (e.key === 'Escape') tutup(); });
        document.getElementById('modalPresensi').addEventListener('click', e => {
            if (e.target.id === 'modalPresensi') tutup();
        });
        document.getElementById('formPresensi').addEventListener('submit', () => {
            document.getElementById('btnSimpan').disabled = true;
        });
    @endif
</script>
@endsection
