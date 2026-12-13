@extends('layouts.master')

@section('content')
@include('pages.plugit._nav')

<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="card text-white bg-primary h-100">
            <div class="card-body">
                <h6 class="card-title">Total Pemain</h6>
                <h2 class="mb-0">{{ $stats['players'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card text-white bg-success h-100">
            <div class="card-body">
                <h6 class="card-title">Total Materi</h6>
                <h2 class="mb-0">{{ $stats['materials'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card text-white bg-info h-100">
            <div class="card-body">
                <h6 class="card-title">Total Kasus</h6>
                <h2 class="mb-0">{{ $stats['cases'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card text-white bg-dark h-100">
            <div class="card-body">
                <h6 class="card-title">Rekor Progres</h6>
                <h2 class="mb-0">{{ $stats['progress'] }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Progres Pemain Terbaru</span>
        <a href="/plugit/players" class="btn btn-sm btn-outline-primary">Lihat Semua & Kelola Pemain</a>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-striped table-bordered mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Pemain</th>
                    <th>Kasus</th>
                    <th>Ending Didapat</th>
                    <th>Waktu Main</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentProgress as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <strong>{{ $item->user?->name ?? '-' }}</strong>
                            <br><small class="text-muted">{{ '@' . ($item->user?->username ?? '-') }}</small>
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ $item->gameCase?->case_code ?? '-' }}</span>
                            {{ $item->gameCase?->title ?? '-' }}
                        </td>
                        <td><span class="badge bg-success">{{ $item->ending_achieved }}</span></td>
                        <td>{{ $item->played_at ? $item->played_at->format('d M Y H:i') : '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">Belum ada progres pemain yang dikirim dari game.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">Endpoint REST API Unity (Base URL: <code>{{ url('/api/plugit') }}</code>)</div>
    <div class="card-body">
        <ul class="mb-0">
            <li><code>POST /api/plugit/register</code> &amp; <code>POST /api/plugit/login</code> — Autentikasi pemain Unity</li>
            <li><code>GET /api/plugit/materials?category=belajar|kartu|tutorial</code> — Ambil materi teks &amp; gambar</li>
            <li><code>GET /api/plugit/cases</code> — Ambil daftar kasus aktif</li>
            <li><code>GET /api/plugit/progress</code> &amp; <code>POST /api/plugit/progress</code> — Simpan &amp; lihat progres pemain (Bearer Token)</li>
        </ul>
    </div>
</div>
@endsection
