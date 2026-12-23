@php
    $pageName = match (true) {
        request()->is('plugit/cases*') => 'Halaman Buku',
        request()->is('plugit/materials*') => 'Materi Belajar',
        request()->is('plugit/players*') => 'Pemain',
        request()->is('plugit/akun*') => 'Pengaturan Akun',
        default => 'Dashboard',
    };
@endphp

<header class="sticky top-0 z-20 flex items-center justify-between gap-4 border-b border-plug-line bg-white px-4 py-3 sm:px-8">
    <div class="flex items-center gap-3">
        <button type="button" data-toggle-sidebar
                class="grid h-10 w-10 place-items-center rounded-xl border border-plug-line text-plug-ink md:hidden"
                aria-label="Buka menu">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
        <h2 class="font-display text-xl font-bold text-plug-blue">{{ $pageName }}</h2>
    </div>

    <div class="flex items-center gap-4">
        <span class="hidden text-sm text-plug-muted sm:inline">Hi, <strong class="text-plug-ink">{{ auth()->user()->name }}</strong></span>
        <img src="{{ asset('images/lunalta-logo.png') }}" alt="Lunalta" class="h-7 w-auto">
    </div>
</header>
