@extends('layouts.master')

@section('title', 'Pengaturan Akun — PLUG IT')

@section('content')
@php
    $input = 'mt-1.5 w-full rounded-2xl border-2 border-plug-line bg-plug-paper px-4 py-2.5 text-plug-ink placeholder:text-plug-muted/60 focus:border-plug-blue focus:outline-none focus:ring-4 focus:ring-plug-blue/15';
    $fields = [
        ['username', 'Username', 'text', old('username', $user->username)],
        ['email', 'Email', 'email', old('email', $user->email)],
        ['password', 'Password baru (kosongkan jika tidak diganti)', 'password', ''],
        ['password_confirmation', 'Ulangi password baru', 'password', ''],
        ['current_password', 'Password sekarang (wajib untuk menyimpan)', 'password', ''],
    ];
@endphp

<div class="mb-6">
    <h1 class="mt-2 font-display text-3xl font-bold text-plug-blue">Pengaturan Akun</h1>
</div>

<form action="/plugit/akun" method="POST" class="max-w-md space-y-5 rounded-3xl border border-plug-line bg-white p-8 shadow-sm">
    @csrf
    @method('PUT')

    @foreach ($fields as [$name, $label, $type, $value])
        <div>
            <label for="{{ $name }}" class="font-bold">{{ $label }}</label>
            <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}" value="{{ $value }}" class="{{ $input }}">
            @error($name)
                <p class="mt-1 text-sm font-semibold text-plug-red">{{ $message }}</p>
            @enderror
        </div>
    @endforeach

    <label class="flex items-center gap-2 text-sm font-semibold text-plug-muted">
        <input type="checkbox" id="show-passwords" class="h-4 w-4 rounded accent-plug-blue">
        Lihat password
    </label>

    <button type="submit" class="w-full rounded-full bg-plug-red py-3 font-display text-lg font-semibold text-white shadow hover:brightness-110">
        Simpan
    </button>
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
