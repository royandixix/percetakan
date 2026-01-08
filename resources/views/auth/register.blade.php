<!DOCTYPE html>
<html>
<head>
    <title>Percetakan Nabila - Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-lg shadow-lg w-96">
        <h1 class="text-2xl font-bold text-center mb-4">Percetakan Nabila</h1>
        <p class="text-center mb-6">Buat akun baru Anda</p>
        <div class="flex justify-center mb-6">
            <i class="fas fa-file-alt text-3xl mx-2"></i>
            <i class="fas fa-pencil-alt text-3xl mx-2"></i>
            <i class="fas fa-folder-open text-3xl mx-2"></i>
        </div>
        
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <!-- Name -->
            <div class="mb-4">
                <label class="block text-gray-700 mb-2" for="name">Nama</label>
                <input 
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-teal-500" 
                    type="text" 
                    id="name" 
                    name="name"
                    value="{{ old('name') }}"
                    required 
                    autofocus 
                    autocomplete="name"
                    placeholder="Masukkan nama Anda">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label class="block text-gray-700 mb-2" for="email">Email</label>
                <input 
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-teal-500" 
                    type="email" 
                    id="email" 
                    name="email"
                    value="{{ old('email') }}"
                    required 
                    autocomplete="email"
                    placeholder="Masukkan email Anda">
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label class="block text-gray-700 mb-2" for="password">Password</label>
                <input 
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-teal-500" 
                    type="password" 
                    id="password"
                    name="password"
                    required 
                    autocomplete="new-password"
                    placeholder="Masukkan password Anda">
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="mb-6">
                <label class="block text-gray-700 mb-2" for="password_confirmation">Konfirmasi Password</label>
                <input 
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-teal-500" 
                    type="password" 
                    id="password_confirmation"
                    name="password_confirmation"
                    required 
                    autocomplete="new-password"
                    placeholder="Konfirmasi password Anda">
                @error('password_confirmation')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between mb-4">
                <a class="text-sm text-gray-600 hover:text-gray-900 hover:underline" href="{{ route('login') }}">
                    Sudah punya akun?
                </a>
            </div>

            <div class="flex justify-between">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg transition duration-200">
                    Register
                </button>
                
                <a href="{{ route('login') }}" class="bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded-lg transition duration-200">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</body>
</html>