<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Vite CSS and JS -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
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

        .register-card {
            background: #2d3748;
            /* Warna card yang lebih gelap */
            border-radius: 12px;
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.2);
            padding: 40px;
            text-align: center;
            max-width: 500px;
            width: 100%;
        }

        .register-title {
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            color: #4fd1c5;
            /* Warna turquoise yang menarik */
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
            border-color: #4fd1c5;
            box-shadow: 0 0 0 0.25rem rgba(79, 209, 197, 0.25);
            color: #e2e8f0;
        }

        .btn-register {
            background-image: linear-gradient(to right, #4fd1c5 0%, #319795 100%);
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

        .btn-register:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 14px rgba(0, 0, 0, 0.2), 0 3px 6px rgba(0, 0, 0, 0.12);
            color: white;
        }

        .login-link {
            color: #4fd1c5;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <div class="register-card">
        <h1 class="register-title">Register</h1>
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- NIM -->
            <div class="form-group mb-3">
                <label for="nim" class="form-label text-start d-block">NIM</label>
                <input type="text" class="form-control" id="nim" name="nim" value="{{ old('nim') }}" required autofocus>
                @error('nim')
                <div class="text-danger mt-2 text-start">{{ $message }}</div>
                @enderror
            </div>

            <!-- Nama Lengkap -->
            <div class="form-group mb-3">
                <label for="name" class="form-label text-start d-block">Nama Lengkap</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                @error('name')
                <div class="text-danger mt-2 text-start">{{ $message }}</div>
                @enderror
            </div>

            <!-- Tempat Lahir -->
            <div class="form-group mb-3">
                <label for="tempat_lahir" class="form-label text-start d-block">Tempat Lahir</label>
                <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir') }}" required>
                @error('tempat_lahir')
                <div class="text-danger mt-2 text-start">{{ $message }}</div>
                @enderror
            </div>

            <!-- Tanggal Lahir -->
            <div class="form-group mb-3">
                <label for="tanggal_lahir" class="form-label text-start d-block">Tanggal Lahir</label>
                <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required>
                @error('tanggal_lahir')
                <div class="text-danger mt-2 text-start">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email Address -->
            <div class="form-group mb-3">
                <label for="email" class="form-label text-start d-block">Email Address</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
                @error('email')
                <div class="text-danger mt-2 text-start">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div class="form-group mb-3">
                <label for="password" class="form-label text-start d-block">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
                @error('password')
                <div class="text-danger mt-2 text-start">{{ $message }}</div>
                @enderror
            </div>

            <!-- Konfirmasi Password -->
            <div class="form-group mb-3">
                <label for="password_confirmation" class="form-label text-start d-block">Konfirmasi Password</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                @error('password_confirmation')
                <div class="text-danger mt-2 text-start">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-register">
                Register
            </button>
        </form>

        <div class="mt-4">
            <a href="{{ route('login') }}" class="login-link">Sudah terdaftar? Login</a>
        </div>
    </div>
</body>

</html>