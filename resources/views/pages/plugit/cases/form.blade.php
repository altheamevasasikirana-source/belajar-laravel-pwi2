@extends('layouts.master')

@section('content')
@include('pages.plugit._nav')

<div class="card mb-4">
    <div class="card-header">
        <strong>{{ $isEdit ? 'Edit Kasus Buku AR' : 'Tambah Kasus Buku AR Baru' }}</strong>
    </div>
    <div class="card-body">
        <form action="{{ $isEdit ? '/plugit/cases/' . $gameCase->id : '/plugit/cases' }}" method="POST">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="case_code" class="form-label">Kode Kasus (untuk Unity)</label>
                    <input type="text" name="case_code" id="case_code"
                        class="form-control @error('case_code') is-invalid @enderror"
                        value="{{ old('case_code', $gameCase->case_code) }}"
                        placeholder="contoh: KASUS-01" required>
                    @error('case_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-5">
                    <label for="marker_name" class="form-label">Nama Marker Halaman Buku (Opsional)</label>
                    <input type="text" name="marker_name" id="marker_name"
                        class="form-control @error('marker_name') is-invalid @enderror"
                        value="{{ old('marker_name', $gameCase->marker_name) }}"
                        placeholder="contoh: Marker_Kasus_1">
                    @error('marker_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <div class="form-check mb-2">
                        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active"
                            {{ old('is_active', $gameCase->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Aktif di Game</label>
                    </div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="title" class="form-label">Judul Kasus</label>
                    <input type="text" name="title" id="title"
                        class="form-control @error('title') is-invalid @enderror"
                        value="{{ old('title', $gameCase->title) }}" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="object_3d_name" class="form-label">Nama Objek 3D yang Muncul (Opsional)</label>
                    <input type="text" name="object_3d_name" id="object_3d_name"
                        class="form-control @error('object_3d_name') is-invalid @enderror"
                        value="{{ old('object_3d_name', $gameCase->object_3d_name) }}"
                        placeholder="contoh: Objek 3D Pembekuan Darah - Luka Gores Lutut">
                    @error('object_3d_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi Singkat Kasus</label>
                <textarea name="description" id="description" rows="2"
                    class="form-control @error('description') is-invalid @enderror">{{ old('description', $gameCase->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="info_text" class="form-label">
                    <strong>Teks Button Informasi (Penjelasan Objek 3D)</strong>
                </label>
                <textarea name="info_text" id="info_text" rows="5"
                    class="form-control @error('info_text') is-invalid @enderror"
                    placeholder="Isi teks penjelasan lengkap yang akan tampil saat pemain menekan Button Informasi di Unity...">{{ old('info_text', $gameCase->info_text) }}</textarea>
                @error('info_text')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">Jika diubah di sini, teks pada Button Informasi di game Unity otomatis ikut terupdate.</small>
            </div>

            <div class="mb-3">
                <label for="available_endings_text" class="form-label">Status / Pilihan Ending (pisahkan dengan koma, opsional)</label>
                <input type="text" name="available_endings_text" id="available_endings_text"
                    class="form-control @error('available_endings_text') is-invalid @enderror"
                    value="{{ old('available_endings_text', is_array($gameCase->available_endings) ? implode(', ', $gameCase->available_endings) : '') }}"
                    placeholder="contoh: Ending Baik 1 - Sembuh bersih, Ending Netral 1, Ending Buruk 1">
                @error('available_endings_text')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Kasus' }}</button>
                <a href="/plugit/cases" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
