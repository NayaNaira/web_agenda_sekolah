@extends('layouts.app')
@section('title', $cfg['title'])
@section('content')
    <div class="head">
        <h1>{{ $cfg['title'] }}</h1>
        <a class="btn primary" href="{{ route('admin.crud.create', $resource) }}">+ Tambah</a>
    </div>

    <form method="GET" class="search">
        <input type="search" name="q" value="{{ $term }}" placeholder="Cari…">
        <button class="btn" type="submit">Cari</button>
        @if ($term !== '') <a href="{{ route('admin.crud.index', $resource) }}">Reset</a> @endif
    </form>

    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>#</th>
                @foreach ($cfg['columns'] as $col) <th>{{ $col['label'] }}</th> @endforeach
                <th class="actions">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($rows as $i => $row)
                <tr>
                    <td>{{ $rows->firstItem() + $i }}</td>
                    @foreach ($cfg['columns'] as $col)
                        <td>{!! \App\Support\CrudFormatter::cell($row, $col) !!}</td>
                    @endforeach
                    <td class="actions">
                        <a class="btn small" href="{{ route('admin.crud.edit', [$resource, $row->getKey()]) }}">Ubah</a>
                        <form method="POST" action="{{ route('admin.crud.destroy', [$resource, $row->getKey()]) }}"
                              onsubmit="return confirm('Hapus data ini?')">
                            @csrf @method('DELETE')
                            <button class="btn small danger" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ count($cfg['columns']) + 2 }}" class="empty">Belum ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $rows->links('pagination.admin') }}
@endsection
