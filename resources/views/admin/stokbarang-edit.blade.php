<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Stok Barang - Percetakan Nabila</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gray-50">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <div class="fixed w-64 bg-gray-800 text-white h-screen overflow-y-auto">
            <div class="p-6 border-b border-gray-700">
                <h1 class="text-2xl font-bold">Percetakan Nabila</h1>
                <div class="flex items-center mt-2">
                    <span class="w-2 h-2 bg-green-400 rounded-full"></span>
                    <p class="text-green-400 ml-2">Admin Panel</p>
                </div>
            </div>

            <nav class="mt-6">
                <div class="px-4 space-y-2">
                    <a href="{{ route('dashboard') }}"
                        class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 rounded-lg transition-colors">
                        <i class="fas fa-tachometer-alt w-5"></i>
                        <span class="ml-3">Dashboard</span>
                    </a>
                    <!-- Ganti route stokbarang jadi stokbarang.index -->
                    <a href="{{ route('stokbarang.index') }}"
                        class="flex items-center px-4 py-3 text-white bg-gray-700 rounded-lg">
                        <i class="fas fa-box w-5"></i>
                        <span class="ml-3">Stok ATK</span>
                    </a>
                    <a href="{{ route('barangmasuk.index') }}"
                        class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 rounded-lg transition-colors">
                        <i class="fas fa-inbox w-5"></i>
                        <span class="ml-3">Barang Masuk</span>
                    </a>
                    <a href="{{ route('barangkeluar.index') }}"
                        class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 rounded-lg transition-colors">
                        <i class="fas fa-external-link-alt w-5"></i>
                        <span class="ml-3">Barang Keluar</span>
                    </a>
                </div>
            </nav>

            <div class="absolute bottom-0 w-full border-t border-gray-700 p-4">
                <a href="{{ route('logout') }}"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                    class="flex items-center px-4 py-3 text-red-400 hover:bg-gray-700 rounded-lg transition-colors">
                    <i class="fas fa-sign-out-alt w-5"></i>
                    <span class="ml-3">Logout</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="flex-1 ml-64">
            <!-- Top Bar -->
            <div class="bg-white shadow">
                <div class="flex items-center justify-between px-6 py-4">
                    <div class="flex items-center space-x-4">
                        <h1 class="text-2xl font-bold text-gray-800">Edit Stok Barang</h1>
                        <span class="text-gray-400">|</span>
                        <p class="text-gray-500" id="currentDateTime"></p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <!-- Ganti route stokbarang jadi stokbarang.index -->
                        <a href="{{ route('stokbarang.index') }}"
                            class="flex items-center px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Kembali
                        </a>
                    </div>
                </div>
            </div>

            <!-- Form Content -->
            <div class="p-6">
                <div class="bg-white rounded-lg shadow-md p-6 max-w-4xl mx-auto">
                    @if (session('success'))
                        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('stokbarang.update', $stokBarang->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="grid grid-cols-2 gap-6">
                            <div class="col-span-1">
                                <div class="mb-4">
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="kode_barang">
                                        Kode Barang
                                    </label>
                                    <input type="text" name="kode_barang" id="kode_barang"
                                        value="{{ $stokBarang->kode_barang }}"
                                        class="shadow-sm appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        readonly>
                                </div>

                                <div class="mb-4">
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="nama_barang">
                                        Nama Barang
                                    </label>
                                    <input type="text" name="nama_barang" id="nama_barang"
                                        value="{{ $stokBarang->nama_barang }}"
                                        class="shadow-sm appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>

                                <div class="mb-4">
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="kategori">
                                        Kategori
                                    </label>
                                    <select name="kategori" id="kategori"
                                        class="shadow-sm appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        <option value="Alat Tulis"
                                            {{ $stokBarang->kategori == 'Alat Tulis' ? 'selected' : '' }}>
                                            Alat Tulis
                                        </option>
                                        <option value="Kertas"
                                            {{ $stokBarang->kategori == 'Kertas' ? 'selected' : '' }}>
                                            Kertas
                                        </option>
                                        <option value="File Organizer"
                                            {{ $stokBarang->kategori == 'File Organizer' ? 'selected' : '' }}>
                                            File Organizer
                                        </option>
                                    </select>
                                </div>

                                <div class="mb-4">
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="jumlah">
                                        Jumlah Stok
                                    </label>
                                    <input type="number" name="jumlah" id="jumlah"
                                        value="{{ $stokBarang->jumlah }}"
                                        class="shadow-sm appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                            </div>

                            <div class="col-span-1">
                                <div class="mb-4">
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="minimum_stok">
                                        Minimum Stok
                                    </label>
                                    <input type="number" name="minimum_stok" id="minimum_stok"
                                        value="{{ $stokBarang->minimum_stok }}"
                                        class="shadow-sm appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>

                                <div class="mb-4">
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="harga">
                                        Harga
                                    </label>
                                    <input type="number" name="harga" id="harga"
                                        value="{{ $stokBarang->harga }}"
                                        class="shadow-sm appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>

                                <div class="mb-4">
                                    <label class="block text-gray-700 text-sm font-bold mb-2"
                                        for="tanggal_kadaluarsa">
                                        Tanggal Kadaluarsa
                                    </label>
                                    <input type="date" name="tanggal_kadaluarsa" id="tanggal_kadaluarsa"
                                        value="{{ $stokBarang->tanggal_kadaluarsa }}"
                                        class="shadow-sm appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>

                                <div class="mb-4">
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="supplier">
                                        Supplier
                                    </label>
                                    <input type="text" name="supplier" id="supplier"
                                        value="{{ $stokBarang->supplier }}"
                                        class="shadow-sm appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end space-x-4 mt-6">
                            <!-- Ganti route stokbarang jadi stokbarang.index -->
                            <a href="{{ route('stokbarang.index') }}"
                                class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition-colors">
                                Batal
                            </a>
                            <button type="submit"
                                class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition-colors">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        function updateDateTime() {
            const now = new Date();
            const options = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            };
            document.getElementById('currentDateTime').textContent = now.toLocaleDateString('id-ID', options);
        }

        updateDateTime();
        setInterval(updateDateTime, 60000);
    </script>
</body>

</html>
