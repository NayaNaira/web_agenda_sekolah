@extends('layouts.app')

@section('title', 'Laporan & ekspor')

@include('partials.favicon')

@section('content')
    @php
        use App\Support\Panel;

        $input = 'w-full bg-[#F2F7FD] border border-transparent focus:border-[#0066FF] focus:bg-white rounded-xl px-4 py-3 text-xs sm:text-sm text-slate-700 focus:outline-none transition';
        $label = 'block text-xs font-bold text-[#0F2A5C] mb-2';
        $kueri = ['jenis' => $f['jenis'], 'target' => $f['target'], 'dari' => $f['dari']->toDateString(), 'sampai' => $f['sampai']->toDateString()];
        $namaTarget = $f['target'] === ''
            ? ($f['jenis'] === 'guru' ? 'Seluruh guru' : 'Seluruh kelas')
            : ($f['jenis'] === 'guru' ? ($guruList[$f['target']] ?? '') : ($kelasList[$f['target']] ?? ''));
    @endphp

    <div class="mb-6">
        <h1 class="font-heading text-2xl sm:text-[28px] font-extrabold text-[#0F2A5C] tracking-tight">Laporan &amp; ekspor</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Susun rekap sesuai kelas, guru, dan rentang tanggal yang Anda perlukan.</p>
    </div>

    {{-- ==================== FILTER ==================== --}}
    <form method="GET" action="{{ Panel::route('laporan') }}" class="bg-white rounded-2xl shadow-2xs p-5 sm:p-6 mb-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="{{ $label }}" for="jenis">Jenis laporan</label>
                <select id="jenis" name="jenis" class="{{ $input }}" onchange="this.form.target.value=''; this.form.submit()">
                    <option value="kelas" @selected($f['jenis'] === 'kelas')>Rekap per kelas</option>
                    <option value="guru" @selected($f['jenis'] === 'guru')>Rekap per guru</option>
                </select>
            </div>
            <div>
                <label class="{{ $label }}" for="target">Kelas / guru</label>
                <select id="target" name="target" class="{{ $input }}">
                    <option value="">{{ $f['jenis'] === 'guru' ? 'Seluruh guru' : 'Seluruh kelas' }}</option>
                    @foreach (($f['jenis'] === 'guru' ? $guruList : $kelasList) as $id => $nama)
                        <option value="{{ $id }}" @selected((string) $id === $f['target'])>{{ $nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="{{ $label }}" for="dari">Tanggal mulai</label>
                <input id="dari" type="date" name="dari" value="{{ $f['dari']->toDateString() }}" class="{{ $input }}">
            </div>
            <div>
                <label class="{{ $label }}" for="sampai">Tanggal akhir</label>
                <input id="sampai" type="date" name="sampai" value="{{ $f['sampai']->toDateString() }}" class="{{ $input }}">
            </div>
        </div>

        <div class="mt-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <p class="text-xs text-slate-400">
                @if ($periode) Periode aktif: {{ $periode->nama_tahun_ajaran }} &middot; {{ $periode->semester }} @endif
            </p>
            <button type="submit" class="inline-flex items-center justify-center bg-[#0066FF] hover:bg-[#0052CC] text-white font-bold text-xs sm:text-[13px] px-8 py-3.5 rounded-xl transition cursor-pointer">Tampilkan rekap</button>
        </div>
    </form>

    {{-- ==================== PRATINJAU ==================== --}}
    <div class="bg-white rounded-2xl shadow-2xs p-5 sm:p-6">
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-5">
            <div>
                <h2 class="font-heading text-base sm:text-lg font-extrabold text-[#0F2A5C] tracking-tight">Pratinjau {{ \Illuminate\Support\Str::lower($judul) }}</h2>
                <p class="text-xs text-slate-400 mt-0.5">{{ $labelRentang }} &middot; {{ $namaTarget }}</p>
            </div>
            <div class="flex items-center gap-2.5">
                <a href="{{ Panel::route('laporan.unduh', $kueri + ['format' => 'pdf']) }}"
                   class="inline-flex items-center justify-center bg-[#E9F2FD] hover:bg-blue-100 text-[#0066FF] font-bold text-xs sm:text-[13px] px-6 py-3 rounded-xl transition">&darr; PDF</a>
                <a href="{{ Panel::route('laporan.unduh', $kueri + ['format' => 'xlsx']) }}"
                   class="inline-flex items-center justify-center bg-[#0066FF] hover:bg-[#0052CC] text-white font-bold text-xs sm:text-[13px] px-6 py-3 rounded-xl transition">&darr; Excel</a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[560px] text-left border-collapse">
                <thead>
                    <tr class="bg-[#F4F8FE] text-[10px] sm:text-[11px] font-bold tracking-wider text-slate-500 uppercase">
                        @foreach ($headers as $h)
                            <th class="py-3.5 px-4 {{ $loop->first ? 'rounded-l-xl' : '' }} {{ $loop->last ? 'rounded-r-xl' : '' }}">{{ $h }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs sm:text-[13px] text-slate-600">
                    @forelse ($rows as $r)
                        <tr>
                            @foreach (array_values($r) as $c)
                                <td class="py-4 px-4 {{ $loop->first ? 'font-bold text-[#0F2A5C]' : '' }}">{{ $c }}</td>
                            @endforeach
                        </tr>
                    @empty
                        <tr><td colspan="{{ count($headers) }}" class="py-12 text-center text-xs text-slate-400">Belum ada catatan kehadiran pada rentang ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-5 flex items-start gap-3 rounded-2xl bg-[#EAF3FE] px-5 py-4 text-xs text-[#0066FF]">
            <svg class="w-4 h-4 mt-0.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            <span>Rekap periode dihitung dari seluruh catatan kehadiran pada rentang tanggal terpilih.</span>
        </div>
    </div>
@endsection
