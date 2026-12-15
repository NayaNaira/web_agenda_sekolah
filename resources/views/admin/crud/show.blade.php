@extends('layouts.app')
@section('title', 'Detail ' . $cfg['title'])
@section('content')
    @php
        use App\Support\Panel;

        $labelTambah = ['pengguna' => 'akun', 'mata_pelajaran' => 'mapel', 'jadwal_pelajaran' => 'jadwal'][$resource] ?? \Illuminate\Support\Str::lower($cfg['title']);
    @endphp

    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="font-heading text-2xl sm:text-[28px] font-extrabold text-[#0F2A5C] tracking-tight">Detail {{ $labelTambah }}</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Informasi lengkap data {{ \Illuminate\Support\Str::lower($cfg['title']) }}.</p>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-2xs p-6 sm:p-8 max-w-[820px]">
        <h2 class="font-heading text-lg font-extrabold text-[#0F2A5C] mb-6">Informasi {{ \Illuminate\Support\Str::lower($labelTambah) }}</h2>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6">
            @foreach ($details as $d)
                <div class="mb-5 {{ ! empty($d['wide']) ? 'sm:col-span-2' : '' }}">
                    <dt class="block text-xs font-bold text-[#0F2A5C] mb-2.5">{{ $d['label'] }}</dt>
                    <dd class="w-full bg-[#F5F9FF] rounded-2xl px-4 py-3.5 text-xs sm:text-sm text-slate-700 break-words">{!! $d['html'] !!}</dd>
                </div>
            @endforeach
        </dl>

        <div class="grid grid-cols-3 gap-4 mt-3">
            <a href="{{ Panel::route('crud.index', $resource) }}"
               class="{{ $canWrite ? 'col-span-1' : 'col-span-3' }} inline-flex items-center justify-center bg-[#E9F2FD] hover:bg-blue-100 text-[#0066FF] font-bold text-xs sm:text-[13px] py-3.5 rounded-xl transition">Kembali</a>
            @if ($canWrite)
                <a href="{{ Panel::route('crud.edit', [$resource, $model->getKey()]) }}"
                   class="col-span-2 inline-flex items-center justify-center bg-[#0066FF] hover:bg-[#0052CC] text-white font-bold text-xs sm:text-[13px] py-3.5 rounded-xl transition">Ubah data</a>
            @endif
        </div>
    </div>
@endsection
