@extends('layouts.dashboard')

@section('content')

    <h2>Barang</h2>

<div class="mb-3">
    <a href="{{ url('barang/create') }}" class="btn btn-primary">Tambah Jenis Barang</a>
    <a href="{{ url('barang/cetak') }}" target="_blank" class="btn btn-success">Cetak Stok Saat Ini</a>
</div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Deskripsi</th>
                    <th>Jumlah</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rows as $row)
            <tr>
            <td>{{ $row->barang_id }}</td>
            <td>{{ $row->nama_barang }}</td>
            <td>{{ $row->satuan }}</td>
            <td>{{ $row->stok }}</td>
                       <td>
                <a href="{{ url('barang/' . $row->barang_id . '/edit') }}"
                    class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ url('barang/' . $row->barang_id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin ingin menghapus data?')">Hapus</button>
                </form>
            </td>
            </tr>
            @endforeach

        </tbody>
    </table>
@endsection