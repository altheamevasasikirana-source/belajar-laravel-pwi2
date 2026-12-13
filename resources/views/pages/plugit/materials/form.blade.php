@extends('layouts.master')

@section('content')
@include('pages.plugit._nav')

<div class="card mb-4">
    <div class="card-header">
        <strong>{{ $isEdit ? 'Edit Materi' : 'Tambah Materi Baru' }}</strong>
    </div>
    <div class="card-body">
        <form action="{{ $isEdit ? '/plugit/materials/' . $material->id : '/plugit/materials' }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="category" class="form-label">Tab Materi</label>
                    <select name="category" id="category" class="form-select @error('category') is-invalid @enderror" required>
                        @foreach ($categories as $key => $label)
                            <option value="{{ $key }}" {{ old('category', $material->category) === $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('category')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3">
                    <label for="sort_order" class="form-label">Urutan Tampil</label>
                    <input type="number" name="sort_order" id="sort_order" min="0"
                        class="form-control @error('sort_order') is-invalid @enderror"
                        value="{{ old('sort_order', $material->sort_order ?? 0) }}">
                    @error('sort_order')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <div class="form-check mb-2">
                        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active"
                            {{ old('is_active', $material->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Tampilkan di Game (Aktif)</label>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="title" class="form-label">Judul Materi</label>
                <input type="text" name="title" id="title"
                    class="form-control @error('title') is-invalid @enderror"
                    value="{{ old('title', $material->title) }}" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="content" class="form-label">Isi Teks Materi</label>
                <textarea name="content" id="content" rows="5"
                    class="form-control @error('content') is-invalid @enderror" required>{{ old('content', $material->content) }}</textarea>
                @error('content')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="image_file" class="form-label">Upload Gambar (Opsional, JPG/PNG/WEBP max 2MB)</label>
                    <input type="file" name="image_file" id="image_file" accept="image/*"
                        class="form-control @error('image_file') is-invalid @enderror">
                    @error('image_file')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="image_url_input" class="form-label">Atau URL Gambar Eksternal (Opsional)</label>
                    <input type="url" name="image_url_input" id="image_url_input"
                        class="form-control @error('image_url_input') is-invalid @enderror"
                        value="{{ old('image_url_input', ($material->image_path && str_starts_with($material->image_path, 'http')) ? $material->image_path : '') }}"
                        placeholder="https://...">
                    @error('image_url_input')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            @if ($isEdit && $material->image_url)
                <div class="mb-3">
                    <label class="form-label d-block">Gambar Saat Ini:</label>
                    <img src="{{ $material->image_url }}" alt="{{ $material->title }}" style="max-height: 140px;" class="rounded border mb-2 d-block">
                    <div class="form-check">
                        <input type="checkbox" name="remove_image" value="1" class="form-check-input" id="remove_image">
                        <label class="form-check-label text-danger" for="remove_image">Hapus gambar saat ini</label>
                    </div>
                </div>
            @endif

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Materi' }}</button>
                <a href="/plugit/materials" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
