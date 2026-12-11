<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>{{ $title }}</title>
<style>
    @page { margin: 28px 28px 44px 28px; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 8.5px; color: #1e293b; }
    .app { font-size: 8px; color: #64748b; text-transform: uppercase; letter-spacing: 1px; }
    h1 { font-size: 16px; margin: 2px 0 6px; color: #0f172a; }
    table.meta { width: 100%; margin-bottom: 10px; font-size: 8px; color: #475569; border-collapse: collapse; }
    table.meta td { padding: 1px 0; }
    table.meta td.k { width: 90px; color: #64748b; }
    table.data { width: 100%; border-collapse: collapse; }
    table.data thead { display: table-header-group; }
    table.data th { background: #1e3a8a; color: #ffffff; text-align: left; padding: 5px 6px; font-size: 8px; border: 1px solid #1e3a8a; }
    table.data td { padding: 4px 6px; border: 1px solid #cbd5e1; vertical-align: top; word-wrap: break-word; }
    table.data tr { page-break-inside: avoid; }
    table.data tr.alt td { background: #f1f5f9; }
    .no { width: 22px; text-align: center; }
    .empty { text-align: center; color: #64748b; padding: 14px; }
</style>
</head>
<body>
    <div class="app">{{ $appName }}</div>
    <h1>{{ $title }}</h1>

    <table class="meta">
        <tr><td class="k">Dicetak</td><td>: {{ $printedAt->format('d/m/Y H:i') }}</td></tr>
        @if ($user)
            <tr><td class="k">Oleh</td><td>: {{ $user }}</td></tr>
        @endif
        @if ($term !== '')
            <tr><td class="k">Filter pencarian</td><td>: {{ $term }}</td></tr>
        @endif
        <tr><td class="k">Jumlah data</td><td>: {{ number_format(count($lines), 0, ',', '.') }}</td></tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th class="no">#</th>
                @foreach ($headers as $h)
                    <th>{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($lines as $i => $line)
                <tr class="{{ $i % 2 ? 'alt' : '' }}">
                    <td class="no">{{ $i + 1 }}</td>
                    @foreach ($line as $cell)
                        <td>{{ $cell === '' || $cell === null ? '—' : $cell }}</td>
                    @endforeach
                </tr>
            @empty
                <tr><td class="empty" colspan="{{ count($headers) + 1 }}">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
