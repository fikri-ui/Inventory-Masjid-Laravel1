@extends('layouts.dashboard')

@section('content')
    <h2>Tambah Barang</h2>

    <div class="card">
        <div class="card-body">

  <form method="POST" action="{{ url('barang') }}">
    @csrf
    <div class="mb-3">
        <label for="nama_barang" class="form-label fw-bold">Nama Barang</label>
        <input type="text" class="form-control" name="nama_barang" id="nama_barang" required>
    </div>
    <div class="mb-3">
        <label for="satuan" class="form-label fw-bold">Deskripsi</label>
        <input type="text" class="form-control" name="satuan" id="satuan" required>
    </div>
    <div class="mb-3">
        <label for="stok" class="form-label fw-bold">Jumlah</label>
        <input type="number" class="form-control" name="stok" id="stok" required>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
</form>

        </div>
    </div>
@endsection