@extends('layouts.master')

@section('title', 'Materi Belajar — PLUG IT')

@section('content')
@include('pages.plugit._nav')

<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
    <div>
        <h1 class="font-display text-3xl font-bold text-plug-blue">Materi Belajar</h1>
        <p class="mt-1 text-plug-muted">Teks dan gambar edukasi yang tampil di dalam game.</p>
    </div>
    <a href="/plugit/materials/create" class="rounded-full bg-plug-red px-5 py-2.5 font-display font-semibold text-white shadow hover:brightness-110">+ Materi Baru</a>
</div>

<div class="mb-6 flex flex-wrap gap-2">
    <a href="/plugit/materials"
       class="rounded-full px-4 py-1.5 text-sm font-bold transition {{ $category === null ? 'bg-plug-ink text-white' : 'border border-plug-line bg-white hover:border-plug-blue' }}">Semua</a>
    @foreach ($categories as $key => $label)
        <a href="/plugit/materials?category={{ $key }}"
           class="rounded-full px-4 py-1.5 text-sm font-bold transition {{ $category === $key ? 'bg-plug-ink text-white' : 'border border-plug-line bg-white hover:border-plug-blue' }}">{{ $label }}</a>
    @endforeach
</div>

<div class="space-y-4">
    @forelse ($materials as $item)
        <article class="flex flex-col gap-4 rounded-3xl border border-plug-line bg-white p-4 shadow-sm sm:flex-row sm:items-center">
            <div class="h-20 w-full shrink-0 overflow-hidden rounded-2xl bg-plug-cream sm:w-28">
                @if ($item->image_url)
                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="h-full w-full object-cover">
                @else
                    <div class="grid h-full place-items-center text-xs font-bold text-plug-muted">Tanpa gambar</div>
                @endif
            </div>

            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-full bg-plug-blue-soft px-2.5 py-0.5 text-xs font-bold uppercase tracking-wide text-plug-blue">{{ $item->category }}</span>
                    @if ($item->is_active)
                        <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-bold text-emerald-800">Aktif</span>
                    @else
                        <span class="rounded-full bg-zinc-200 px-2.5 py-0.5 text-xs font-bold text-zinc-600">Nonaktif</span>
                    @endif
                    <span class="text-xs text-plug-muted">Urutan {{ $item->sort_order }}</span>
                </div>
                <h2 class="mt-1 truncate font-display text-lg font-bold">{{ $item->title }}</h2>
                <p class="text-sm text-plug-muted">{{ \Illuminate\Support\Str::limit($item->content, 110) }}</p>
            </div>

            <div class="flex gap-2">
                <a href="/plugit/materials/{{ $item->id }}/edit" class="rounded-full border-2 border-plug-line px-4 py-1.5 text-sm font-bold hover:border-plug-blue hover:text-plug-blue">Edit</a>
                <form action="/plugit/materials/{{ $item->id }}" method="POST" onsubmit="return confirm('Hapus materi ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-full bg-plug-red-soft px-4 py-1.5 text-sm font-bold text-plug-red hover:bg-plug-red hover:text-white">Hapus</button>
                </form>
            </div>
        </article>
    @empty
        <div class="rounded-3xl border-2 border-dashed border-plug-line bg-white p-10 text-center text-plug-muted">Belum ada materi.</div>
    @endforelse
</div>

<div class="mt-8">{{ $materials->links() }}</div>
@endsection
