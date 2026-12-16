@extends('layouts.master')

@section('title', ($isEdit ? 'Edit Materi' : 'Materi Baru') . ' — PLUG IT')

@section('content')
@include('pages.plugit._nav')

@php
    $input = 'mt-1.5 w-full rounded-2xl border-2 border-plug-line bg-plug-paper px-4 py-2.5 text-plug-ink placeholder:text-plug-muted/60 focus:border-plug-blue focus:outline-none focus:ring-4 focus:ring-plug-blue/15';
    $label = 'block font-bold';
@endphp

<div class="mb-6">
    <a href="/plugit/materials" class="text-sm font-bold text-plug-blue hover:underline">← Kembali ke Materi Belajar</a>
    <h1 class="mt-2 font-display text-3xl font-bold text-plug-blue">{{ $isEdit ? 'Edit Materi' : 'Materi Baru' }}</h1>
</div>

<form action="{{ $isEdit ? '/plugit/materials/' . $material->id : '/plugit/materials' }}" method="POST" enctype="multipart/form-data"
      class="space-y-6 rounded-3xl border border-plug-line bg-white p-6 shadow-sm sm:p-8">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <section class="grid gap-5 md:grid-cols-3">
        <div>
            <label for="category" class="{{ $label }}">Tab Materi</label>
            <select name="category" id="category" required class="{{ $input }}">
                @foreach ($categories as $key => $label_text)
                    <option value="{{ $key }}" {{ old('category', $material->category) === $key ? 'selected' : '' }}>{{ $label_text }}</option>
                @endforeach
            </select>
            @error('category')
                <p class="mt-1 text-sm font-semibold text-plug-red">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="sort_order" class="{{ $label }}">Urutan Tampil</label>
            <input type="number" name="sort_order" id="sort_order" min="0" value="{{ old('sort_order', $material->sort_order ?? 0) }}" class="{{ $input }}">
            @error('sort_order')
                <p class="mt-1 text-sm font-semibold text-plug-red">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-end">
            <label class="flex items-center gap-3 rounded-2xl bg-plug-cream px-4 py-3 font-bold">
                <input type="checkbox" name="is_active" value="1" class="h-5 w-5 rounded accent-plug-blue"
                       {{ old('is_active', $material->is_active) ? 'checked' : '' }}>
                Tampilkan di game
            </label>
        </div>
    </section>

    <div>
        <label for="title" class="{{ $label }}">Judul Materi</label>
        <input type="text" name="title" id="title" value="{{ old('title', $material->title) }}" required class="{{ $input }}">
        @error('title')
            <p class="mt-1 text-sm font-semibold text-plug-red">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="content" class="{{ $label }}">Isi Teks Materi</label>
        <textarea name="content" id="content" rows="6" required class="{{ $input }}">{{ old('content', $material->content) }}</textarea>
        @error('content')
            <p class="mt-1 text-sm font-semibold text-plug-red">{{ $message }}</p>
        @enderror
    </div>

    <section class="grid gap-5 md:grid-cols-2">
        <div>
            <label for="image_file" class="{{ $label }}">Upload Gambar <span class="font-normal text-plug-muted">(JPG, PNG, WEBP, maks 2 MB)</span></label>
            <input type="file" name="image_file" id="image_file" accept="image/*" class="{{ $input }} file:mr-3 file:rounded-full file:border-0 file:bg-plug-blue-soft file:px-4 file:py-1.5 file:font-bold file:text-plug-blue">
            @error('image_file')
                <p class="mt-1 text-sm font-semibold text-plug-red">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="image_url_input" class="{{ $label }}">Atau URL Gambar Eksternal</label>
            <input type="url" name="image_url_input" id="image_url_input"
                   value="{{ old('image_url_input', ($material->image_path && str_starts_with($material->image_path, 'http')) ? $material->image_path : '') }}"
                   placeholder="https://..." class="{{ $input }}">
            @error('image_url_input')
                <p class="mt-1 text-sm font-semibold text-plug-red">{{ $message }}</p>
            @enderror
        </div>
    </section>

    @if ($isEdit && $material->image_url)
        <div class="flex flex-wrap items-center gap-4 rounded-2xl bg-plug-cream p-4">
            <img src="{{ $material->image_url }}" alt="{{ $material->title }}" class="h-24 w-36 rounded-xl object-cover">
            <label class="flex items-center gap-2 font-bold text-plug-red">
                <input type="checkbox" name="remove_image" value="1" class="h-4 w-4 accent-plug-red">
                Hapus gambar saat ini
            </label>
        </div>
    @endif

    <div class="flex flex-wrap gap-3 pt-2">
        <button type="submit" class="rounded-full bg-plug-red px-6 py-2.5 font-display font-semibold text-white shadow hover:brightness-110">
            {{ $isEdit ? 'Simpan Perubahan' : 'Tambah Materi' }}
        </button>
        <a href="/plugit/materials" class="rounded-full border-2 border-plug-line px-6 py-2.5 font-display font-semibold text-plug-ink hover:border-plug-blue">Batal</a>
    </div>
</form>
@endsection
