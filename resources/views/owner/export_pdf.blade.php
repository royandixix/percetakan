<!-- resources/views/owner/pdf/laporan.blade.php -->
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Inventory - Percetakan Nabila</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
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

        .section-title {
            margin: 20px 0 10px 0;
            font-size: 16px;
            font-weight: bold;
        }

        .total-row {
            font-weight: bold;
            background-color: #f8f9fa;
        }

        .page-break {
            page-break-before: always;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>Laporan Inventory Percetakan Nabila</h2>
        <p>Periode: {{ now()->format('d/m/Y') }}</p>
    </div>

    <!-- Laporan Stok Barang -->
    <div class="section-title">Laporan Stok Barang</div>
    <table>
        <thead>
            <tr>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Harga</th>
                <th>Total Nilai</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($stokBarang as $item)
                <tr>
                    <td>{{ $item->kode_barang }}</td>
                    <td>{{ $item->nama_barang }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>{{ number_format($item->jumlah, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->jumlah * $item->harga, 0, ',', '.') }}</td>
                    <td>
                        @if ($item->jumlah <= $item->minimum_stok)
                            Stok Menipis
                        @else
                            Stok Baik
                        @endif
                    </td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="5">Total Nilai Stok</td>
                <td colspan="2">Rp {{ number_format($totalNilaiStok, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Riwayat Barang Masuk -->
    <div class="section-title">Riwayat Barang Masuk</div>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($barangMasuk as $masuk)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($masuk->tanggal)->format('d/m/Y') }}</td>
                    <td>{{ $masuk->kode_barang }}</td>
                    <td>{{ $masuk->nama_barang }}</td>
                    <td>{{ number_format($masuk->jumlah, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="3">Total Barang Masuk</td>
                <td>{{ number_format($totalBarangMasuk, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Riwayat Barang Keluar -->
    <div class="section-title">Riwayat Barang Keluar</div>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($barangKeluar as $keluar)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($keluar->tanggal)->format('d/m/Y') }}</td>
                    <td>{{ $keluar->kode_barang }}</td>
                    <td>{{ $keluar->nama_barang }}</td>
                    <td>{{ number_format($keluar->jumlah, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="3">Total Barang Keluar</td>
                <td>{{ number_format($totalBarangKeluar, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
</body>

</html>
