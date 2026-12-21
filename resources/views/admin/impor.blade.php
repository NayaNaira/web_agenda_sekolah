@extends('layouts.app')

@section('title', 'Impor Excel')

@include('partials.favicon')

@section('content')
    @php use App\Support\Panel; @endphp

    <div class="mb-6">
        <h1 class="font-heading text-2xl sm:text-[28px] font-extrabold text-[#0F2A5C] tracking-tight">Impor data Excel</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Unggah data sekolah secara massal dengan format yang konsisten.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <div class="lg:col-span-8 bg-white rounded-2xl shadow-2xs p-5 sm:p-6">
            <h2 class="font-heading text-base sm:text-lg font-extrabold text-[#0F2A5C] tracking-tight">Pilih jenis data</h2>
            <p class="text-xs text-slate-400 mt-0.5 mb-5">Unduh template, isi data, lalu unggah berkasnya.</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @forelse ($jenis as $j)
                    <div class="rounded-2xl bg-[#F5F9FF] p-5">
                        <p class="text-sm font-bold text-[#0F2A5C]">{{ $j['title'] }}</p>
                        <p class="text-[11px] text-slate-400 mt-1.5 leading-relaxed">Kolom: {{ $j['kolom'] }}</p>
                        <div class="mt-4 flex flex-wrap gap-2">
                            <button type="button" data-impor
                                    data-judul="{{ $j['title'] }}"
                                    data-periksa-url="{{ Panel::route('crud.import.periksa', $j['key']) }}"
                                    data-simpan-url="{{ Panel::route('crud.import.store', $j['key']) }}"
                                    data-template-url="{{ Panel::route('crud.template', $j['key']) }}"
                                    data-daftar-url="{{ Panel::route('crud.index', $j['key']) }}"
                                    data-maks="{{ $j['maks'] }}"
                                    class="inline-flex items-center justify-center bg-[#0066FF] hover:bg-[#0052CC] text-white font-bold text-xs px-5 py-2.5 rounded-xl transition cursor-pointer">Unggah</button>
                            <a href="{{ Panel::route('crud.template', $j['key']) }}"
                               class="inline-flex items-center justify-center bg-[#E9F2FD] hover:bg-blue-100 text-[#0066FF] font-bold text-xs px-5 py-2.5 rounded-xl transition">&darr; Template</a>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">Belum ada jenis data yang dapat diimpor untuk peran Anda.</p>
                @endforelse
            </div>
        </div>

        <div class="lg:col-span-4 bg-white rounded-2xl shadow-2xs p-5 sm:p-6">
            <h2 class="font-heading text-base sm:text-lg font-extrabold text-[#0F2A5C] tracking-tight">Ringkasan</h2>
            <ol class="mt-4 space-y-4 text-xs text-slate-500">
                <li><span class="font-bold text-[#0F2A5C]">1. Siapkan data</span><br>Gunakan template sesuai jenis data.</li>
                <li><span class="font-bold text-[#0F2A5C]">2. Impor dan periksa</span><br>Sistem memeriksa kolom, duplikasi, dan format data.</li>
                <li><span class="font-bold text-[#0F2A5C]">3. Tinjau hasil</span><br>Baris yang bermasalah ditampilkan agar dapat diperbaiki lalu diunggah ulang.</li>
            </ol>

            @if ($riwayat->isNotEmpty())
                <h3 class="mt-7 mb-2 text-[10px] font-bold tracking-wider text-slate-400 uppercase">Impor terakhir</h3>
                @foreach ($riwayat as $r)
                    <div class="py-2.5 {{ ! $loop->first ? 'border-t border-slate-100' : '' }}">
                        <p class="text-xs font-bold text-[#0F2A5C]">{{ $r->nama_modul }} &middot; {{ $r->status }}</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">{{ $r->pengguna?->nama_lengkap }} &middot; {{ $r->created_at?->locale('id')->translatedFormat('d M Y, H.i') }}</p>
                    </div>
                @endforeach
            @endif
        </div>
    </div>

    {{-- Pop-up impor: dibuka oleh tombol "Unggah" pada tiap jenis data. --}}
    @if ($jenis->isNotEmpty())
        @include('admin.crud.partials.modal-impor')
    @endif
@endsection
