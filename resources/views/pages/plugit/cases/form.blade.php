@extends('layouts.master')

@section('title', ($isEdit ? 'Edit Halaman' : 'Halaman Baru') . ' — PLUG IT')

@section('content')
@php
    $input = 'mt-1.5 w-full rounded-2xl border-2 border-plug-line bg-plug-paper px-4 py-2.5 text-plug-ink placeholder:text-plug-muted/60 focus:border-plug-blue focus:outline-none focus:ring-4 focus:ring-plug-blue/15';
    $label = 'block font-bold';
@endphp

<div class="mb-6">
    <a href="/plugit/cases" class="text-sm font-bold text-plug-blue hover:underline">← Kembali ke Halaman Buku</a>
    <h1 class="mt-2 font-display text-3xl font-bold text-plug-blue">{{ $isEdit ? 'Edit Halaman Buku' : 'Halaman Buku Baru' }}</h1>
</div>

<form action="{{ $isEdit ? '/plugit/cases/' . $gameCase->id : '/plugit/cases' }}" method="POST"
      class="space-y-6 rounded-3xl border border-plug-line bg-white p-6 shadow-sm sm:p-8">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <section class="grid gap-5 md:grid-cols-3">
        <div>
            <label for="case_code" class="{{ $label }}">Kode Halaman</label>
            <input type="text" name="case_code" id="case_code" value="{{ old('case_code', $gameCase->case_code) }}"
                   placeholder="contoh: KASUS-01" required class="{{ $input }}">
            @error('case_code')
                <p class="mt-1 text-sm font-semibold text-plug-red">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="page_number" class="{{ $label }}">Nomor Halaman</label>
            <input type="number" name="page_number" id="page_number" min="1" max="999"
                   value="{{ old('page_number', $gameCase->page_number) }}"
                   placeholder="contoh: 10" class="{{ $input }}">
            @error('page_number')
                <p class="mt-1 text-sm font-semibold text-plug-red">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="marker_name" class="{{ $label }}">Nama Marker (Vuforia)</label>
            <input type="text" name="marker_name" id="marker_name" value="{{ old('marker_name', $gameCase->marker_name) }}"
                   placeholder="contoh: Marker_Bab_1" required class="{{ $input }} font-mono">
            <p class="mt-1 text-xs text-plug-muted">Harus sama persis dengan Target Name di Vuforia.</p>
            @error('marker_name')
                <p class="mt-1 text-sm font-semibold text-plug-red">{{ $message }}</p>
            @enderror
        </div>
    </section>

    <div>
        <label for="title" class="{{ $label }}">Judul Halaman</label>
        <input type="text" name="title" id="title" value="{{ old('title', $gameCase->title) }}" required class="{{ $input }}">
        @error('title')
            <p class="mt-1 text-sm font-semibold text-plug-red">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="info_text" class="{{ $label }}">Teks Informasi</label>
        <p class="mt-1 text-xs text-plug-muted">Tampil di aplikasi saat pemain menekan tombol Informasi. Perubahan langsung terlihat setelah aplikasi dibuka ulang.</p>
        <textarea name="info_text" id="info_text" rows="10" class="{{ $input }}"
                  placeholder="Tulis penjelasan tentang objek 3D yang muncul di halaman ini...">{{ old('info_text', $gameCase->info_text) }}</textarea>
        @error('info_text')
            <p class="mt-1 text-sm font-semibold text-plug-red">{{ $message }}</p>
        @enderror
    </div>

    <label class="flex items-center gap-3 rounded-2xl bg-plug-cream px-4 py-3 font-bold">
        <input type="checkbox" name="is_active" value="1" class="h-5 w-5 rounded accent-plug-blue"
               {{ old('is_active', $gameCase->is_active) ? 'checked' : '' }}>
        Aktif di aplikasi
    </label>

    <div class="flex flex-wrap gap-3 pt-2">
        <button type="submit" class="rounded-full bg-plug-red px-6 py-2.5 font-display font-semibold text-white shadow hover:brightness-110">
            {{ $isEdit ? 'Simpan Perubahan' : 'Tambah Halaman' }}
        </button>
        <a href="/plugit/cases" class="rounded-full border-2 border-plug-line px-6 py-2.5 font-display font-semibold text-plug-ink hover:border-plug-blue">Batal</a>
    </div>
</form>
@endsection
