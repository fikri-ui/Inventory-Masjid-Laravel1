<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Barang Keluar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: sans-serif; padding: 30px; }
        table { width: 100%; border-collapse: collapse; }
        table, th, td { border: 1px solid black; padding: 10px; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="text-center mb-4">
        <h2 class="fw-bold">LAPORAN BARANG KELUAR MASJID</h2>
        <p>Tanggal Cetak: {{ date('d-m-Y') }}</p>
    </div>

    <table class="table table-bordered">
        <thead class="table-light text-center">
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rows as $index => $row)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ $row->tanggal }}</td>
                <td>{{ $row->barang->nama_barang ?? 'Barang Terhapus' }}</td>
                <td class="text-center">{{ $row->jumlah }} {{ $row->barang->satuan ?? '' }}</td>
                <td>{{ $row->keterangan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="no-print mt-4">
        <button onclick="window.print()" class="btn btn-primary">Cetak Laporan</button>
        <a href="{{ url('barangklr') }}" class="btn btn-secondary">Kembali</a>
    </div>
</body>
</html>