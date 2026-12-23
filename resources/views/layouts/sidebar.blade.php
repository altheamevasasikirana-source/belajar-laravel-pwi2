@php
    $menu = [
        [
            'label' => 'Dashboard',
            'href' => '/plugit',
            'active' => request()->is('plugit'),
            'icon' => 'M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z',
        ],
        [
            'label' => 'Halaman Buku',
            'href' => '/plugit/cases',
            'active' => request()->is('plugit/cases*'),
            'icon' => 'M12 6.25v13.5M12 6.25C10.8 5.4 9.2 5 7.5 5S4.2 5.4 3 6.25v13.5C4.2 18.9 5.8 18.5 7.5 18.5s3.3.4 4.5 1.25m0-13.5C13.2 5.4 14.8 5 16.5 5s3.3.4 4.5 1.25v13.5c-1.2-.85-2.8-1.25-4.5-1.25s-3.3.4-4.5 1.25',
        ],
        [
            'label' => 'Pemain',
            'href' => '/plugit/players',
            'active' => request()->is('plugit/players*'),
            'icon' => 'M16 19v-1a4 4 0 00-4-4H6a4 4 0 00-4 4v1M9 11a4 4 0 100-8 4 4 0 000 8zm8-5a3 3 0 010 6',
        ],
        [
            'label' => 'Pengaturan Akun',
            'href' => '/plugit/akun',
            'active' => request()->is('plugit/akun*'),
            'icon' => 'M12 12a4 4 0 100-8 4 4 0 000 8zm-7 8a7 7 0 0114 0',
        ],
    ];
@endphp

<aside id="sidebar"
       class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-plug-navy text-white transition-transform duration-200 md:sticky md:top-0 md:h-screen md:translate-x-0">
    <div class="px-6 pb-4 pt-6">
        <a href="/plugit" class="inline-block">
            <img src="{{ asset('images/plugit-logo.png') }}" alt="PLUG IT!" class="h-12 w-auto">
        </a>
    </div>

    <p class="px-6 pb-2 pt-4 text-xs font-bold uppercase tracking-widest text-white/50">Menu</p>

    <nav class="flex-1 space-y-1 px-3">
        @foreach ($menu as $item)
            <a href="{{ $item['href'] }}"
               class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-display text-base transition {{ $item['active'] ? 'bg-plug-blue text-white shadow' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                </svg>
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>

    <div class="p-4">
        <form action="/plugit/logout" method="POST">
            @csrf
            <button type="submit"
                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-plug-red px-3 py-2.5 font-display font-semibold text-white transition hover:brightness-110">
                Keluar
            </button>
        </form>
    </div>
</aside>

<div id="sidebarOverlay" class="fixed inset-0 z-30 hidden bg-black/40 md:hidden"></div>
