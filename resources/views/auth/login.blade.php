<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Stationery Store</title>
    <style>
        /* Gaya Dasar */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }

        .session-status {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 1rem;
            border-radius: 8px;
            background: #4ecdc4;
            color: white;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .login-container {
            width: 100%;
            max-width: 400px;
            padding: 2rem;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
        }

        .login-container::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, #ff6b6b, #4ecdc4);
            opacity: 0.1;
            transform: rotate(45deg);
            z-index: 0;
        }

        .login-header {
            text-align: center;
            margin-bottom: 2rem;
            position: relative;
        }

        .login-header h1 {
            color: #2d3436;
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .login-header p {
            color: #636e72;
            font-size: 0.9rem;
        }

        .stationery-icons {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .stationery-icon {
            width: 40px;
            height: 40px;
            background: #f1f2f6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: #2d3436;
        }

        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #2d3436;
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 2px solid #e1e1e1;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            border-color: #4ecdc4;
            outline: none;
            box-shadow: 0 0 0 3px rgba(78,205,196,0.1);
        }

        .error-message {
            color: #ff6b6b;
            font-size: 0.85rem;
            margin-top: 0.5rem;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .remember-me input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: #4ecdc4;
        }

        .remember-me label {
            color: #636e72;
            font-size: 0.9rem;
        }

        .forgot-password {
            text-align: right;
            margin-bottom: 1.5rem;
        }

        .forgot-password a {
            color: #4ecdc4;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .forgot-password a:hover {
            color: #45b7b0;
        }

        /* Gaya Tombol */
        .btn {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            text-align: center;
            text-decoration: none;
        }
        .button-group {
            display: flex;
            gap: 1rem;
            justify-content: space-between;
            margin-top: 2rem;
        }


                /* Tombol Login */
        .btn-primary {
            background: #3498db; 
            color: white;
            margin-top: 1rem;
        }

        .btn-primary:hover {
            background: #2980b9;
        }

        /* Tombol Register */
        .btn-register {
            background: #27ae60; 
            color: white;
            margin-top: 1rem;
        }

        .btn-register:hover {
            background: #229954;
        }

        /* Tombol Cancel */
        .btn-cancel {
            background: #e74c3c; 
            color: white;
            margin-top: 1rem;
        }

        .btn-cancel:hover {
            background: #c0392b;
        }


        @media (max-width: 480px) {
            .login-container {
                margin: 1rem;
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>

    <!-- Session Status -->
    @if (session('status'))
        <div class="session-status">
            {{ session('status') }}
        </div>
    @endif

    <div class="login-container">
        <div class="login-header">
            <h1>Percetakan Nabila</h1>
            <p>Masuk ke akun Anda</p>
            <div class="stationery-icons">
                <div class="stationery-icon">📝</div>
                <div class="stationery-icon">✏️</div>
                <div class="stationery-icon">📚</div>
            </div>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div class="form-group">
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input 
                    id="email" 
                    type="email" 
                    name="email" 
                    :value="old('email')" 
                    required 
                    autofocus 
                    autocomplete="username"
                    placeholder="Masukkan email Anda"
                />
                <x-input-error :messages="$errors->get('email')" class="error-message" />
            </div>

            <!-- Password -->
            <div class="form-group">
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input 
                    id="password" 
                    type="password"
                    name="password"
                    required 
                    autocomplete="current-password"
                    placeholder="Masukkan password Anda"
                />
                <x-input-error :messages="$errors->get('password')" class="error-message" />
            </div>

            <div class="button-group">
            <button type="submit" class="btn btn-primary">
                {{ __('Log in') }}
            </button>

            <a href="{{ route('register') }}" class="btn btn-register">
                {{ __('Register') }}
            </a>

            <button type="button" class="btn btn-cancel" onclick="document.getElementById('email').value = ''; document.getElementById('password').value = ''; return false;">
                {{ __('Cancel') }}
            </button>
        </div>
        </form>
    </div>
</body>
</html>