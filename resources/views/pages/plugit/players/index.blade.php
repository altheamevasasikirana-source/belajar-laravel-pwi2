@extends('layouts.master')

@section('title', 'Pemain — PLUG IT')

@section('content')
<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
    <div>
        <h1 class="font-display text-3xl font-bold text-plug-blue">Pemain</h1>
        <p class="mt-1 text-plug-muted">Pantau progres bermain dan kelola akun pemain.</p>
    </div>
</div>

<form action="/plugit/players" method="GET" class="mb-8 flex flex-wrap gap-3">
    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, username, halaman, atau ending..."
           class="min-w-0 flex-1 rounded-full border-2 border-plug-line bg-white px-5 py-2.5 focus:border-plug-blue focus:outline-none focus:ring-4 focus:ring-plug-blue/15">
    <button type="submit" class="rounded-full bg-plug-blue px-6 py-2.5 font-display font-semibold text-white shadow hover:brightness-110">Cari</button>
    @if ($search !== '')
        <a href="/plugit/players" class="rounded-full border-2 border-plug-line px-6 py-2.5 font-display font-semibold hover:border-plug-blue">Reset</a>
    @endif
</form>

{{-- Tabel progres --}}
<section class="mb-10 overflow-hidden rounded-3xl border border-plug-line bg-white shadow-sm">
    <div class="border-b border-plug-line px-6 py-4">
        <h2 class="font-display text-xl font-bold">Progres Bermain</h2>
        <p class="text-sm text-plug-muted">Halaman yang dimainkan dan ending yang didapat.</p>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-plug-cream text-xs uppercase tracking-wider text-plug-muted">
                <tr>
                    <th class="px-4 py-3 md:px-6 font-bold">Pemain</th>
                    <th class="px-4 py-3 md:px-6 font-bold">Halaman</th>
                    <th class="px-4 py-3 md:px-6 font-bold">Ending</th>
                    <th class="hidden px-4 py-3 md:table-cell md:px-6 font-bold">Catatan</th>
                    <th class="hidden px-4 py-3 md:table-cell md:px-6 font-bold">Waktu Main</th>
                    <th class="px-4 py-3 md:px-6 font-bold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-plug-line">
                @forelse ($progressList as $item)
                    <tr>
                        <td class="px-4 py-3 md:px-6">
                            <p class="font-bold">{{ $item->user?->name ?? '-' }}</p>
                            <p class="text-xs text-plug-muted">{{ '@' . ($item->user?->username ?? '-') }}</p>
                        </td>
                        <td class="px-4 py-3 md:px-6">
                            <span class="rounded-full bg-plug-navy px-2.5 py-0.5 font-display text-xs font-bold text-white">{{ $item->gameCase?->case_code ?? '-' }}</span>
                            <span class="ml-1">{{ $item->gameCase?->title ?? '-' }}</span>
                        </td>
                        <td class="px-4 py-3 md:px-6">
                            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-800">{{ $item->ending_achieved }}</span>
                        </td>
                        <td class="hidden px-4 py-3 md:table-cell md:px-6 text-plug-muted">{{ $item->notes ?: '-' }}</td>
                        <td class="hidden whitespace-nowrap px-4 py-3 md:table-cell md:px-6 text-plug-muted">{{ $item->played_at ? $item->played_at->format('d M Y H:i') : '-' }}</td>
                        <td class="px-4 py-3 md:px-6">
                            <form action="/plugit/progress/{{ $item->id }}" method="POST"
                                  onsubmit="return confirm('Hapus progres bermain ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-full bg-plug-red-soft px-3 py-1 text-xs font-bold text-plug-red hover:bg-plug-red hover:text-white">Hapus Progres</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-plug-muted">Belum ada data progres pemain.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-plug-line px-6 py-4">{{ $progressList->links() }}</div>
</section>

{{-- Daftar akun --}}
<section class="overflow-hidden rounded-3xl border border-plug-line bg-white shadow-sm">
    <div class="border-b border-plug-line px-6 py-4">
        <h2 class="font-display text-xl font-bold">Akun Pemain</h2>
        <p class="text-sm text-plug-muted">Hapus akun pemain beserta seluruh progresnya.</p>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-plug-cream text-xs uppercase tracking-wider text-plug-muted">
                <tr>
                    <th class="px-4 py-3 md:px-6 font-bold">Nama</th>
                    <th class="px-4 py-3 md:px-6 font-bold">Username</th>
                    <th class="hidden px-4 py-3 md:table-cell md:px-6 font-bold">Email</th>
                    <th class="px-4 py-3 md:px-6 font-bold">Halaman Selesai</th>
                    <th class="hidden px-4 py-3 md:table-cell md:px-6 font-bold">Terdaftar</th>
                    <th class="px-4 py-3 md:px-6 font-bold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-plug-line">
                @forelse ($players as $player)
                    <tr>
                        <td class="px-4 py-3 md:px-6 font-bold">{{ $player->name }}</td>
                        <td class="px-4 py-3 md:px-6 text-plug-muted">{{ $player->username ?? '-' }}</td>
                        <td class="hidden px-4 py-3 md:table-cell md:px-6 text-plug-muted">{{ $player->email ?? '-' }}</td>
                        <td class="px-4 py-3 md:px-6">
                            @php $terakhir = $player->scans->map(fn ($s) => $s->gameCase?->page_number)->filter()->max(); @endphp
                            <span class="rounded-full bg-plug-blue-soft px-3 py-1 text-xs font-bold text-plug-blue">{{ $player->scans->count() }} halaman dibuka</span>
                            <p class="mt-1 text-xs text-plug-muted">Terakhir di halaman: <strong class="text-plug-ink">{{ $terakhir ?? '-' }}</strong></p>
                        </td>
                        <td class="hidden whitespace-nowrap px-4 py-3 md:table-cell md:px-6 text-plug-muted">{{ $player->created_at?->format('d M Y') }}</td>
                        <td class="px-4 py-3 md:px-6">
                            <a href="/plugit/players/{{ $player->id }}/riwayat" class="mr-2 rounded-full border-2 border-plug-line px-3 py-1 text-xs font-bold hover:border-plug-blue hover:text-plug-blue">Riwayat</a>
                            <form action="/plugit/players/{{ $player->id }}" method="POST"
                                  onsubmit="return confirm('Hapus akun pemain ini beserta seluruh progresnya?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-full bg-plug-red px-3 py-1 text-xs font-bold text-white hover:brightness-110">Hapus Pemain</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-plug-muted">Belum ada akun pemain terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-plug-line px-6 py-4">{{ $players->links() }}</div>
</section>
@endsection
