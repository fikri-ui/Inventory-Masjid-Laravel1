@extends('layouts.dashboard')

@section('content')
    <h2>Tambah Barang Keluar</h2>

    <div class="card">
        <div class="card-body">

<form method="POST" action="{{ url('barangklr') }}" >
                @csrf
<div class="mb-3">
                    <label class="form-label fw-bold">Pilih Barang</label>
                    <select name="barang_id" class="form-control" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach ($barangs as $b)
                            <option value="{{ $b->barang_id }}">
                                {{ $b->nama_barang }} (Stok Saat Ini: {{ $b->stok }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="jumlah" class="form-label fw-bold">Jumlah Keluar</label>
                    <input type="number" class="form-control" name="jumlah" id="jumlah" required>
                </div>
                <div class="mb-3">
                    <label for="keterangan" class="form-label fw-bold">Keterangan</label>
                    <input type="text" class="form-control" name="keterangan" id="keterangan" required>
                </div>
                <div class="mb-3">
                    <label for="tanggal" class="form-label fw-bold">Tanggal Keluar</label>
                    <input type="date" class="form-control" name="tanggal" id="tanggal" required>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>

        </div>
    </div>
@endsection