@extends('layouts.app')

@section('title', 'Impor ' . $cfg['title'])

@section('content')
    @php
        use App\Support\Panel;

        $tombolSekunder = 'inline-flex items-center justify-center gap-1.5 bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs px-4 py-2.5 rounded-xl transition';
    @endphp

    {{-- ==================== HEADER ==================== --}}
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="font-heading text-2xl sm:text-[28px] font-extrabold text-[#0F2A5C] tracking-tight">
                Impor data Excel
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Unggah data {{ \Illuminate\Support\Str::lower($cfg['title']) }} secara massal dengan format yang konsisten.</p>
        </div>
        <a class="{{ $tombolSekunder }} self-start" href="{{ Panel::route('crud.index', $resource) }}">&larr; Kembali</a>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs sm:text-[13px] font-semibold text-red-700">
            @foreach ($errors->all() as $e) <div>{{ $e }}</div> @endforeach
        </div>
    @endif

    @if ($result)
        <div class="mb-5 rounded-xl border px-4 py-3 text-xs sm:text-[13px] font-semibold
            {{ $result['failed'] === 0 ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-red-200 bg-red-50 text-red-700' }}">
            Selesai memproses {{ $result['total'] }} baris:
            {{ $result['created'] }} data baru,
            {{ $result['updated'] }} diperbarui,
            {{ $result['failed'] }} gagal.
        </div>

        @if ($result['errors'])
            <div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-4 sm:p-6 mb-5">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#F8FAFC] text-[10px] sm:text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                                <th class="py-3 px-4 rounded-l-xl w-24">BARIS</th>
                                <th class="py-3 px-4 rounded-r-xl">MASALAH</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs sm:text-[13px] text-slate-700">
                            @foreach ($result['errors'] as [$baris, $pesan])
                                <tr>
                                    <td class="py-3 px-4 text-slate-400">{{ $baris }}</td>
                                    <td class="py-3 px-4">{{ $pesan }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($result['failed'] > count($result['errors']))
                    <p class="mt-3 text-[11px] text-slate-400">Hanya {{ count($result['errors']) }} masalah pertama yang ditampilkan.</p>
                @endif
                <p class="mt-3 text-xs text-slate-500">Baris yang gagal tidak disimpan. Perbaiki di berkas Anda, lalu unggah ulang.</p>
            </div>
        @endif
    @endif

    <div class="bg-white rounded-3xl shadow-2xs p-6 sm:p-8 max-w-[820px]">
        <h2 class="font-heading text-lg font-extrabold text-[#0F2A5C]">Unggah Data</h2>
        <p class="text-xs text-slate-500 mt-1 mb-6">Lengkapi informasi bertanda *</p>

        <form method="POST" action="{{ Panel::route('crud.import.store', $resource) }}" enctype="multipart/form-data">
            @csrf

            <label for="berkas" id="zonaBerkas"
                   class="flex flex-col items-center justify-center gap-2 rounded-3xl border-2 border-dashed border-[#BFD7F7] bg-[#F5F9FF] hover:bg-[#EDF4FC] px-6 py-12 text-center cursor-pointer transition">
                <span class="w-12 h-12 rounded-full bg-[#E1EDFC] text-[#0066FF] flex items-center justify-center">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>
                </span>
                <span id="namaBerkas" class="text-sm font-bold text-[#0F2A5C]">Pilih atau seret file Excel ke sini</span>
                <span class="text-[11px] text-slate-400">.xlsx / .csv &middot; Maksimal 5 MB</span>
                <input id="berkas" type="file" name="berkas" accept=".xlsx,.csv" required class="sr-only"
                       onchange="document.getElementById('namaBerkas').textContent = this.files[0] ? this.files[0].name : 'Pilih atau seret file Excel ke sini'">
            </label>

            <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
                <a href="{{ Panel::route('crud.template', $resource) }}"
                   class="sm:col-span-1 inline-flex items-center justify-center gap-2 bg-[#E9F2FD] hover:bg-blue-100 text-[#0066FF] font-bold text-xs sm:text-[13px] py-3.5 rounded-xl transition">
                    &darr; Unduh template Excel
                </a>
                <button type="submit"
                        class="sm:col-span-2 inline-flex items-center justify-center bg-[#0066FF] hover:bg-[#0052CC] text-white font-bold text-xs sm:text-[13px] py-3.5 rounded-xl transition cursor-pointer">
                    Import
                </button>
            </div>

            <p class="mt-4 text-[11px] text-slate-400">
                Template berisi kolom wajib dan contoh data. Tersedia juga
                <a class="font-semibold text-[#0066FF] hover:underline" href="{{ Panel::route('crud.template', ['resource' => $resource, 'format' => 'csv']) }}">template CSV</a>.
                Baris pertama berisi nama kolom; maksimal 2.000 baris per berkas. Tiap impor tercatat di Riwayat Impor/Ekspor.
            </p>
        </form>
    </div>

    <script>
        (function () {
            const zona = document.getElementById('zonaBerkas');
            const input = document.getElementById('berkas');
            ['dragenter', 'dragover'].forEach(e => zona.addEventListener(e, ev => { ev.preventDefault(); zona.classList.add('bg-[#EDF4FC]'); }));
            ['dragleave', 'drop'].forEach(e => zona.addEventListener(e, ev => { ev.preventDefault(); zona.classList.remove('bg-[#EDF4FC]'); }));
            zona.addEventListener('drop', ev => {
                if (ev.dataTransfer.files.length) { input.files = ev.dataTransfer.files; input.dispatchEvent(new Event('change')); }
            });
        })();
    </script>
@endsection
