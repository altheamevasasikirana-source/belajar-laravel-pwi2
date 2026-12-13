@extends('layouts.master')

@section('content')
@include('pages.plugit._nav')

<div class="card mb-4">
    <div class="card-header">
        <strong>{{ $isEdit ? 'Edit Kasus' : 'Tambah Kasus Baru' }}</strong>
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
                <div class="col-md-6">
                    <label for="title" class="form-label">Judul Kasus</label>
                    <input type="text" name="title" id="title"
                        class="form-control @error('title') is-invalid @enderror"
                        value="{{ old('title', $gameCase->title) }}" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <div class="form-check mb-2">
                        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active"
                            {{ old('is_active', $gameCase->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Aktif</label>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi Kasus</label>
                <textarea name="description" id="description" rows="4"
                    class="form-control @error('description') is-invalid @enderror">{{ old('description', $gameCase->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="available_endings_text" class="form-label">Daftar Ending (pisahkan dengan koma, opsional)</label>
                <input type="text" name="available_endings_text" id="available_endings_text"
                    class="form-control @error('available_endings_text') is-invalid @enderror"
                    value="{{ old('available_endings_text', is_array($gameCase->available_endings) ? implode(', ', $gameCase->available_endings) : '') }}"
                    placeholder="contoh: Ending Aman, Ending Korsleting">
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
