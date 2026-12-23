@extends('layouts.master')

@section('title', 'Halaman Buku — PLUG IT')

@section('content')
<div class="mb-8 flex flex-wrap items-end justify-between gap-4">
    <div>
        <h1 class="font-display text-3xl font-bold text-plug-blue">Halaman Buku</h1>
        <p class="mt-1 text-plug-muted">Teks Informasi di sini tampil di aplikasi saat tombol Informasi ditekan.</p>
    </div>
    <a href="/plugit/cases/create" class="rounded-full bg-plug-red px-5 py-2.5 font-display font-semibold text-white shadow hover:brightness-110">+ Halaman Baru</a>
</div>

<div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($cases as $item)
        <article class="flex flex-col rounded-3xl border border-plug-line bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div class="flex flex-wrap items-center gap-1.5">
                    <span class="rounded-full bg-plug-navy px-3 py-1 font-display text-xs font-bold tracking-wide text-white">{{ $item->case_code }}</span>
                    @if ($item->page_number)
                        <span class="rounded-full bg-plug-cream px-2.5 py-1 font-display text-xs font-bold text-plug-ink">Hal. {{ $item->page_number }}</span>
                    @endif
                </div>
                <div class="flex flex-wrap justify-end gap-1.5">
                    @if (filled($item->info_text))
                        <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-bold text-emerald-800">Teks sudah ada</span>
                    @else
                        <span class="rounded-full bg-plug-yellow/40 px-2.5 py-0.5 text-xs font-bold text-plug-ink">Teks belum diisi</span>
                    @endif
                    @if ($item->is_active)
                        <span class="rounded-full bg-plug-blue-soft px-2.5 py-0.5 text-xs font-bold text-plug-blue">Aktif</span>
                    @else
                        <span class="rounded-full bg-zinc-200 px-2.5 py-0.5 text-xs font-bold text-zinc-600">Nonaktif</span>
                    @endif
                </div>
            </div>

            <h2 class="mt-4 font-display text-xl font-bold leading-snug">{{ $item->title }}</h2>

            <div class="mt-4 rounded-2xl bg-plug-blue-soft p-3">
                <p class="text-[11px] font-bold uppercase tracking-wider text-plug-blue">Marker Vuforia</p>
                <p class="truncate font-mono text-sm font-semibold">{{ $item->marker_name ?: 'Belum diisi' }}</p>
            </div>

            <p class="mt-3 text-sm text-plug-muted">
                {{ \Illuminate\Support\Str::limit($item->info_text ?: 'Teks informasi belum diisi.', 120) }}
            </p>

            <div class="mt-auto flex items-center justify-end gap-2 pt-5">
                <a href="/plugit/cases/{{ $item->id }}/edit" class="rounded-full border-2 border-plug-line px-4 py-1.5 text-sm font-bold hover:border-plug-blue hover:text-plug-blue">Edit</a>
                <form action="/plugit/cases/{{ $item->id }}" method="POST"
                      onsubmit="return confirm('Hapus halaman buku ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-full bg-plug-red-soft px-4 py-1.5 text-sm font-bold text-plug-red hover:bg-plug-red hover:text-white">Hapus</button>
                </form>
            </div>
        </article>
    @empty
        <div class="col-span-full rounded-3xl border-2 border-dashed border-plug-line bg-white p-10 text-center text-plug-muted">
            Belum ada halaman buku. Tambahkan halaman pertama.
        </div>
    @endforelse
</div>

<div class="mt-8">{{ $cases->links() }}</div>
@endsection
