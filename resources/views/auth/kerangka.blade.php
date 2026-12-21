<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — E-Agenda Sekolah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#EDF4FC] font-sans text-slate-900 antialiased flex items-center justify-center p-4">
    <div class="w-full max-w-[440px] rounded-3xl bg-white p-7 sm:p-9 shadow-xl shadow-blue-900/5">
        <div class="flex items-center gap-3 mb-7">
            <div class="text-[#0047AB] shrink-0">
                <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
            </div>
            <div>
                <span class="block font-heading text-lg font-extrabold tracking-tight leading-none">E-Agenda</span>
                <span class="block text-[10px] font-semibold tracking-wider text-slate-500 uppercase mt-1">SMK INOVASI MANDIRI</span>
            </div>
        </div>

        @if (session('status'))
            <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold leading-relaxed text-emerald-700">{{ session('status') }}</div>
        @endif

        @yield('isi')

        <p class="text-center text-xs text-slate-400 mt-7">
            <a href="{{ route('login') }}" class="font-semibold text-[#0047AB] hover:underline">&larr; Kembali ke halaman masuk</a>
        </p>
    </div>
</body>
</html>
