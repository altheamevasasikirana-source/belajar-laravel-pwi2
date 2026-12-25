@extends('layouts.master')

@section('title', 'Riwayat Pemain — PLUG IT')

@section('content')
<div class="mb-6">
    <a href="/plugit/players" class="text-sm font-bold text-plug-blue hover:underline">← Kembali ke daftar pemain</a>
    <h1 class="mt-2 font-display text-3xl font-bold text-plug-blue">{{ $player->name }}</h1>
    <p class="text-plug-muted">{{ '@' . ($player->username ?? '-') }} · terdaftar {{ $player->created_at?->timezone('Asia/Jakarta')->format('d M Y') }}</p>
</div>

<div class="mb-8 grid grid-cols-2 gap-4">
    <div class="rounded-3xl bg-plug-blue p-5 text-white shadow-sm">
        <p class="text-sm font-bold opacity-90">Halaman Dibuka</p>
        <p class="mt-2 font-display text-4xl font-bold">{{ $scans->count() }}</p>
    </div>
    <div class="rounded-3xl bg-plug-red p-5 text-white shadow-sm">
        <p class="text-sm font-bold opacity-90">Terakhir di Halaman</p>
        <p class="mt-2 font-display text-4xl font-bold">{{ $terakhirHalaman ?? '-' }}</p>
    </div>
</div>

<section class="overflow-hidden rounded-3xl border border-plug-line bg-white shadow-sm">
    <div class="border-b border-plug-line px-6 py-4">
        <h2 class="font-display text-xl font-bold">Riwayat Scan</h2>
        <p class="text-sm text-plug-muted">Diurutkan dari nomor halaman terkecil. Satu baris per halaman.</p>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-plug-cream text-xs uppercase tracking-wider text-plug-muted">
                <tr>
                    <th class="px-4 py-3 font-bold md:px-6">Halaman</th>
                    <th class="px-4 py-3 font-bold md:px-6">Kode</th>
                    <th class="px-4 py-3 font-bold md:px-6">Judul</th>
                    <th class="hidden px-4 py-3 font-bold md:table-cell md:px-6">Pertama Dibuka</th>
                    <th class="px-4 py-3 font-bold md:px-6">Terakhir Dibuka</th>
                    <th class="px-4 py-3 font-bold md:px-6">Jumlah Scan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-plug-line">
                @forelse ($scans as $scan)
                    <tr>
                        <td class="px-4 py-3 font-display text-lg font-bold text-plug-blue md:px-6">{{ $scan->gameCase?->page_number ?? '-' }}</td>
                        <td class="px-4 py-3 md:px-6">
                            <span class="rounded-full bg-plug-navy px-2.5 py-0.5 font-display text-xs font-bold text-white">{{ $scan->gameCase?->case_code ?? '-' }}</span>
                        </td>
                        <td class="px-4 py-3 font-bold md:px-6">{{ $scan->gameCase?->title ?? '-' }}</td>
                        <td class="hidden whitespace-nowrap px-4 py-3 text-plug-muted md:table-cell md:px-6">{{ $scan->first_scanned_at?->timezone('Asia/Jakarta')->format('d M Y H:i') ?? '-' }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-plug-muted md:px-6">{{ $scan->last_scanned_at?->timezone('Asia/Jakarta')->format('d M Y H:i') ?? '-' }}</td>
                        <td class="px-4 py-3 md:px-6">{{ $scan->scan_count }}x</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-plug-muted">Pemain ini belum memindai halaman buku.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
