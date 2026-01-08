<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang Masuk - Percetakan Nabila</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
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
                        <a href="{{ route('barangmasuk.index') }}" class="flex items-center p-2 rounded hover:bg-gray-700 bg-gray-700">
                            <i class="fas fa-plus mr-2"></i> Barang Masuk
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('barangkeluar.index') }}" class="flex items-center p-2 rounded hover:bg-gray-700">
                            <i class="fas fa-minus mr-2"></i> Barang Keluar
                        </a>
                    </li>
                </ul>
            </nav>
            <!-- Logout Button -->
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
        <div class="flex-1 ml-64">
            <!-- Header -->
            <div class="bg-blue-600 p-4 flex justify-between items-center">
                <h1 class="text-white text-xl font-bold">Tambah Barang Masuk</h1>
                <div class="flex items-center">
                    <p class="text-white mr-4">{{ Auth::user()->name }}</p>
                </div>
            </div>

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative m-4" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form Content -->
            <div class="p-6">
                <div class="bg-white shadow-md rounded-lg p-6">
                    <form action="{{ route('barangmasuk.store') }}" method="POST">
                        @csrf

                        <!-- Kode Barang dengan datalist -->
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="kode_barang">
                                Kode Barang
                            </label>
                            <input list="kode_barang_list" name="kode_barang" id="kode_barang"
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                required>
                            <datalist id="kode_barang_list">
                                @foreach ($stokBarang as $item)
                                    <option value="{{ $item->kode_barang }}" data-nama="{{ $item->nama_barang }}"
                                        data-kategori="{{ $item->kategori }}" data-harga="{{ $item->harga }}">
                                        {{ $item->kode_barang }} - {{ $item->nama_barang }}
                                    </option>
                                @endforeach
                            </datalist>
                        </div>

                        <!-- Nama Barang -->
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="nama_barang">
                                Nama Barang
                            </label>
                            <input type="text" name="nama_barang" id="nama_barang"
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 bg-gray-100"
                                readonly>
                        </div>

                        <!-- Kategori -->
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="kategori">
                                Kategori
                            </label>
                            <input type="text" name="kategori" id="kategori"
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 bg-gray-100"
                                readonly>
                        </div>

                        <!-- Jumlah -->
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="jumlah">
                                Jumlah
                            </label>
                            <input type="number" name="jumlah" id="jumlah" min="1"
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                required>
                        </div>

                        <!-- Tanggal -->
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="tanggal">
                                Tanggal
                            </label>
                            <input type="date" name="tanggal" id="tanggal"
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                required>
                        </div>

                        <!-- Harga -->
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="harga">
                                Harga
                            </label>
                            <input type="number" name="harga" id="harga"
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 bg-gray-100"
                                readonly>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex items-center justify-between">
                            <button type="submit"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Simpan
                            </button>
                            <a href="{{ route('barangmasuk.index') }}"
                                class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- JS untuk otomatis isi nama, kategori, harga -->
    <script>
        document.getElementById('kode_barang').addEventListener('input', function() {
            const datalist = document.getElementById('kode_barang_list');
            const input = this.value;
            const option = Array.from(datalist.options).find(option => option.value === input);

            if (option) {
                document.getElementById('nama_barang').value = option.dataset.nama || '';
                document.getElementById('kategori').value = option.dataset.kategori || '';
                document.getElementById('harga').value = option.dataset.harga || '';
            } else {
                document.getElementById('nama_barang').value = '';
                document.getElementById('kategori').value = '';
                document.getElementById('harga').value = '';
            }
        });
    </script>
</body>

</html>
