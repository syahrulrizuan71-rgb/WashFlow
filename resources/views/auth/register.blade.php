@extends('layouts.public')

@section('title', 'Daftar Akun Pelanggan — WASHFLOW')

@section('content')
<section class="wf-auth-section d-flex align-items-center">
    <div class="container">
        <div class="mx-auto" style="max-width:560px;" data-aos="fade-up">
            <div class="contact-card p-4 p-sm-5">
                <div class="text-center mb-4">
                    <div class="wf-auth-logo mx-auto mb-3">
                        <img src="{{ asset('images/logo-washflow.png') }}" alt="WashFlow Logo">
                    </div>
                    <h2 class="font-display fw-bold h4 mb-1">Daftar Akun Customer</h2>
                    <p class="text-muted small mb-0">Dapatkan kemudahan booking, tracking antrean, dan reward cuci gratis!</p>
                </div>

                <form action="{{ route('register.post') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Lengkap *</label>
                        <input type="text" name="name" required value="{{ old('name') }}" placeholder="Contoh: Hendra Wijaya"
                            class="form-control form-control-hw @error('name') is-invalid @enderror">
                        @error('name')
                            <div class="invalid-feedback d-block small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold">Nomor WhatsApp / HP *</label>
                            <input type="text" name="phone" required value="{{ old('phone') }}" placeholder="081234567890"
                                class="form-control form-control-hw @error('phone') is-invalid @enderror">
                            @error('phone')
                                <div class="invalid-feedback d-block small">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold">Alamat Email *</label>
                            <input type="email" name="email" required value="{{ old('email') }}" placeholder="email@contoh.com"
                                class="form-control form-control-hw @error('email') is-invalid @enderror">
                            @error('email')
                                <div class="invalid-feedback d-block small">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold">Password *</label>
                            <input type="password" name="password" required placeholder="Minimal 6 karakter"
                                class="form-control form-control-hw @error('password') is-invalid @enderror">
                            @error('password')
                                <div class="invalid-feedback d-block small">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold">Konfirmasi Password *</label>
                            <input type="password" name="password_confirmation" required placeholder="Ulangi password"
                                class="form-control form-control-hw">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Alamat Lengkap (Opsional)</label>
                        <textarea name="address" rows="2" placeholder="Nama jalan, perumahan, kelurahan/kota..."
                            class="form-control form-control-hw">{{ old('address') }}</textarea>
                    </div>

                    <button type="submit" class="btn-hw-primary w-100 justify-content-center py-3">
                        <i class="bi bi-person-check-fill"></i> Daftar Akun Sekarang
                    </button>
                </form>

                <p class="text-center small text-muted mt-4 mb-0">
                    Sudah memiliki akun?
                    <a href="{{ route('login') }}" class="text-primary-hw fw-bold">Masuk di sini</a>
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
