<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!-- Perbaiki link CDN, jangan pakai search Google -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --bs-body-bg: #1e202a;
            --bs-body-color: #f8f9fa;
            --card-bg-color: #2a2c38;
            --card-border-color: #3b3d4a;
            --text-muted-color: #b0b0b0;
            --primary-color: #0d6efd;
            --teal-accent: #00A896;
            --blue-accent: #0366D6;
        }

        body {
            background-color: var(--bs-body-bg);
            color: var(--bs-body-color);
        }

        .profile-card {
            border-radius: 1rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
            background-color: var(--card-bg-color);
            padding: 2.5rem;
            border: 1px solid var(--card-border-color);
        }

        .profile-img-container {
            width: 150px;
            height: 150px;
            margin: 0 auto 1.5rem;
            border-radius: 50%;
            background: linear-gradient(45deg, var(--teal-accent), var(--blue-accent));
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 5px;
        }

        .profile-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid var(--card-bg-color);
        }

        .profile-img-placeholder {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background-color: var(--card-bg-color);
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 3rem;
            color: var(--text-muted-color);
            border: 4px solid var(--card-bg-color);
        }

        .profile-name {
            font-weight: 700;
            color: var(--bs-body-color);
        }

        .profile-email {
            color: var(--text-muted-color);
        }

        .info-section h5 {
            color: var(--teal-accent);
            font-weight: 600;
            border-bottom: 2px solid var(--card-border-color);
            padding-bottom: 0.5rem;
            margin-bottom: 1.5rem;
        }

        /* Table custom */
        .table-dark th {
            color: var(--teal-accent);
            font-weight: 600;
        }

        .table-dark td {
            color: var(--bs-body-color);
        }

        .table-dark tr:hover {
            background-color: rgba(0, 168, 150, 0.1);
        }

        .btn-custom-teal {
            background-color: var(--teal-accent);
            border-color: var(--teal-accent);
            color: #fff;
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .btn-custom-teal:hover {
            background-color: #008f83;
            border-color: #008f83;
            transform: translateY(-2px);
        }

        .btn-custom-blue {
            background-color: var(--blue-accent);
            border-color: var(--blue-accent);
            color: #fff;
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .btn-custom-blue:hover {
            background-color: #0257b4;
            border-color: #0257b4;
            transform: translateY(-2px);
        }

        .modal-content {
            background-color: var(--card-bg-color);
            color: var(--bs-body-color);
            border: 1px solid var(--card-border-color);
        }

        .modal-header,
        .modal-footer {
            border-color: var(--card-border-color);
        }

        .form-control {
            background-color: #3b3d4a;
            border: 1px solid #555;
            color: var(--bs-body-color);
        }

        .form-control:focus {
            background-color: #3b3d4a;
            color: var(--bs-body-color);
            border-color: var(--teal-accent);
            box-shadow: 0 0 0 0.25rem rgba(0, 168, 150, 0.25);
        }

        .text-danger {
            color: #dc3545 !important;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="profile-card">
                    <div class="text-center">
                        <div class="profile-img-container">
                            @if ($user->profile_photo_path)
                            <img src="{{ Storage::url($user->profile_photo_path) }}" alt="Profile Photo" class="profile-img">
                            @else
                            <div class="profile-img-placeholder">
                                <i class="fas fa-user"></i>
                            </div>
                            @endif
                        </div>
                        <h1 class="profile-name mb-1">{{ $user->name }}</h1>
                        <p class="profile-email mb-4">{{ $user->email }}</p>
                        @if(session('success'))
                        <div class="alert alert-success mt-3">
                            {{ session('success') }}
                        </div>
                        @endif
                    </div>

                    <hr style="border-color: #444;">

                    <!-- Informasi Profil pakai tabel -->
                    <div class="info-section">
                        <h5 class="text-center">Informasi Profil</h5>
                        <div class="table-responsive">
                            <table class="table table-dark table-bordered align-middle text-center"
                                style="background-color: var(--card-bg-color); border-color: var(--card-border-color);">
                                <tbody>
                                    <tr>
                                        <th style="width:30%;">NIM</th>
                                        <td>{{ $user->nim ?? 'Belum diatur' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Tempat Lahir</th>
                                        <td>{{ $user->tempat_lahir ?? 'Belum diatur' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Tanggal Lahir</th>
                                        <td>{{ $user->tanggal_lahir ? \Carbon\Carbon::parse($user->tanggal_lahir)->format('d F Y') : 'Belum diatur' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Bio</th>
                                        <td>{{ $user->bio ?? 'Belum diatur' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- end info -->

                    <div class="d-flex justify-content-center gap-3 mt-4">
                        <button type="button" class="btn btn-custom-teal" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                            <i class="fas fa-edit me-2"></i> Edit Profil
                        </button>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-custom-blue">
                                <i class="fas fa-sign-out-alt me-2"></i> Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit Profil -->
    <div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editProfileModalLabel">Edit Profil</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3 text-center">
                            @if ($user->profile_photo_path)
                            <img src="{{ Storage::url($user->profile_photo_path) }}" alt="Profile Photo" class="profile-img-preview img-thumbnail rounded-circle mb-2" style="width: 120px; height: 120px; object-fit: cover;">
                            @else
                            <div class="profile-img-placeholder-preview rounded-circle d-inline-flex justify-content-center align-items-center" style="width: 120px; height: 120px; background-color: #3b3d4a; color: #b0b0b0; font-size: 2rem;">
                                <i class="fas fa-user"></i>
                            </div>
                            @endif
                            <input type="file" class="form-control mt-3" name="profile_photo" id="profile_photo">
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                            <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                            <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="nim" class="form-label">NIM</label>
                            <input type="text" class="form-control" id="nim" name="nim" value="{{ old('nim', $user->nim) }}">
                            @error('nim')
                            <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                            <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $user->tempat_lahir) }}">
                            @error('tempat_lahir')
                            <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                            <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $user->tanggal_lahir) }}">
                            @error('tanggal_lahir')
                            <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="bio" class="form-label">Bio</label>
                            <textarea class="form-control" id="bio" name="bio" rows="3">{{ old('bio', $user->bio) }}</textarea>
                            @error('bio')
                            <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-custom-teal">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('profile_photo').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const previewImg = document.querySelector('.profile-img-preview');
                    const placeholder = document.querySelector('.profile-img-placeholder-preview');
                    if (previewImg) {
                        previewImg.src = event.target.result;
                        previewImg.style.display = 'block';
                        if (placeholder) {
                            placeholder.style.display = 'none';
                        }
                    } else if (placeholder) {
                        placeholder.style.display = 'none';
                        const newImg = document.createElement('img');
                        newImg.src = event.target.result;
                        newImg.className = 'profile-img-preview img-thumbnail rounded-circle mb-2';
                        newImg.style.cssText = 'width: 120px; height: 120px; object-fit: cover;';
                        document.querySelector('.modal-body .text-center').prepend(newImg);
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>

</html>