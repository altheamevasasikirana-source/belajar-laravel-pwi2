@extends('layouts.master')

@section('content')
@include('pages.plugit._nav')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Manajemen Kasus Buku AR &amp; Informasi 3D</h5>
    <a href="/plugit/cases/create" class="btn btn-primary btn-sm">+ Tambah Kasus</a>
</div>

<div class="card mb-4">
    <div class="card-header">
        <strong>Daftar Kasus Buku AR</strong> (Terhubung ke Button Informasi 3D di Unity)
    </div>
    <div class="card-body table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Kasus</th>
                    <th>Marker Buku</th>
                    <th>Judul &amp; Objek 3D</th>
                    <th>Teks Button Informasi (3D)</th>
                    <th>Dimainkan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($cases as $item)
                    <tr>
                        <td>{{ ($cases->perPage() * ($cases->currentPage() - 1)) + $loop->iteration }}</td>
                        <td><span class="badge bg-secondary">{{ $item->case_code }}</span></td>
                        <td><code>{{ $item->marker_name ?: '-' }}</code></td>
                        <td>
                            <strong>{{ $item->title }}</strong>
                            @if ($item->object_3d_name)
                                <br><small class="text-primary">3D: {{ $item->object_3d_name }}</small>
                            @endif
                        </td>
                        <td>{{ \Illuminate\Support\Str::limit($item->info_text ?: ($item->description ?: '-'), 100) }}</td>
                        <td>{{ $item->progress_count }} pemain</td>
                        <td>
                            @if ($item->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-nowrap">
                            <a href="/plugit/cases/{{ $item->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
                            <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                data-bs-target="#hapusKasus{{ $item->id }}">
                                Hapus
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Belum ada data kasus.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        {{ $cases->links('pagination::bootstrap-5') }}
    </div>
</div>

@foreach ($cases as $item)
<div class="modal fade" id="hapusKasus{{ $item->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="/plugit/cases/{{ $item->id }}" method="POST" class="modal-content">
            @csrf
            @method('DELETE')
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus Kasus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus kasus <strong>{{ $item->title }}</strong> ({{ $item->case_code }})? Semua progres pemain pada kasus ini juga akan terhapus.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Hapus</button>
            </div>
        </form>
    </div>
</div>
@endforeach
@endsection
