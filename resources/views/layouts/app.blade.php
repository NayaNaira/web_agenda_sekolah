<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') — E-Agenda Sekolah</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<div class="shell">
    <aside class="sidebar">
        <div class="brand">E-Agenda Sekolah</div>
        <nav>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
            @foreach (collect(\App\Support\CrudAccess::visible())->groupBy('group', true) as $group => $items)
                <div class="nav-group">{{ $group }}</div>
                @foreach ($items as $key => $item)
                    <a href="{{ route('admin.crud.index', $key) }}"
                       class="{{ request()->route('resource') === $key ? 'active' : '' }}">{{ $item['title'] }}</a>
                @endforeach
            @endforeach
        </nav>
        <div class="user">
            <div>{{ auth()->user()->nama_lengkap }}</div>
            <small>{{ auth()->user()->peran->pluck('nama_peran')->implode(', ') }}</small>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button type="submit" class="btn small">Keluar</button>
            </form>
        </div>
    </aside>

    <main class="content">
        @if (session('success')) <div class="alert success">{{ session('success') }}</div> @endif
        @if (session('error')) <div class="alert error">{{ session('error') }}</div> @endif
        @yield('content')
    </main>
</div>
</body>
</html>
