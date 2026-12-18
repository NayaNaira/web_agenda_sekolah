{{-- Tombol aksi di header daftar data: Ekspor, Import, Tambah. Variabel dari view induk. --}}
@if ($canExport)
    {{-- Membuka pop-up ekspor (admin.crud.partials.modal-ekspor). --}}
    <button type="button" data-ekspor
            data-judul="{{ $cfg['title'] }}"
            data-url="{{ \App\Support\Panel::route('crud.export', $resource) }}"
            data-q="{{ $term }}"
            class="{{ $tombolMuda }} cursor-pointer">Ekspor</button>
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
    <a class="{{ $tombolBiru }}" href="{{ \App\Support\Panel::route('crud.create', $resource) }}"
       @if ($cfg['form_popup'] ?? true) data-form-popup @endif>+ Tambah {{ $labelTambah }}</a>
@endif
