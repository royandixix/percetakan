<!DOCTYPE html>
<html>

<head>
    <title>Laporan Stok ATK - Percetakan Nabila</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .summary {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f8f9fa;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
        }

        .stats {
            margin-bottom: 20px;
        }

        .stats table {
            width: 100%;
            margin-bottom: 20px;
        }

        .stats td {
            padding: 5px;
            border: 1px solid #ddd;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>Laporan Stok ATK</h2>
        <h3>Percetakan Nabila</h3>
        <p>Tanggal: {{ date('d/m/Y H:i') }}</p>
    </div>

    <div class="stats">
        <table>
            <tr>
                <td><strong>Total Items:</strong> {{ $totalItems }}</td>
                <td><strong>Stok Menipis:</strong> {{ $lowStock }}</td>
                <td><strong>Total Kategori:</strong> {{ $totalKategori }}</td>
                <td><strong>Total Nilai Stok:</strong> Rp {{ number_format($totalNilai, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th>Kode ATK</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Min. Stok</th>
                <th>Harga Satuan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($stokBarang as $item)
                <tr>
                    <td>{{ $item->kode_barang }}</td>
                    <td>{{ $item->nama_barang }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>{{ $item->jumlah }}</td>
                    <td>{{ $item->minimum_stok }}</td>
                    <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td>
                        @if ($item->jumlah > $item->minimum_stok)
                            Stok Aman
                        @else
                            Stok Menipis
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak oleh: Admin</p>
        <p>Waktu: {{ date('d/m/Y H:i:s') }}</p>
    </div>
</body>

</html>
