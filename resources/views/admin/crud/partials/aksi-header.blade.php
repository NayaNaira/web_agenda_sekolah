{{-- Tombol aksi di header daftar data: Ekspor, Import, Tambah. Variabel dari view induk. --}}
@if ($canExport)
    <details class="relative" id="menuEkspor">
        <summary class="{{ $tombolMuda }} list-none [&::-webkit-details-marker]:hidden">
            <span>Ekspor</span>
            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="currentColor"><path d="M7 10l5 5 5-5z"/></svg>
        </summary>
        <div class="absolute right-0 top-[calc(100%+6px)] z-20 min-w-40 overflow-hidden rounded-xl border border-slate-200/80 bg-white shadow-lg">
            @foreach (['xlsx' => 'Excel (.xlsx)', 'csv' => 'CSV (.csv)', 'pdf' => 'PDF (.pdf)'] as $fmt => $label)
                <a href="{{ \App\Support\Panel::route('crud.export', array_filter(['resource' => $resource, 'q' => $term, 'format' => $fmt === 'xlsx' ? null : $fmt])) }}"
                   class="block px-4 py-2.5 text-xs font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900">{{ $label }}</a>
            @endforeach
        </div>
    </details>
@endif

@if ($canImport)
    {{-- Membuka pop-up impor (admin.crud.partials.modal-impor). --}}
    <button type="button" data-impor
            data-judul="{{ $cfg['title'] }}"
            data-periksa-url="{{ \App\Support\Panel::route('crud.import.periksa', $resource) }}"
            data-simpan-url="{{ \App\Support\Panel::route('crud.import.store', $resource) }}"
            data-template-url="{{ \App\Support\Panel::route('crud.template', $resource) }}"
            data-daftar-url="{{ \App\Support\Panel::route('crud.index', $resource) }}"
            data-maks="{{ \App\Support\ExcelImport::maxRowsFor($cfg) }}"
            class="{{ $tombolBiru }} cursor-pointer">Import</button>
@endif

@if ($canWrite)
    <a class="{{ $tombolBiru }}" href="{{ \App\Support\Panel::route('crud.create', $resource) }}">+ Tambah {{ $labelTambah }}</a>
@endif
