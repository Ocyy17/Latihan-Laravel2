<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Profil</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* CSS tetap sama */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #1a202c;
            color: #e2e8f0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }
        .profile-card {
            background: #2d3748;
            border-radius: 12px;
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.2);
            padding: 40px;
            text-align: center;
            max-width: 600px;
            width: 100%;
        }
        .profile-title {
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            color: #4fd1c5;
        }
        .profile-photo-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 2rem;
        }
        .profile-photo-container img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #4fd1c5;
            margin-bottom: 1rem;
        }
        .form-group {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            margin-bottom: 1.5rem !important;
        }
        @media (min-width: 640px) {
            .form-group {
                flex-direction: row;
                align-items: center;
            }
            .form-label {
                flex: 1;
                min-width: 150px;
            }
        }
        .form-label {
            color: #e2e8f0;
            text-align: left;
            margin-bottom: 0.5rem;
        }
        .form-control {
            flex: 2;
            background-color: #4a5568;
            border: 1px solid #718096;
            color: #e2e8f0;
            border-radius: 6px;
            padding: 0.5rem 1rem;
            width: 100%;
        }
        .form-control:focus {
            background-color: #4a5568;
            border-color: #4fd1c5;
            box-shadow: 0 0 0 0.25rem rgba(79, 209, 197, 0.25);
            color: #e2e8f0;
            outline: none;
        }
        .btn-update {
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
        .btn-update:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 14px rgba(0, 0, 0, 0.2), 0 3px 6px rgba(0, 0, 0, 0.12);
            color: white;
        }
        .text-danger {
            margin-top: 0.5rem;
            text-align: left;
            color: #fc8181;
            font-size: 0.875rem;
        }
        .status-message {
            margin-top: 1rem;
            padding: 1rem;
            background-color: #48bb78;
            color: white;
            border-radius: 8px;
        }
        .mt-4 {
            margin-top: 1rem;
        }
    </style>
</head>
<body>
    <div class="profile-card">
        <h1 class="profile-title">Edit Profil</h1>
        
        <!-- Pesan Status -->
        @if (session('status'))
            <div class="status-message">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT') <!-- PERBAIKI: ganti 'patch' menjadi 'PUT' -->

            <!-- Foto Profil -->
            <div class="profile-photo-container">
                @if ($user->profile_photo_path)
                    <img src="{{ Storage::url($user->profile_photo_path) }}" alt="Foto Profil">
                @else
                    <!-- Placeholder untuk foto profil -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="150" height="150" fill="#a0aec0" viewBox="0 0 16 16">
                      <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                      <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"/>
                    </svg>
                @endif
                <input type="file" class="form-control mt-4" id="profile_photo" name="profile_photo">
                @error('profile_photo')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- NIM -->
            <div class="form-group">
                <label for="nim" class="form-label">NIM</label>
                <input type="text" class="form-control" id="nim" name="nim" value="{{ old('nim', $user->nim) }}" autofocus>
                @error('nim')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Nama Lengkap -->
            <div class="form-group">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                @error('name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            
            <!-- Tempat Lahir -->
            <div class="form-group">
                <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $user->tempat_lahir) }}">
                @error('tempat_lahir')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Tanggal Lahir -->
            <div class="form-group">
                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $user->tanggal_lahir ? $user->tanggal_lahir->format('Y-m-d') : '') }}">
                @error('tanggal_lahir')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email Address -->
            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                @error('email')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-update">
                Perbarui Profil
            </button>
        </form>
    </div>
</body>
</html>