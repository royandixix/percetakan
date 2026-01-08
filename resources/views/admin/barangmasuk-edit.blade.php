<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang Masuk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex items-center justify-center min-h-screen">
        <div class="bg-white p-8 rounded shadow-md w-full max-w-lg">
            <h1 class="text-2xl font-bold mb-6">Tambah Stock</h1>

            @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                {{ session('error') }}
            </div>
            @endif

            <form action="{{ route('barangmasuk.update', $barang->id) }}" method="POST">
    @csrf
    @method('PATCH')

    <!-- Hidden ID -->
    <div class="mb-4 hidden">
        <label for="id" class="block text-sm font-medium text-gray-700">ID</label>
        <input type="text" id="id" name="id" value="{{ old('id', $barang->id) }}" readonly
               class="mt-1 p-2 border rounded w-full bg-gray-50">
    </div>

    <!-- Hidden Kode Barang -->
    <div class="mb-4 hidden">
        <label for="kode_barang" class="block text-sm font-medium text-gray-700">Kode Barang</label>
        <input type="text" id="kode_barang" name="kode_barang" 
               value="{{ old('kode_barang', $barang->kode_barang) }}"
               class="mt-1 p-2 border rounded w-full @error('kode_barang') border-red-500 @enderror">
        @error('kode_barang')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Hidden Nama Barang -->
    <div class="mb-4 hidden">
        <label for="nama_barang" class="block text-sm font-medium text-gray-700">Nama Barang</label>
        <input type="text" id="nama_barang" name="nama_barang" 
               value="{{ old('nama_barang', $barang->nama_barang) }}"
               class="mt-1 p-2 border rounded w-full @error('nama_barang') border-red-500 @enderror">
        @error('nama_barang')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Hidden Tanggal -->
    <div class="mb-4 hidden">
        <label for="tanggal" class="block text-sm font-medium text-gray-700">Tanggal</label>
        <input type="date" id="tanggal" name="tanggal" 
               value="{{ old('tanggal', $barang->tanggal instanceof \Carbon\Carbon ? $barang->tanggal->format('Y-m-d') : $barang->tanggal) }}"
               class="mt-1 p-2 border rounded w-full @error('tanggal') border-red-500 @enderror">
        @error('tanggal')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Hidden Kategori -->
    <div class="mb-4 hidden">
        <label for="kategori" class="block text-sm font-medium text-gray-700">Kategori</label>
        <select name="kategori" id="kategori" class="mt-1 p-2 border rounded w-full @error('kategori') border-red-500 @enderror">
            <option value="">Pilih Kategori</option>
            @foreach($barang->tambahbarangmasuk()->pluck('kategori')->unique() as $category)
            <option value="{{ $category }}" {{ old('kategori', $barang->kategori) == $category ? 'selected' : '' }}>{{ $category }}</option>
            @endforeach
        </select>
        @error('kategori')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Input dan Label untuk Jumlah (Tampilkan) -->
    <div class="mb-4">
        <label for="jumlah" class="block text-sm font-medium text-gray-700">Jumlah</label>
        <input type="number" id="jumlah" name="jumlah" 
               value="{{ old('jumlah', $barang->jumlah) }}"
               class="mt-1 p-2 border rounded w-full @error('jumlah') border-red-500 @enderror">
        @error('jumlah')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Hidden Harga -->
    <div class="mb-6 hidden">
        <label for="harga" class="block text-sm font-medium text-gray-700">Harga</label>
        <input type="number" id="harga" name="harga" 
               value="{{ old('harga', $barang->harga) }}"
               class="mt-1 p-2 border rounded w-full @error('harga') border-red-500 @enderror">
        @error('harga')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex justify-between">
        <a href="{{ route('barangmasuk') }}" 
           class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
            Kembali
        </a>
        <button type="submit" 
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
            Simpan Perubahan
        </button>
    </div>
</form>

        </div>
    </div>
</body>
</html>