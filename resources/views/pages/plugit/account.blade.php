@extends('layouts.master')

@section('title', 'Pengaturan Akun — PLUG IT')

@section('content')
@php
    $input = 'mt-1.5 w-full rounded-2xl border-2 border-plug-line bg-plug-paper px-4 py-2.5 text-plug-ink placeholder:text-plug-muted/60 focus:border-plug-blue focus:outline-none focus:ring-4 focus:ring-plug-blue/15';
    $profile = [
        ['username', 'Username', 'text', old('username', $user->username), 'Tanpa spasi. Dipakai untuk login.'],
        ['email', 'Email', 'email', old('email', $user->email), 'Bisa juga dipakai untuk login.'],
    ];
    $passwords = [
        ['password', 'Password Baru', 'password', '', 'Minimal 8 karakter. Kosongkan jika tidak diganti.'],
        ['password_confirmation', 'Ulangi Password Baru', 'password', '', 'Harus sama dengan password baru.'],
        ['current_password', 'Password Sekarang', 'password', '', 'Wajib diisi untuk menyimpan perubahan.'],
    ];
@endphp

<div class="mb-6">
    <h1 class="mt-2 font-display text-3xl font-bold text-plug-blue">Pengaturan Akun</h1>
</div>

<form action="/plugit/akun" method="POST" class="space-y-6 rounded-3xl border border-plug-line bg-white p-6 shadow-sm sm:p-8">
    @csrf
    @method('PUT')

    @foreach (['md:grid-cols-2' => $profile, 'md:grid-cols-3' => $passwords] as $columns => $fields)
        <section class="grid gap-5 {{ $columns }}">
            @foreach ($fields as [$name, $label, $type, $value, $help])
                <div>
                    <label for="{{ $name }}" class="block font-bold">{{ $label }}</label>
                    <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}" value="{{ $value }}" class="{{ $input }}">
                    <p class="mt-1 text-xs text-plug-muted">{{ $help }}</p>
                    @error($name)
                        <p class="mt-1 text-sm font-semibold text-plug-red">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach
        </section>
    @endforeach

    <label class="flex items-center gap-3 rounded-2xl bg-plug-cream px-4 py-3 font-bold">
        <input type="checkbox" id="show-passwords" class="h-5 w-5 rounded accent-plug-blue">
        Lihat password
    </label>

    <div class="flex flex-wrap gap-3 pt-2">
        <button type="submit" class="rounded-full bg-plug-red px-6 py-2.5 font-display font-semibold text-white shadow hover:brightness-110">
            Simpan Perubahan
        </button>
        <a href="/plugit" class="rounded-full border-2 border-plug-line px-6 py-2.5 font-display font-semibold text-plug-ink hover:border-plug-blue">Batal</a>
    </div>
</form>

<script>
    document.getElementById('show-passwords').addEventListener('change', function () {
        const type = this.checked ? 'text' : 'password';
        ['password', 'password_confirmation', 'current_password'].forEach(function (id) {
            document.getElementById(id).type = type;
        });
    });
</script>
@endsection
