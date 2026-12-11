@extends('layouts.app')
@section('title', $cfg['title'])
@section('content')
    <div class="head">
        <h1>{{ $cfg['title'] }}</h1>
        <div>
            @if ($canExport)
                <details class="dropdown">
                    <summary class="btn">Ekspor ▾</summary>
                    <div class="dropdown-menu">
                        @foreach (['xlsx' => 'Excel (.xlsx)', 'csv' => 'CSV (.csv)', 'pdf' => 'PDF (.pdf)'] as $fmt => $label)
                            <a href="{{ route('admin.crud.export', array_filter(['resource' => $resource, 'q' => $term, 'format' => $fmt === 'xlsx' ? null : $fmt])) }}">{{ $label }}</a>
                        @endforeach
                    </div>
                </details>
                @if (isset($cfg['import']))
                    <a class="btn" href="{{ route('admin.crud.import', $resource) }}">Impor Excel</a>
                @endif
            @endif
            @if ($canWrite)
                <a class="btn primary" href="{{ route('admin.crud.create', $resource) }}">+ Tambah</a>
            @endif
        </div>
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
                @if ($canWrite) <th class="actions">Aksi</th> @endif
            </tr>
            </thead>
            <tbody>
            @forelse ($rows as $i => $row)
                <tr>
                    <td>{{ $rows->firstItem() + $i }}</td>
                    @foreach ($cfg['columns'] as $col)
                        <td>{!! \App\Support\CrudFormatter::cell($row, $col) !!}</td>
                    @endforeach
                    @if ($canWrite)
                    <td class="actions">
                        <a class="btn small" href="{{ route('admin.crud.edit', [$resource, $row->getKey()]) }}">Ubah</a>
                        <form method="POST" action="{{ route('admin.crud.destroy', [$resource, $row->getKey()]) }}"
                              onsubmit="return confirm('Hapus data ini?')">
                            @csrf @method('DELETE')
                            <button class="btn small danger" type="submit">Hapus</button>
                        </form>
                    </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="{{ count($cfg['columns']) + 2 }}" class="empty">Belum ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $rows->links('pagination.admin') }}

    <script>
        document.addEventListener('click', function (e) {
            document.querySelectorAll('details.dropdown[open]').forEach(function (d) {
                if (!d.contains(e.target)) d.removeAttribute('open');
            });
        });
    </script>
@endsection
