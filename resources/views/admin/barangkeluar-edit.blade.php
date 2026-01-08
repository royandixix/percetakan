<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang Keluar</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex items-center justify-center min-h-screen">
        <div class="bg-white p-8 rounded shadow-md w-full max-w-lg">
            <h1 class="text-2xl font-bold mb-6">Edit Barang Keluar</h1>
            <form action="{{ route('barangkeluar.update', $barang->id) }}" method="POST">
    @csrf
    @method('PATCH')
                <div class="mb-4">
                    <label for="id" class="block text-sm font-medium text-gray-700">ID</label>
                    <input type="text" id="id" name="id" value="{{ old('id', $barang->id) }}" class="mt-1 p-2 border rounded w-full">
                </div>
                <div class="mb-4">
                    <label for="kode_barang" class="block text-sm font-medium text-gray-700">Kode Barang</label>
                    <input type="text" id="kode_barang" name="kode_barang" value="{{ old('kode_barang', $barang->kode_barang) }}" class="mt-1 p-2 border rounded w-full">
                </div>
                <div class="mb-4">
                    <label for="nama_barang" class="block text-sm font-medium text-gray-700">Nama Barang</label>
                    <input type="text" id="nama_barang" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" class="mt-1 p-2 border rounded w-full">
                </div>
                <div class="mb-4">
                    <label for="tanggal_keluar" class="block text-sm font-medium text-gray-700">Tanggal Keluar</label>
                    <input type="date" id="tanggal_keluar" name="tanggal_keluar" 
                           value="{{ old('tanggal_keluar', $barang->tanggal_keluar instanceof \Carbon\Carbon ? $barang->tanggal_keluar->format('Y-m-d') : $barang->tanggal_keluar) }}" 
                           class="mt-1 p-2 border rounded w-full">
                </div>
                <div class="mb-4">
                    <label for="kategori" class="block text-sm font-medium text-gray-700">Kategori</label>
                    <input type="text" id="kategori" name="kategori" value="{{ old('kategori', $barang->kategori) }}" class="mt-1 p-2 border rounded w-full">
                </div>
                <div class="mb-4">
                    <label for="jumlah_keluar" class="block text-sm font-medium text-gray-700">Jumlah Keluar</label>
                    <input type="number" id="jumlah_keluar" name="jumlah_keluar" value="{{ old('jumlah_keluar', $barang->jumlah_keluar) }}" class="mt-1 p-2 border rounded w-full">
                </div>
                <div class="mb-4">
                    <label for="harga" class="block text-sm font-medium text-gray-700">Harga</label>
                    <input type="number" id="harga" name="harga" value="{{ old('harga', $barang->harga) }}" class="mt-1 p-2 border rounded w-full">
                </div>
                <div class="mb-4">
                    <label for="tujuan" class="block text-sm font-medium text-gray-700">Tujuan</label>
                    <input type="text" id="tujuan" name="tujuan" value="{{ old('tujuan', $barang->tujuan) }}" class="mt-1 p-2 border rounded w-full">
                </div>
                <div class="mb-4">
                    <label for="keterangan" class="block text-sm font-medium text-gray-700">Keterangan</label>
                    <textarea id="keterangan" name="keterangan" class="mt-1 p-2 border rounded w-full" rows="3">{{ old('keterangan', $barang->keterangan) }}</textarea>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>