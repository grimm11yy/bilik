@extends('layouts.app')
@section('title', 'Login')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
        <div class="card mt-4">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <i class="bi bi-house-door-fill text-primary" style="font-size:3rem"></i>
                    <h4 class="mb-0">Masuk ke Bilik</h4>
                    <small class="text-muted">Sistem informasi penyewaan kos</small>
                </div>

                <form method="POST" action="{{ route('login') }}" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="username">Username</label>
                        <input type="text" id="username" name="username" value="{{ old('username') }}"
                               class="form-control @error('username') is-invalid @enderror" autofocus>
                        @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">Password</label>
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                    <button class="btn btn-primary w-100">Login</button>
                </form>

                <p class="text-center mt-3 mb-0 small">
                    Calon penyewa? <a href="{{ route('register') }}">Daftar akun</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
