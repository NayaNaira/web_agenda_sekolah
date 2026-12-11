@extends('layouts.app')
@section('title', 'Impor ' . $cfg['title'])
@section('content')
    <div class="head">
        <h1>Impor Excel / CSV — {{ $cfg['title'] }}</h1>
        <a class="btn" href="{{ route('admin.crud.index', $resource) }}">Kembali</a>
    </div>

    @if ($errors->any())
        <div class="alert error">
            @foreach ($errors->all() as $e) <div>{{ $e }}</div> @endforeach
        </div>
    @endif

    @if ($result)
        <div class="alert {{ $result['failed'] === 0 ? 'success' : 'error' }}">
            Selesai memproses {{ $result['total'] }} baris:
            {{ $result['created'] }} data baru,
            {{ $result['updated'] }} diperbarui,
            {{ $result['failed'] }} gagal.
        </div>

        @if ($result['errors'])
            <div class="table-wrap">
                <table>
                    <thead><tr><th style="width:90px">Baris</th><th>Masalah</th></tr></thead>
                    <tbody>
                    @foreach ($result['errors'] as [$baris, $pesan])
                        <tr><td>{{ $baris }}</td><td>{{ $pesan }}</td></tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            @if ($result['failed'] > count($result['errors']))
                <p><small>Hanya {{ count($result['errors']) }} masalah pertama yang ditampilkan.</small></p>
            @endif
            <p>Baris yang gagal tidak disimpan. Perbaiki di berkas Anda, lalu unggah ulang.</p>
        @endif
    @endif

    <h2>1. Unduh template</h2>
    <p>
        Gunakan template agar nama kolom sesuai. Template Excel memiliki sheet <strong>Petunjuk</strong> yang menjelaskan isi tiap kolom.
        <a class="btn" href="{{ route('admin.crud.template', $resource) }}">Template Excel (.xlsx)</a>
        <a class="btn" href="{{ route('admin.crud.template', ['resource' => $resource, 'format' => 'csv']) }}">Template CSV (.csv)</a>
    </p>

    <h2>2. Unggah berkas yang sudah diisi</h2>
    <form method="POST" action="{{ route('admin.crud.import.store', $resource) }}" enctype="multipart/form-data">
        @csrf
        <p><input type="file" name="berkas" accept=".xlsx,.csv" required></p>
        <p><button class="btn primary" type="submit">Impor sekarang</button></p>
    </form>

    <p><small>Format .xlsx atau .csv (pemisah titik koma, koma, atau tab; baris pertama berisi nama kolom). Maksimal 2.000 baris dan 5 MB per berkas. Tiap impor tercatat di menu Riwayat Impor/Ekspor.</small></p>
@endsection
