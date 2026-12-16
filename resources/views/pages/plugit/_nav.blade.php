{{-- Tab di dalam menu Buku --}}
<div class="mb-6 inline-flex rounded-full border border-plug-line bg-white p-1 font-display shadow-sm">
    <a href="/plugit/cases"
       class="rounded-full px-5 py-2 text-sm font-semibold transition {{ request()->is('plugit/cases*') ? 'bg-plug-blue text-white' : 'text-plug-ink/70 hover:text-plug-blue' }}">
        Halaman &amp; Marker
    </a>
    <a href="/plugit/materials"
       class="rounded-full px-5 py-2 text-sm font-semibold transition {{ request()->is('plugit/materials*') ? 'bg-plug-blue text-white' : 'text-plug-ink/70 hover:text-plug-blue' }}">
        Materi Belajar
    </a>
</div>
