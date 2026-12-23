<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=2">
    <title>@yield('title', 'PLUG IT — Panel Admin')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $isAdmin = auth()->check() && auth()->user()->isAdmin();
@endphp
<body class="relative flex min-h-screen flex-col overflow-x-hidden bg-plug-cream font-body text-plug-ink antialiased">
    {{-- Hiasan lembut seperti ornamen di sampul buku --}}
    <div aria-hidden="true" class="pointer-events-none fixed -left-28 top-40 h-72 w-72 rounded-full bg-plug-blue-soft"></div>
    <div aria-hidden="true" class="pointer-events-none fixed -right-24 bottom-16 h-80 w-80 rounded-full bg-plug-red-soft"></div>

    @if ($isAdmin)
        <div class="relative z-10 flex flex-1">
            @include('layouts.sidebar')

            <div class="flex min-w-0 flex-1 flex-col">
                @include('layouts.topbar')

                <main class="flex-1 px-4 py-6 sm:px-8">
                    @include('layouts.flash')
                    @yield('content')
                </main>

                @include('layouts.footer')
            </div>
        </div>

        {{-- Buka/tutup sidebar di HP --}}
        <script>
            (function () {
                var sidebar = document.getElementById('sidebar');
                var overlay = document.getElementById('sidebarOverlay');

                function toggle(open) {
                    sidebar.classList.toggle('-translate-x-full', !open);
                    overlay.classList.toggle('hidden', !open);
                }

                document.querySelectorAll('[data-toggle-sidebar]').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        toggle(sidebar.classList.contains('-translate-x-full'));
                    });
                });
                overlay.addEventListener('click', function () { toggle(false); });
            })();
        </script>
    @else
        @include('layouts.navbar')

        <main class="relative z-10 mx-auto w-full max-w-6xl flex-1 px-4 py-8 sm:px-6">
            @include('layouts.flash')
            @yield('content')
        </main>

        @include('layouts.footer')
    @endif
</body>
</html>
