@extends('layouts.master')

@section('title', 'Dashboard — PLUG IT')

@section('content')
<div class="mb-8 flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="text-sm font-bold uppercase tracking-widest text-plug-red">Selamat datang, {{ auth()->user()->name }}</p>
        <h1 class="font-display text-4xl font-bold text-plug-blue">Dashboard</h1>
    </div>
    <a href="/plugit/cases/create" class="rounded-full bg-plug-red px-5 py-2.5 font-display font-semibold text-white shadow hover:brightness-110">+ Halaman Buku</a>
</div>

@php
    $tiles = [
        ['label' => 'Halaman Buku', 'value' => $stats['total'], 'bg' => 'bg-plug-blue', 'text' => 'text-white'],
        ['label' => 'Aktif di Game', 'value' => $stats['aktif'], 'bg' => 'bg-plug-navy', 'text' => 'text-white'],
        ['label' => 'Teks Informasi Terisi', 'value' => $stats['ada_teks'], 'bg' => 'bg-emerald-600', 'text' => 'text-white'],
        ['label' => 'Teks Belum Diisi', 'value' => $stats['belum_teks'], 'bg' => 'bg-plug-yellow', 'text' => 'text-plug-ink'],
    ];
@endphp

<div class="grid grid-cols-2 gap-4 xl:grid-cols-4">
    @foreach ($tiles as $tile)
        <div class="rounded-3xl p-5 shadow-sm {{ $tile['bg'] }} {{ $tile['text'] }}">
            <p class="text-sm font-bold opacity-90">{{ $tile['label'] }}</p>
            <p class="mt-2 font-display text-4xl font-bold">{{ $tile['value'] }}</p>
        </div>
    @endforeach
</div>

<section class="mt-10 overflow-hidden rounded-3xl border border-plug-line bg-white shadow-sm">
    <div class="flex items-center justify-between gap-4 border-b border-plug-line px-6 py-4">
        <h2 class="font-display text-xl font-bold">Daftar Halaman Buku</h2>
        <a href="/plugit/cases" class="font-semibold text-plug-blue hover:underline">Kelola</a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-plug-cream text-xs uppercase tracking-wider text-plug-muted">
                <tr>
                    <th class="px-4 py-3 font-bold md:px-6">Hal.</th>
                    <th class="px-4 py-3 font-bold md:px-6">Kode</th>
                    <th class="px-4 py-3 font-bold md:px-6">Judul</th>
                    <th class="px-4 py-3 font-bold md:px-6">Marker</th>
                    <th class="px-4 py-3 font-bold md:px-6">Teks Informasi</th>
                    <th class="px-4 py-3 font-bold md:px-6">Status</th>
                    <th class="px-4 py-3 font-bold md:px-6">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-plug-line">
                @forelse ($pages as $item)
                    <tr>
                        <td class="px-4 py-3 font-display text-base font-bold text-plug-blue md:px-6">{{ $item->page_number ?? '-' }}</td>
                        <td class="px-4 py-3 md:px-6">
                            <span class="rounded-full bg-plug-navy px-2.5 py-0.5 font-display text-xs font-bold text-white">{{ $item->case_code }}</span>
                        </td>
                        <td class="px-4 py-3 font-bold md:px-6">{{ $item->title }}</td>
                        <td class="px-4 py-3 font-mono text-xs text-plug-muted md:px-6">{{ $item->marker_name ?: '-' }}</td>
                        <td class="px-4 py-3 md:px-6">
                            @if (filled($item->info_text))
                                <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-800">Sudah ada</span>
                            @else
                                <span class="rounded-full bg-plug-yellow/30 px-3 py-1 text-xs font-bold text-plug-ink">Belum diisi</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 md:px-6">
                            @if ($item->is_active)
                                <span class="text-xs font-bold text-emerald-700">Aktif</span>
                            @else
                                <span class="text-xs font-bold text-plug-muted">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 md:px-6">
                            <a href="/plugit/cases/{{ $item->id }}/edit" class="font-semibold text-plug-blue hover:underline">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-plug-muted">Belum ada halaman buku.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
