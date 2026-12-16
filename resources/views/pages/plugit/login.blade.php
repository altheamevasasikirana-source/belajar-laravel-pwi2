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
            <input type="password" name="password" id="password" placeholder="Masukkan password admin" required class="{{ $input }}">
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
@endsection
