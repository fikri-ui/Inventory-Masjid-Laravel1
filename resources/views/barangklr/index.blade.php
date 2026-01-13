@extends('layouts.dashboard')

@section('content')

<h2>Barang Keluar</h2>

<a href="{{ url('barangklr/create') }}" class="btn btn-primary mb-3">Tambah Pengeluaran</a>
<a href="{{ url('barangklr/cetak') }}" target="_blank" class="btn btn-success mb-3">Cetak Laporan Keluar</a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Keterangan</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
<tbody>
    @foreach ($rows as $index => $row)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>
                <strong>{{ $row->barang->nama_barang ?? 'Barang Terhapus' }}</strong><br>
                <small class="text-muted">{{ $row->barang->satuan ?? '-' }}</small>
            </td>
            <td>{{ $row->jumlah }}</td>
            <td>{{ $row->keterangan }}</td>
            <td>{{ date('d-m-Y', strtotime($row->tanggal)) }}</td>
            <td>
                <a href="{{ url('barangklr/' . $row->keluar_id . '/edit') }}"
                    class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ url('barangklr/' . $row->keluar_id) }}" method="POST" class="d-inline">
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