@extends('layouts.master')

@section('title', 'Login Admin — PLUG IT')

@section('content')
@php
    $input = 'mt-1.5 w-full rounded-2xl border-2 border-plug-line bg-plug-paper px-4 py-2.5 text-plug-ink placeholder:text-plug-muted/60 focus:border-plug-blue focus:outline-none focus:ring-4 focus:ring-plug-blue/15';
@endphp

<div class="mx-auto mt-6 max-w-md overflow-hidden rounded-3xl border border-plug-line bg-white shadow-lg">
    <div class="bg-plug-blue px-8 py-10 text-center text-white">
        <p class="font-display text-5xl font-bold tracking-wide">PLUG IT!</p>
        <p class="mt-2 text-sm font-semibold opacity-90">Step the Bleeding, Save the Body</p>
    </div>

    <form action="/plugit/login" method="POST" class="space-y-5 p-8">
        @csrf
        <div>
            <label for="login" class="font-bold">Username atau Email</label>
            <input type="text" name="login" id="login" value="{{ old('login') }}" placeholder="contoh: admin" required autofocus class="{{ $input }}">
            @error('login')
                <p class="mt-1 text-sm font-semibold text-plug-red">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="font-bold">Password</label>
            <div style="position: relative;">
                <input type="password" name="password" id="password" placeholder="Masukkan password admin" required class="{{ $input }}" style="padding-right: 3rem;">
                <button type="button" id="toggle-password" aria-label="Tampilkan password" aria-pressed="false" class="text-plug-muted" style="position: absolute; top: 0.375rem; bottom: 0; right: 0; width: 3rem; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                        <circle cx="12" cy="12" r="3"/>
                        <path id="eye-slash" d="M3 3l18 18" style="display: none;"/>
                    </svg>
                </button>
            </div>
            @error('password')
                <p class="mt-1 text-sm font-semibold text-plug-red">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex items-center gap-2 text-sm font-semibold text-plug-muted">
            <input type="checkbox" name="remember" class="h-4 w-4 rounded accent-plug-blue">
            Ingat saya
        </label>

        <button type="submit" class="w-full rounded-full bg-plug-red py-3 font-display text-lg font-semibold text-white shadow hover:brightness-110">
            Masuk ke Panel Admin
        </button>
    </form>
</div>

<script>
    document.getElementById('toggle-password').addEventListener('click', function () {
        const input = document.getElementById('password');
        const show = input.type === 'password';

        input.type = show ? 'text' : 'password';
        document.getElementById('eye-slash').style.display = show ? 'inline' : 'none';
        this.setAttribute('aria-pressed', show);
        this.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
    });
</script>
@endsection
