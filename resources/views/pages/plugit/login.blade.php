@extends('layouts.master')

@section('content')
<div class="row justify-content-center my-4">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Login Admin PLUG IT</h5>
            </div>
            <div class="card-body">
                @if (session('message'))
                    <div class="alert alert-success">{{ session('message') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form action="/plugit/login" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="login" class="form-label">Username atau Email</label>
                        <input type="text" name="login" id="login"
                            class="form-control @error('login') is-invalid @enderror"
                            value="{{ old('login') }}" placeholder="contoh: admin" required autofocus>
                        @error('login')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Masukkan password admin" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Masuk ke Panel Admin</button>
                </form>

                <hr>
                <small class="text-muted d-block">
                    Default seeder admin: username <code>admin</code> / password <code>admin123</code>
                </small>
            </div>
        </div>
    </div>
</div>
@endsection
