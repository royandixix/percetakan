<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang Masuk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto p-6">
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-bold mb-4">Tambah Barang Masuk</h2>
            
            <!-- Form -->
            <form action="{{ route('admin.barangmasuk') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="tanggal" class="block text-gray-700">Tanggal</label>
                    <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal') }}" class="w-full p-2 border rounded">
                    @error('tanggal') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>
                <div class="mb-4">
                    <label for="kode_barang" class="block text-gray-700">Kode Barang</label>
                    <input type="text" name="kode_barang" id="kode_barang" value="{{ old('kode_barang') }}" class="w-full p-2 border rounded">
                    @error('kode_barang') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>
                <div class="mb-4">
                    <label for="nama_barang" class="block text-gray-700">Nama Barang</label>
                    <input type="text" name="nama_barang" id="nama_barang" value="{{ old('nama_barang') }}" class="w-full p-2 border rounded">
                    @error('nama_barang') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>
                <div class="mb-4">
                    <label for="kategori" class="block text-gray-700">Kategori</label>
                    <input type="text" name="kategori" id="kategori" value="{{ old('kategori') }}" class="w-full p-2 border rounded">
                    @error('kategori') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>
                <div class="mb-4">
                    <label for="jumlah" class="block text-gray-700">Jumlah</label>
                    <input type="number" name="jumlah" id="jumlah" value="{{ old('jumlah') }}" class="w-full p-2 border rounded">
                    @error('jumlah') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>
                <div class="mb-4">
                    <label for="harga_satuan" class="block text-gray-700">Harga Satuan</label>
                    <input type="number" name="harga_satuan" id="harga_satuan" value="{{ old('harga_satuan') }}" class="w-full p-2 border rounded">
                    @error('harga_satuan') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>
                <div class="mb-4">
                    <label for="tempat_penyimpanan" class="block text-gray-700">Tempat Penyimpanan</label>
                    <input type="text" name="tempat_penyimpanan" id="tempat_penyimpanan" value="{{ old('tempat_penyimpanan') }}" class="w-full p-2 border rounded">
                    @error('tempat_penyimpanan') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
