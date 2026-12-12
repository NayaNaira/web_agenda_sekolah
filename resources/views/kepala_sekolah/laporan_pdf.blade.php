<!DOCTYPE html>
<html lang="id">
<head>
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
                <tr><td>{{ $x['target'] }}</td><td>{{ $x['hadir'] }}</td><td>{{ $x['izin'] }}</td><td>{{ $x['sakit'] }}</td><td>{{ $x['alpa'] }}</td><td>{{ $x['persentase'] }}</td></tr>
            @empty
                <tr><td colspan="6">Tidak ada data pada rentang ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
