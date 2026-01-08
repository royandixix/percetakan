<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah ATK - Percetakan Nabila</title>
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
                    <a href="#"
                        class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 rounded-lg transition-colors">
                        <i class="fas fa-tachometer-alt w-5"></i>
                        <span class="ml-3">Dashboard</span>
                    </a>
                    <a href="#" class="flex items-center px-4 py-3 bg-blue-600 text-white rounded-lg">
                        <i class="fas fa-box w-5"></i>
                        <span class="ml-3">Stok ATK</span>
                    </a>
                    <a href="#"
                        class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 rounded-lg transition-colors">
                        <i class="fas fa-inbox w-5"></i>
                        <span class="ml-3">Barang Masuk</span>
                    </a>
                    <a href="#"
                        class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 rounded-lg transition-colors">
                        <i class="fas fa-external-link-alt w-5"></i>
                        <span class="ml-3">Barang Keluar</span>
                    </a>
                </div>
            </nav>

            <div class="absolute bottom-0 w-full border-t border-gray-700 p-4">
                <a href="#"
                    class="flex items-center px-4 py-3 text-red-400 hover:bg-gray-700 rounded-lg transition-colors">
                    <i class="fas fa-sign-out-alt w-5"></i>
                    <span class="ml-3">Logout</span>
                </a>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="flex-1 ml-64">
            <!-- Top Bar -->
            <div class="bg-white shadow">
                <div class="flex items-center justify-between px-6 py-4">
                    <div class="flex items-center space-x-4">
                        <h1 class="text-2xl font-bold text-gray-800">Tambah ATK Baru</h1>
                        <span class="text-gray-400">|</span>
                        <p class="text-gray-500" id="currentDateTime"></p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <button class="flex items-center px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50"
                            onclick="history.back()">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Kembali
                        </button>
                    </div>
                </div>
            </div>

            <!-- Form Section -->
            <!-- Form Section -->
            <div class="p-6">
                <div class="max-w-4xl mx-auto bg-white rounded-lg shadow">
                    <form action="{{ route('stokbarang.store') }}" method="POST" class="p-6" id="atkForm">
                        @csrf

                        <!-- Error Messages -->
                        @if ($errors->any())
                            <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Success Message -->
                        @if (session('success'))
                            <div
                                class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                                {{ session('success') }}
                            </div>
                        @endif

                        <!-- Form Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Kode ATK -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Kode ATK <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="kode_barang" required value="{{ old('kode_barang') }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('kode_barang') border-red-500 @enderror">
                                @error('kode_barang')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Nama Barang -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Nama Barang <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="nama_barang" required value="{{ old('nama_barang') }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama_barang') border-red-500 @enderror">
                                @error('nama_barang')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Kategori -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Kategori <span class="text-red-500">*</span>
                                </label>
                                <select name="kategori" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('kategori') border-red-500 @enderror">
                                    <option value="">Pilih Kategori</option>
                                    <option value="Alat Tulis" {{ old('kategori') == 'Alat Tulis' ? 'selected' : '' }}>
                                        Alat Tulis</option>
                                    <option value="kertas" {{ old('kategori') == 'Kertas' ? 'selected' : '' }}>Kertas
                                    </option>
                                    <option value="file_organizer"
                                        {{ old('kategori') == 'file_organizer' ? 'selected' : '' }}>File Organizer
                                    </option>
                                </select>
                                @error('kategori')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Jumlah -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Jumlah <span class="text-red-500">*</span>
                                </label>
                                <input type="number" name="jumlah" required min="0"
                                    value="{{ old('jumlah') }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('jumlah') border-red-500 @enderror">
                                @error('jumlah')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Harga -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Harga Satuan <span class="text-red-500">*</span>
                                </label>
                                <input type="number" name="harga" required min="0"
                                    value="{{ old('harga') }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('harga') border-red-500 @enderror">
                                @error('harga')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Minimum Stok -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Minimum Stok <span class="text-red-500">*</span>
                                </label>
                                <input type="number" name="minimum_stok" required min="0"
                                    value="{{ old('minimum_stok') }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('minimum_stok') border-red-500 @enderror">
                                @error('minimum_stok')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Tanggal Kadaluarsa -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Tanggal Kadaluarsa
                                </label>
                                <input type="date" name="tanggal_kadaluarsa"
                                    value="{{ old('tanggal_kadaluarsa') }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                            <!-- Supplier -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Supplier
                                </label>
                                <input type="text" name="supplier" value="{{ old('supplier') }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex justify-end space-x-4 mt-6">
                            <a href="{{ route('stokbarang.index') }}"
                                class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500">
                                <i class="fas fa-times mr-2"></i>
                                Batal
                            </a>
                            <button type="submit"
                                class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <i class="fas fa-save mr-2"></i>
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <script>
                // Update current date and time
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

                // Update time every minute
                updateDateTime();
                setInterval(updateDateTime, 60000);
            </script>
</body>

</html>
