<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Barang Masuk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid black; padding: 8px; text-align: left; }
        
        /* CSS agar tombol hilang saat kertas diprint */
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="text-center">
        <h2 class="fw-bold">LAPORAN BARANG MASUK MASJID</h2>
        <p>Tanggal Cetak: {{ date('d-m-Y') }}</p>
    </div>

    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rows as $index => $row)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $row->tanggal }}</td>
                <td>{{ $row->barang->nama_barang ?? 'Barang Terhapus' }}</td>
                <td>{{ $row->jumlah }} {{ $row->barang->satuan ?? '' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="no-print mt-4">
        <button onclick="window.print()" class="btn btn-primary">
            <i class="bi bi-printer"></i> Klik Untuk Cetak / Simpan PDF
        </button>
        <a href="{{ url('barangmsk') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <script>
        // Opsional: langsung buka print dialog
        // window.print();
    </script>
</body>
</html>