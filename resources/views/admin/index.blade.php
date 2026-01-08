<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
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

                    </li>
                    <li class="mb-2">
                        <a href="{{ route('stokbarang') }}" class="flex items-center p-2 rounded hover:bg-gray-700">
                            <i class="fas fa-warehouse mr-2"></i> Stok Barang
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('barangmasuk') }}" class="flex items-center p-2 rounded hover:bg-gray-700">
                            <i class="fas fa-plus mr-2"></i> Barang Masuk
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('barangkeluar') }}" class="flex items-center p-2 rounded hover:bg-gray-700">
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
                <!-- Hidden Logout Form -->
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 ml-64">
            <div class="bg-blue-600 p-4 flex justify-between items-center">
                <h2 class="text-white text-xl">Dashboard</h2>
                <div class="flex items-center">
                    <p class="text-white">Welcome, Admin!</p>
                </div>
            </div>

            <!-- Statistics -->
            <div class="p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-green-500 p-4 rounded shadow">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-2xl">{{ $totalStokBarang }}</p>
                            <p>Stok Barang</p>
                        </div>
                        <i class="fas fa-warehouse fa-2x"></i>
                    </div>
                    <a href="{{ route('stokbarang') }}" class="text-white mt-4 inline-block">More info <i
                            class="fas fa-arrow-circle-right"></i></a>
                </div>

                <div class="bg-pink-500 p-4 rounded shadow">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-2xl">{{ $totalBarangMasuk }}</p>
                            <p>Barang Masuk</p>
                        </div>
                        <i class="fas fa-plus fa-2x"></i>
                    </div>
                    <a href="{{ route('barangmasuk') }}" class="text-white mt-4 inline-block">More info <i
                            class="fas fa-arrow-circle-right"></i></a>
                </div>

                <div class="bg-gray-400 p-4 rounded shadow">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-2xl">{{ $totalBarangKeluar }}</p>
                            <p>Barang Keluar</p>
                        </div>
                        <i class="fas fa-minus fa-2x"></i>
                    </div>
                    <a href="{{ route('barangkeluar') }}" class="text-white mt-4 inline-block">More info <i
                            class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
