@extends('layouts.master')

@section('content')
@include('pages.plugit._nav')

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div class="btn-group" role="group" aria-label="Filter Tab Materi">
        <a href="/plugit/materials" class="btn btn-sm {{ $category === null ? 'btn-dark' : 'btn-outline-dark' }}">Semua Tab</a>
        @foreach ($categories as $key => $label)
            <a href="/plugit/materials?category={{ $key }}"
               class="btn btn-sm {{ $category === $key ? 'btn-dark' : 'btn-outline-dark' }}">
                Tab {{ $label }}
            </a>
        @endforeach
    </div>
    <a href="/plugit/materials/create" class="btn btn-primary btn-sm">+ Tambah Materi</a>
</div>

<div class="card mb-4">
    <div class="card-header">
        <strong>Daftar Materi</strong> (Tab Belajar, Kartu, Tutorial)
    </div>
    <div class="card-body table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tab</th>
                    <th>Judul</th>
                    <th>Isi Teks</th>
                    <th>Gambar</th>
                    <th>Urutan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($materials as $item)
                    <tr>
                        <td>{{ ($materials->perPage() * ($materials->currentPage() - 1)) + $loop->iteration }}</td>
                        <td><span class="badge bg-primary text-uppercase">{{ $item->category }}</span></td>
                        <td><strong>{{ $item->title }}</strong></td>
                        <td>{{ \Illuminate\Support\Str::limit($item->content, 100) }}</td>
                        <td>
                            @if ($item->image_url)
                                <img src="{{ $item->image_url }}" alt="{{ $item->title }}" style="max-height: 60px; max-width: 100px; object-fit: cover;" class="rounded border">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>{{ $item->sort_order }}</td>
                        <td>
                            @if ($item->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-nowrap">
                            <a href="/plugit/materials/{{ $item->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
                            <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                data-bs-target="#hapusMateri{{ $item->id }}">
                                Hapus
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Belum ada data materi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        {{ $materials->links('pagination::bootstrap-5') }}
    </div>
</div>

@foreach ($materials as $item)
<div class="modal fade" id="hapusMateri{{ $item->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="/plugit/materials/{{ $item->id }}" method="POST" class="modal-content">
            @csrf
            @method('DELETE')
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus Materi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus materi <strong>{{ $item->title }}</strong> (Tab {{ $item->category }})?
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
