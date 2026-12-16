{{-- Header untuk pengunjung yang belum login --}}
<header class="relative z-20 bg-plug-blue text-white shadow-md">
    <div class="flex items-center justify-between gap-4 px-4 py-3 sm:px-6">
        <a href="/plugit">
            <img src="{{ asset('images/plugit-logo.png') }}" alt="PLUG IT!" class="h-12 w-auto">
        </a>
        <a href="/plugit/login"
           class="rounded-full bg-white px-4 py-1.5 font-display text-base font-semibold text-plug-blue transition hover:bg-plug-yellow">
            Masuk Admin
        </a>
    </div>
</header>
