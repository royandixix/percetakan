<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang Keluar - Percetakan Nabila</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
    <script>
        // Fungsi untuk update field berdasarkan kode barang
        function updateFields(data) {
            const namaBarangField = document.querySelector('input[name="nama_barang"]');
            const kategoriField = document.querySelector('input[name="kategori"]');
            const hargaField = document.querySelector('input[name="harga"]');

            if (data) {
                namaBarangField.value = data.nama || '';
                kategoriField.value = data.kategori || '';
                hargaField.value = data.harga || '';
            } else {
                namaBarangField.value = '';
                kategoriField.value = '';
                hargaField.value = '';
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const kodeBarangSelect = document.querySelector('select[name="kode_barang"]');
            if (kodeBarangSelect) {
                kodeBarangSelect.addEventListener('change', () => {
                    const selectedOption = kodeBarangSelect.options[kodeBarangSelect.selectedIndex];
                    const data = {
                        nama: selectedOption.getAttribute('data-nama'),
                        kategori: selectedOption.getAttribute('data-kategori'),
                        harga: selectedOption.getAttribute('data-harga'),
                    };
                    updateFields(data);
                });
            }
        });
    </script>
</head>

<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <div class="fixed w-64 bg-gray-800 text-white h-screen overflow-y-auto">
            <div class="p-4">
                <h1 class="text-xl font-bold">Percetakan Nabila</h1>
                <p class="text-green-500 mt-2">Admin Panel</p>
            </div>
            <nav class="p-4">
                <ul>
                    <li class="mb-2">
                        <a href="{{ route('dashboard') }}" class="flex items-center p-2 rounded hover:bg-gray-700">
                            <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('stokbarang.index') }}" class="flex items-center p-2 rounded hover:bg-gray-700">
                            <i class="fas fa-warehouse mr-2"></i> Stok Barang
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('barangmasuk.index') }}" class="flex items-center p-2 rounded hover:bg-gray-700">
                            <i class="fas fa-plus mr-2"></i> Barang Masuk
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('barangkeluar.index') }}" class="flex items-center p-2 rounded hover:bg-gray-700 bg-gray-700">
                            <i class="fas fa-minus mr-2"></i> Barang Keluar
                        </a>
                    </li>
                </ul>
            </nav>
            <!-- Logout -->
            <div class="p-4">
                <a href="{{ route('logout') }}" 
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();" 
                   class="flex items-center p-2 text-red-500 rounded hover:bg-gray-700">
                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 ml-64 p-6">
            <h2 class="text-2xl font-bold mb-4">Tambah Barang Keluar</h2>

            <!-- Error Notification -->
            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('barangkeluar.store') }}" method="POST">
                @csrf
                <div class="grid grid-cols-2 gap-6">
                    <!-- ID -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">ID</label>
                        <input type="text" name="id" value="{{ old('id') }}"
                            class="w-full p-2 border rounded" maxlength="20" required>
                    </div>

                    <!-- Kode Barang -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kode Barang</label>
                        <select name="kode_barang"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            required>
                            <option value="">Pilih Kode Barang</option>
                            @foreach ($barangMasuk as $barang)
                                <option value="{{ $barang->kode_barang }}" 
                                        data-nama="{{ $barang->nama_barang }}"
                                        data-kategori="{{ $barang->kategori }}" 
                                        data-harga="{{ $barang->harga }}">
                                    {{ $barang->kode_barang }} - {{ $barang->nama_barang }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Tanggal Keluar -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tanggal Keluar</label>
                        <input type="date" name="tanggal" value="{{ old('tanggal') }}"
                            class="w-full p-2 border rounded" required>
                    </div>

                    <!-- Nama Barang -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Barang</label>
                        <input type="text" name="nama_barang"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            readonly>
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kategori</label>
                        <input type="text" name="kategori"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            readonly>
                    </div>

                    <!-- Jumlah Keluar -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Jumlah Keluar</label>
                        <input type="number" name="jumlah" value="{{ old('jumlah') }}"
                            class="w-full p-2 border rounded" min="1" required>
                    </div>

                    <!-- Harga -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Harga Satuan</label>
                        <input type="number" name="harga"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            readonly>
                    </div>

                    <!-- Tujuan -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tujuan</label>
                        <input type="text" name="tujuan" value="{{ old('tujuan') }}"
                            class="w-full p-2 border rounded" maxlength="100" required>
                    </div>
                </div>

                <!-- Actions -->
                <div class="mt-6 flex justify-end space-x-3">
                    <a href="{{ route('barangkeluar.index') }}"
                        class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400">
                        Batal
                    </a>
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
