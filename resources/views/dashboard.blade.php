@extends('layouts.dashboard')

@section('content')

{{-- HEADER --}}
<div class="alert alert-success shadow-sm d-flex align-items-center">
    <i class="bi bi-mosque-fill fs-4 me-2"></i>
    <strong>Sistem Informasi Inventory Masjid</strong> — Pencatatan Barang Masuk & Keluar
</div>

{{-- STATISTIK INVENTORY --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card shadow border-0 text-center">
            <div class="card-body">
                <i class="bi bi-box-seam-fill text-primary fs-2"></i>
                <h6 class="mt-2">Total Barang</h6>
                <h3 class="fw-bold">45 Item</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow border-0 text-center">
            <div class="card-body">
                <i class="bi bi-box-arrow-in-down text-success fs-2"></i>
                <h6 class="mt-2">Barang Masuk</h6>
                <h3 class="fw-bold">12</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow border-0 text-center">
            <div class="card-body">
                <i class="bi bi-box-arrow-up text-warning fs-2"></i>
                <h6 class="mt-2">Barang Keluar</h6>
                <h3 class="fw-bold">7</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow border-0 text-center">
            <div class="card-body">
                <i class="bi bi-exclamation-circle-fill text-danger fs-2"></i>
                <h6 class="mt-2">Stok Menipis</h6>
                <h3 class="fw-bold">3 Item</h3>
            </div>
        </div>
    </div>
</div>

{{-- INFORMASI UMUM --}}
<div class="bg-light rounded shadow p-5 text-center mb-4">
    <i class="bi bi-mosque fs-1 text-primary"></i>
    <h5 class="mt-3 fw-bold">Dashboard Inventory Masjid</h5>
    <p class="text-muted mb-0">
        Sistem pencatatan barang masuk dan keluar
    </p>
</div>


{{-- INFORMASI INVENTORY --}}
<div class="row">
    <div class="col-md-6">
        <div class="card shadow border-0 mb-4">
            <div class="card-body">
                <h5 class="fw-bold mb-3">📢 Informasi Terbaru</h5>
                <ul class="list-unstyled">
                    <li class="mb-2">🧹 Penambahan alat kebersihan masjid</li>
                    <li class="mb-2">🪑 Karpet baru telah diterima</li>
                    <li class="mb-2">📦 Stok Al-Qur’an mencukupi</li>
                    <li class="mb-2">⚠️ Speaker cadangan perlu pengecekan</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow border-0 mb-4">
            <div class="card-body">
                <h5 class="fw-bold mb-3">📅 Riwayat Aktivitas</h5>
                <ul class="list-unstyled">
                    <li class="mb-2">🕘 <strong>08.30</strong> – Barang masuk: Karpet</li>
                    <li class="mb-2">🕛 <strong>11.00</strong> – Barang keluar: Sapu</li>
                    <li class="mb-2">🕒 <strong>14.15</strong> – Update stok mukena</li>
                    <li class="mb-2">🕕 <strong>18.00</strong> – Pemeriksaan sound system</li>
                </ul>
            </div>
        </div>
    </div>
</div>

{{-- FOOTER --}}
<div class="text-center mt-4 text-muted">
    <small>© 2025 Sistem Informasi Inventory Masjid | Dashboard</small>
</div>

@endsection
