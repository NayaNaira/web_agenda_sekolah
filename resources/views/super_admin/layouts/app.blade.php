<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard Super Admin') — EduAgenda</title>

    {{-- Google Fonts: Plus Jakarta Sans (Judul) & Inter (Isi) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F4F7FB] font-sans text-slate-900 antialiased selection:bg-[#0047AB] selection:text-white">

    <div class="min-h-screen flex">

        {{-- Backdrop Gelap untuk Mobile Sidebar --}}
        <div
            id="sidebarBackdrop"
            onclick="toggleSidebar()"
            class="fixed inset-0 z-30 bg-slate-900/40 backdrop-blur-2xs hidden lg:hidden transition-opacity"
        ></div>

        {{-- Sidebar Super Admin --}}
        @include('super_admin.layouts.sidebar')

        {{-- Area Kanan: Navbar + Konten Utama --}}
        <div class="flex-1 flex flex-col min-w-0 lg:pl-64">

            {{-- Top Navbar --}}
            @include('super_admin.layouts.navbar')

            {{-- Konten Halaman --}}
            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-[1440px] w-full mx-auto">
                @yield('content')
            </main>

        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }
    </script>
    @stack('scripts')
</body>
</html>