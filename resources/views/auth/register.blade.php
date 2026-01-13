@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: 90vh;">
        <div class="col-md-7 col-lg-6">
            <div class="card shadow border-0 rounded-4">

                {{-- HEADER --}}
                <div class="card-header bg-success text-white text-center rounded-top-4">
                    <h4 class="mb-0 fw-bold">
                        <i class="bi bi-mosque-fill me-2"></i>
                        Registrasi Akun
                    </h4>
                    <small>Sistem Informasi Inventory Masjid Al-Nasr</small>
                </div>

                {{-- BODY --}}
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        {{-- NAMA --}}
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">
                                Nama Lengkap
                            </label>
                            <input id="name" type="text"
                                class="form-control @error('name') is-invalid @enderror"
                                name="name"
                                value="{{ old('name') }}"
                                required autofocus>

                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- EMAIL --}}
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">
                                Email
                            </label>
                            <input id="email" type="email"
                                class="form-control @error('email') is-invalid @enderror"
                                name="email"
                                value="{{ old('email') }}"
                                required>

                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- PASSWORD --}}
                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">
                                Password
                            </label>
                            <input id="password" type="password"
                                class="form-control @error('password') is-invalid @enderror"
                                name="password"
                                required>

                            @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- KONFIRMASI PASSWORD --}}
                        <div class="mb-4">
                            <label for="password-confirm" class="form-label fw-semibold">
                                Konfirmasi Password
                            </label>
                            <input id="password-confirm" type="password"
                                class="form-control"
                                name="password_confirmation"
                                required>
                        </div>

                        {{-- BUTTON --}}
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success fw-semibold">
                                <i class="bi bi-person-plus-fill me-1"></i>
                                Daftar
                            </button>
                        </div>
                    </form>
                </div>

                {{-- FOOTER --}}
                <div class="card-footer text-center bg-light">
                    <small class="text-muted">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="fw-semibold text-success">
                            Login di sini
                        </a>
                    </small>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
