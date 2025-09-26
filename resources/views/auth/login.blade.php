<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Vite CSS and JS -->

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #1a202c;
            /* Warna latar belakang gelap */
            color: #e2e8f0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }

        .login-card {
            background: #2d3748;
            /* Warna card yang lebih gelap */
            border-radius: 12px;
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.2);
            padding: 40px;
            text-align: center;
            max-width: 500px;
            width: 100%;
        }

        .login-title {
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            color: #63b3ed;
            /* Warna biru yang menarik */
        }

        .form-group.mb-3 {
            /* Menggunakan Flexbox untuk menyelaraskan label dan input */
            display: flex;
            flex-direction: column;
            /* Tata letak default (vertikal) */
            align-items: flex-start;
            margin-bottom: 1.5rem !important;
        }

        @media (min-width: 640px) {

            /* Untuk tampilan desktop/tablet */
            .form-group.mb-3 {
                flex-direction: row;
                /* Tata letak horizontal */
                align-items: center;
            }

            .form-label {
                flex: 1;
                /* Memberikan porsi yang sama pada label */
                min-width: 150px;
            }
        }

        .form-label {
            color: #e2e8f0;
            text-align: left;
            display: block;
            margin-top: 1rem;
            margin-bottom: 0.5rem;
        }

        .form-control {
            background-color: #4a5568;
            border: 1px solid #718096;
            color: #e2e8f0;
        }

        .form-control:focus {
            background-color: #4a5568;
            border-color: #63b3ed;
            box-shadow: 0 0 0 0.25rem rgba(99, 179, 237, 0.25);
            color: #e2e8f0;
        }

        .btn-login {
            background-image: linear-gradient(to right, #63b3ed 0%, #4299e1 100%);
            color: white;
            font-weight: 600;
            border: none;
            padding: 1rem 2.5rem;
            border-radius: 50px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 1px 3px rgba(0, 0, 0, 0.08);
            width: 100%;
            margin-top: 2rem;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 14px rgba(0, 0, 0, 0.2), 0 3px 6px rgba(0, 0, 0, 0.12);
            color: white;
        }

        .register-link {
            color: #63b3ed;
            text-decoration: none;
            font-weight: 600;
        }

        .form-group.mb-3 {
            margin-bottom: 1.5rem !important;
            /* Menambah jarak antar input */
        }
    </style>
</head>

<body>
    <div class="login-card">
        <h1 class="login-title">Login</h1>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <!-- Username/Email -->
            <div class="form-group mb-3">
                <label for="username" class="form-label text-start d-block">Username</label>
                <input type="text" class="form-control" id="username" name="username" value="{{ old('username') }}" required autofocus>
                @error('username')
                <div class="text-danger mt-2 text-start">{{ $message }}</div>
                @enderror
            </div>
            <!-- Password -->
            <div class="form-group mb-3">
                <label for="password" class="form-label text-start d-block">Password</label>
                <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password">
                @error('password')
                <div class="text-danger mt-2 text-start">{{ $message }}</div>
                @enderror
            </div>
            <!-- Remember Me Checkbox -->
            <div class="form-check text-start mb-3">
                <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                <label class="form-check-label" for="remember_me">
                    Remember me
                </label>
            </div>
            <button type="submit" class="btn btn-login">
                Login
            </button>
        </form>

        <div class="mt-4">
            <a href="{{ route('register') }}" class="register-link">Belum terdaftar? Register</a>
        </div>
    </div>
</body>

</html>