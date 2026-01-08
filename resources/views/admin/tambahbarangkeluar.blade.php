<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang Keluar</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto p-6">
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-bold mb-4">Tambah Barang Keluar</h2>
            
            <!-- Form -->
            <form action="{{ route('admin.barangkeluar') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="tanggal_keluar" class="block text-gray-700">Tanggal Keluar</label>
                    <input type="date" name="tanggal_keluar" id="tanggal_keluar" value="{{ old('tanggal_keluar') }}" class="w-full p-2 border rounded">
                    @error('tanggal_keluar') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>
                <div class="mb-4">
                    <label for="kode_barang" class="block text-gray-700">Kode Barang</label>
                    <select name="kode_barang" id="kode_barang" class="w-full p-2 border rounded">
                        <option value="">Pilih Kode Barang</option>
                        @foreach($stokBarang as $stok)
                            <option value="{{ $stok->kode_barang }}" {{ old('kode_barang') == $stok->kode_barang ? 'selected' : '' }}>
                                {{ $stok->kode_barang }} - {{ $stok->nama_barang }}
                            </option>
                        @endforeach
                    </select>
                    @error('kode_barang') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>
                <div class="mb-4">
                    <label for="nama_barang" class="block text-gray-700">Nama Barang</label>
                    <input type="text" name="nama_barang" id="nama_barang" value="{{ old('nama_barang') }}" class="w-full p-2 border rounded bg-gray-50" readonly>
                    @error('nama_barang') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>
                <div class="mb-4">
                    <label for="kategori" class="block text-gray-700">Kategori</label>
                    <input type="text" name="kategori" id="kategori" value="{{ old('kategori') }}" class="w-full p-2 border rounded bg-gray-50" readonly>
                    @error('kategori') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>
                <div class="mb-4">
                    <label for="jumlah_keluar" class="block text-gray-700">Jumlah Keluar</label>
                    <input type="number" name="jumlah_keluar" id="jumlah_keluar" value="{{ old('jumlah_keluar') }}" class="w-full p-2 border rounded">
                    <p class="text-sm text-gray-500 mt-1">Stok tersedia: <span id="stok_tersedia">0</span></p>
                    @error('jumlah_keluar') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>
                <div class="mb-4">
                    <label for="harga" class="block text-gray-700">Harga Satuan</label>
                    <input type="number" name="harga" id="harga" value="{{ old('harga') }}" class="w-full p-2 border rounded bg-gray-50" readonly>
                    @error('harga') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>
                <div class="mb-4">
                    <label for="tujuan" class="block text-gray-700">Tujuan</label>
                    <input type="text" name="tujuan" id="tujuan" value="{{ old('tujuan') }}" class="w-full p-2 border rounded">
                    @error('tujuan') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>
                <div class="mb-4">
                    <label for="status" class="block text-gray-700">Status</label>
                    <select name="status" id="status" class="w-full p-2 border rounded">
                        <option value="Pending" {{ old('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Selesai" {{ old('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                    @error('status') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>
                <div class="flex justify-end">
                    <a href="{{ route('admin.barangkeluar') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400 transition mr-2">
                        Batal
                    </a>
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Script to handle stock item selection and auto-fill
        document.getElementById('kode_barang').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const stokItems = @json($stokBarang);
            const selectedItem = stokItems.find(item => item.kode_barang === this.value);

            if (selectedItem) {
                document.getElementById('nama_barang').value = selectedItem.nama_barang;
                document.getElementById('kategori').value = selectedItem.kategori;
                document.getElementById('harga').value = selectedItem.harga;
                document.getElementById('stok_tersedia').textContent = selectedItem.jumlah;
            } else {
                document.getElementById('nama_barang').value = '';
                document.getElementById('kategori').value = '';
                document.getElementById('harga').value = '';
                document.getElementById('stok_tersedia').textContent = '0';
            }
        });

        // Validate quantity against available stock
        document.getElementById('jumlah_keluar').addEventListener('input', function() {
            const stokTersedia = parseInt(document.getElementById('stok_tersedia').textContent);
            if (this.value > stokTersedia) {
                alert('Jumlah keluar tidak boleh melebihi stok tersedia');
                this.value = stokTersedia;
            }
        });
    </script>
</body>
</html>