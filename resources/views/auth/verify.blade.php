@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: 85vh;">
        <div class="col-md-7 col-lg-6">
            <div class="card shadow border-0 rounded-4">

                {{-- HEADER --}}
                <div class="card-header bg-success text-white text-center rounded-top-4">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-envelope-check-fill me-2"></i>
                        Verifikasi Email
                    </h5>
                    <small>Sistem Informasi Inventory Masjid Al-Nasr</small>
                </div>

                {{-- BODY --}}
                <div class="card-body p-4 text-center">

                    {{-- ALERT BERHASIL --}}
                    @if (session('resent'))
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle-fill me-1"></i>
                            Link verifikasi baru telah dikirim ke email Anda.
                        </div>
                    @endif

                    <div class="mb-3">
                        <i class="bi bi-mailbox2 fs-1 text-success"></i>
                    </div>

                    <p class="mb-2 fw-semibold">
                        Sebelum melanjutkan, silakan cek email Anda
                    </p>

                    <p class="text-muted mb-4">
                        Kami telah mengirimkan link verifikasi untuk mengaktifkan akun Anda.
                        Jika tidak menemukan email, silakan cek folder <strong>Spam</strong>.
                    </p>

                    {{-- RESEND --}}
                    <form method="POST" action="{{ route('verification.resend') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-success btn-sm">
                            <i class="bi bi-arrow-repeat me-1"></i>
                            Kirim Ulang Link Verifikasi
                        </button>
                    </form>
                </div>

                {{-- FOOTER --}}
                <div class="card-footer text-center bg-light">
                    <small class="text-muted">
                        © {{ date('Y') }} SI Inventory Masjid Al-Nasr
                    </small>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
