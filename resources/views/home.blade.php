<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Simple Dashboard - Home</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Vite CSS and JS -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #1a202c; /* Warna latar belakang gelap */
            color: #e2e8f0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }
        .welcome-card {
            background: #2d3748; /* Warna card yang lebih gelap */
            border-radius: 12px;
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.2);
            padding: 40px;
            text-align: center;
            max-width: 500px;
            width: 100%;
        }
        .welcome-title {
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            color: #4fd1c5; /* Warna turquoise yang menarik */
        }
        .welcome-subtitle {
            font-weight: 400;
            font-size: 1rem;
            margin-bottom: 2rem;
            color: #a0aec0;
        }
        .modern-button {
            display: inline-block;
            font-weight: 200;
            text-align: center;
            vertical-align: middle;
            user-select: none;
            border: none;
            padding: 1rem 2.5rem;
            font-size: 1rem;
            line-height: 1.5;
            border-radius: 50px;
            text-decoration: none;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 1px 3px rgba(0, 0, 0, 0.08);
            cursor: pointer;
            width: 80%;
            margin-bottom: 1rem;
        }
        .modern-button.register {
            background-image: linear-gradient(to right, #4fd1c5 0%, #319795 100%);
            color: white;
        }
        .modern-button.login {
            background-image: linear-gradient(to right, #63b3ed 0%, #4299e1 100%);
            color: white;
        }
        .modern-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 14px rgba(0, 0, 0, 0.2), 0 3px 6px rgba(0, 0, 0, 0.12);
        }
    </style>
</head>
<body>
    <div class="welcome-card">
        <h1 class="welcome-title">Selamat Datang</h1>
        <p class="welcome-subtitle">Di Web untuk membuat Data Diri
        <p class="welcome-subtitle">Juga Bisa Menyimpan Foto dan File</p>
        <a href="{{ route('register') }}" class="modern-button register">Register</a>
        <a href="{{ route('login') }}" class="modern-button login">Login</a>
    </div>
</body>
</html>
