<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok Barang</title>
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
        <h2 class="fw-bold">LAPORAN STOK BARANG MASJID</h2>
        <p>Per Tanggal: {{ date('d-m-Y H:i') }}</p>
    </div>

    <table class="table table-bordered">
        <thead class="table-light">
            <tr class="text-center">
                <th>No</th>
                <th>Nama Barang</th>
                <th>Satuan</th>
                <th>Stok Akhir</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rows as $index => $row)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $row->nama_barang }}</td>
                <td class="text-center">{{ $row->satuan }}</td>
                <td class="text-center fw-bold">{{ $row->stok }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="no-print mt-4">
        <button onclick="window.print()" class="btn btn-primary">Cetak Laporan</button>
        <a href="{{ url('barang') }}" class="btn btn-secondary">Kembali</a>
    </div>
</body>
</html>