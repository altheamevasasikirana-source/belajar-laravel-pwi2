@extends('layouts.master')

@section('content')
@include('pages.plugit._nav')

<form action="/plugit/players" method="GET" class="row g-2 mb-3">
    <div class="col-md-5">
        <input type="text" name="q" class="form-control" value="{{ $search }}"
            placeholder="Cari nama pemain, username, kasus, atau ending...">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-primary">Cari</button>
        @if ($search !== '')
            <a href="/plugit/players" class="btn btn-outline-secondary">Reset</a>
        @endif
    </div>
</form>

<div class="card mb-4">
    <div class="card-header">
        <strong>Tabel Progres Pemain</strong> (Kasus yang Dimainkan &amp; Ending yang Didapat)
    </div>
    <div class="card-body table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pemain</th>
                    <th>Username</th>
                    <th>Kode Kasus</th>
                    <th>Nama Kasus</th>
                    <th>Ending Didapat</th>
                    <th>Catatan</th>
                    <th>Waktu Main</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($progressList as $item)
                    <tr>
                        <td>{{ ($progressList->perPage() * ($progressList->currentPage() - 1)) + $loop->iteration }}</td>
                        <td>{{ $item->user?->name ?? '-' }}</td>
                        <td><code>{{ $item->user?->username ?? '-' }}</code></td>
                        <td><span class="badge bg-secondary">{{ $item->gameCase?->case_code ?? '-' }}</span></td>
                        <td>{{ $item->gameCase?->title ?? '-' }}</td>
                        <td><span class="badge bg-success">{{ $item->ending_achieved }}</span></td>
                        <td>{{ $item->notes ?: '-' }}</td>
                        <td>{{ $item->played_at ? $item->played_at->format('d M Y H:i') : '-' }}</td>
                        <td>
                            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                data-bs-target="#hapusProgres{{ $item->id }}">
                                Hapus Progres
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted">Belum ada data progres pemain.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        {{ $progressList->links('pagination::bootstrap-5') }}
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        <strong>Daftar Akun Pemain</strong> (Hapus Data Pemain Tertentu)
    </div>
    <div class="card-body table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Kasus Selesai</th>
                    <th>Terdaftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($players as $player)
                    <tr>
                        <td>{{ ($players->perPage() * ($players->currentPage() - 1)) + $loop->iteration }}</td>
                        <td>{{ $player->name }}</td>
                        <td><code>{{ $player->username ?? '-' }}</code></td>
                        <td>{{ $player->email ?? '-' }}</td>
                        <td><span class="badge bg-info text-dark">{{ $player->progress_count }} kasus</span></td>
                        <td>{{ $player->created_at?->format('d M Y') }}</td>
                        <td>
                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                data-bs-target="#hapusPemain{{ $player->id }}">
                                Hapus Pemain
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada akun pemain terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        {{ $players->links('pagination::bootstrap-5') }}
    </div>
</div>

@foreach ($progressList as $item)
<div class="modal fade" id="hapusProgres{{ $item->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="/plugit/progress/{{ $item->id }}" method="POST" class="modal-content">
            @csrf
            @method('DELETE')
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus Progres</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Hapus progres kasus <strong>{{ $item->gameCase?->title }}</strong> milik pemain <strong>{{ $item->user?->name }}</strong>?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Hapus</button>
            </div>
        </form>
    </div>
</div>
@endforeach

@foreach ($players as $player)
<div class="modal fade" id="hapusPemain{{ $player->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="/plugit/players/{{ $player->id }}" method="POST" class="modal-content">
            @csrf
            @method('DELETE')
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus Pemain</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus akun pemain <strong>{{ $player->name }}</strong> ({{ $player->username }}) beserta seluruh progresnya?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Hapus Pemain</button>
            </div>
        </form>
    </div>
</div>
@endforeach
@endsection
