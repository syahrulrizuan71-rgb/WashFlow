@extends('layouts.public')

@section('title', 'Login Akun — WASHFLOW')

@section('content')
<section class="wf-auth-section d-flex align-items-center">
    <div class="container">
        <div class="mx-auto" style="max-width:480px;" data-aos="fade-up">
            <div class="contact-card p-4 p-sm-5">
                <div class="text-center mb-4">
                    <div class="wf-auth-logo mx-auto mb-3">
                        <img src="{{ asset('images/logo-washflow.png') }}" alt="WashFlow Logo">
                    </div>
                    <h2 class="font-display fw-bold h4 mb-1">Portal Admin &amp; Staff</h2>
                    <p class="text-muted small mb-0">Masuk menggunakan akun internal WashFlow Anda</p>
                </div>

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label small fw-semibold" for="loginEmail">Email Pengguna</label>
                        <input type="email" name="email" id="loginEmail" required value="{{ old('email') }}" placeholder="nama@email.com"
                            class="form-control form-control-hw @error('email') is-invalid @enderror">
                        @error('email')
                            <div class="invalid-feedback d-block small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold" for="loginPassword">Password</label>
                        <input type="password" name="password" id="loginPassword" required placeholder="••••••••"
                            class="form-control form-control-hw @error('password') is-invalid @enderror">
                        @error('password')
                            <div class="invalid-feedback d-block small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check mb-4">
                        <input type="checkbox" name="remember" id="rememberMe" class="form-check-input">
                        <label class="form-check-label small text-muted" for="rememberMe">Ingat saya</label>
                    </div>

                    <button type="submit" class="btn-hw-primary w-100 justify-content-center py-3">
                        <i class="bi bi-box-arrow-in-right"></i> Masuk Sekarang
                    </button>
                </form>

                <p class="text-center small text-muted mt-4 mb-0">
                    <a href="{{ route('home') }}" class="text-primary-hw fw-bold">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                    </a>
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
