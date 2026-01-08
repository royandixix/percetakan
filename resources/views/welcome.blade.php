<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Warehouse Management</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>

<body class="font-sans antialiased bg-gray-50">
    <div class="relative min-h-screen">
        <!-- Navigation -->
        <header class="bg-white shadow">
            <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <div class="flex items-center">
                    <i class="fas fa-boxes text-blue-600 text-2xl mr-2"></i>
                    <span class="text-2xl font-bold text-gray-900">WarehouseHub</span>
                </div>

                @if (Route::has('login'))
                    <div class="-mx-3 flex items-center">
                        @auth
                            <a href="{{ url('/dashboard') }}"
                                class="rounded-md px-4 py-2 text-gray-700 hover:bg-gray-100 transition">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                                class="rounded-md px-4 py-2 text-gray-700 hover:bg-gray-100 transition">
                                Login
                            </a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                    class="rounded-md px-4 py-2 bg-blue-600 text-white hover:bg-blue-700 transition ml-3">
                                    Register
                                </a>
                            @endif
                        @endauth
                    </div>
                @endif
            </nav>
        </header>

        <!-- Hero Section -->
        <div class="pt-20 pb-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                    Smart Warehouse Management
                </h1>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Streamline your inventory, optimize storage, and boost efficiency with our comprehensive solution
                </p>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <i class="fas fa-box text-blue-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-500">Total Items</p>
                            <h3 class="text-2xl font-bold">10,234</h3>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-green-100 rounded-lg">
                            <i class="fas fa-chart-line text-green-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-500">Stock Value</p>
                            <h3 class="text-2xl font-bold">$1.2M</h3>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-yellow-100 rounded-lg">
                            <i class="fas fa-exclamation-triangle text-yellow-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-500">Low Stock</p>
                            <h3 class="text-2xl font-bold">23</h3>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-purple-100 rounded-lg">
                            <i class="fas fa-truck text-purple-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-500">Shipments</p>
                            <h3 class="text-2xl font-bold">156</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Grid -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-start gap-4">
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <i class="fas fa-box-open text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold mb-2">Inventory Management</h3>
                            <p class="text-gray-600">Real-time tracking of stock levels, automated reordering, and
                                detailed product categorization.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-start gap-4">
                        <div class="p-3 bg-green-100 rounded-lg">
                            <i class="fas fa-chart-bar text-green-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold mb-2">Analytics & Reports</h3>
                            <p class="text-gray-600">Comprehensive reporting tools and analytics for data-driven
                                decision making.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-start gap-4">
                        <div class="p-3 bg-yellow-100 rounded-lg">
                            <i class="fas fa-barcode text-yellow-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold mb-2">Barcode Scanning</h3>
                            <p class="text-gray-600">Efficient product tracking and inventory management with barcode
                                technology.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-start gap-4">
                        <div class="p-3 bg-purple-100 rounded-lg">
                            <i class="fas fa-mobile-alt text-purple-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold mb-2">Mobile Access</h3>
                            <p class="text-gray-600">Manage your warehouse on the go with our mobile-friendly interface.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="bg-blue-600 py-16 mt-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-3xl font-bold text-white mb-4">Ready to Optimize Your Warehouse?</h2>
                <p class="text-xl text-blue-100 mb-8">Start your free trial today and experience the difference.</p>
                <a href="{{ route('register') }}"
                    class="inline-block px-8 py-3 bg-white text-blue-600 rounded-lg hover:bg-blue-50 transition-colors text-lg font-semibold">
                    Get Started
                </a>
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-white mt-12 py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-gray-600">
                Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})
            </div>
        </footer>
    </div>
</body>

</html>
