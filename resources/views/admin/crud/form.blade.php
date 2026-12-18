@extends('layouts.app')
@section('title', ($model->exists ? 'Ubah ' : 'Tambah ') . $cfg['title'])
@section('content')
    @php
        use App\Support\Panel;

        $inputKelas = 'w-full bg-white border border-slate-200 focus:border-[#0066FF] rounded-2xl px-4 py-3.5 text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none transition';
        $labelTambah = ['pengguna' => 'akun', 'mata_pelajaran' => 'mapel', 'jadwal_pelajaran' => 'jadwal'][$resource] ?? \Illuminate\Support\Str::lower($cfg['title']);
    @endphp

    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="font-heading text-2xl sm:text-[28px] font-extrabold text-[#0F2A5C] tracking-tight">
                {{ $model->exists ? 'Ubah' : 'Tambah' }} {{ $labelTambah }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Lengkapi informasi bertanda *</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs sm:text-[13px] font-semibold text-red-700">
            Periksa kembali isian yang ditandai.
        </div>
    @endif

    <form method="POST" class="bg-white rounded-3xl shadow-2xs p-6 sm:p-8 max-w-[820px]"
          action="{{ $model->exists
              ? Panel::route('crud.update', [$resource, $model->getKey()])
              : Panel::route('crud.store', $resource) }}"
          @if ($hasFile) enctype="multipart/form-data" @endif>
        @csrf
        @if ($model->exists) @method('PUT') @endif

        <h2 class="font-heading text-lg font-extrabold text-[#0F2A5C] mb-6">Informasi {{ \Illuminate\Support\Str::lower($labelTambah) }}</h2>

        @include('admin.crud.partials.form-fields')

        <div class="flex items-start gap-3 rounded-2xl bg-[#EAF3FE] px-5 py-4 text-xs text-[#0066FF] mt-2 mb-8">
            <svg class="w-4 h-4 mt-0.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            <span>Data digunakan pada agenda, jadwal, dan laporan periode aktif.</span>
        </div>

        <div class="grid grid-cols-3 gap-4">
            <a href="{{ Panel::route('crud.index', $resource) }}"
               class="col-span-1 inline-flex items-center justify-center bg-[#E9F2FD] hover:bg-blue-100 text-[#0066FF] font-bold text-xs sm:text-[13px] py-3.5 rounded-xl transition">Batal</a>
            <button type="submit"
                    class="col-span-2 inline-flex items-center justify-center bg-[#0066FF] hover:bg-[#0052CC] text-white font-bold text-xs sm:text-[13px] py-3.5 rounded-xl transition cursor-pointer">Simpan data</button>
        </div>
    </form>
@endsection
