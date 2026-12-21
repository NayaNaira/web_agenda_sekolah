<!DOCTYPE html>
<html lang="id">
<head>

@include('partials.favicon')

    <meta charset="utf-8">
    <title>{{ $judul }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #0f172a; margin: 24px; }
        h1 { font-size: 16px; margin: 0 0 14px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
        th { background: #f1f5f9; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body @if ($cetak) onload="window.print()" @endif>
    <h1>{{ $judul }}</h1>
    <table>
        <thead><tr>@foreach ($kepala as $k)<th>{{ $k }}</th>@endforeach</tr></thead>
        <tbody>
            @forelse ($rows as $x)
                <tr>@foreach ($keys as $k)<td>{{ $x[$k] }}</td>@endforeach</tr>
            @empty
                <tr><td colspan="{{ count($kepala) }}">Tidak ada data pada rentang ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>