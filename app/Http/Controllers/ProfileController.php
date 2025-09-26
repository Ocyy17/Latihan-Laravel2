<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class ProfileController extends Controller
{
    /**
     * Menampilkan formulir untuk mengedit profil pengguna.
     */
    public function edit()
    {
        $user = Auth::user();
        return view('dashboard', compact('user'));
    }

    /**
     * Memproses pembaruan data profil pengguna.
     */
    public function update(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        
        // 1. Validasi Data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'nim' => 'nullable|string|max:20|unique:users,nim,' . $user->id, 
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'bio' => 'nullable|string|max:1000',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // 2. Update Data User
        $user->name = $request->name;
        $user->email = $request->email;
        $user->bio = $request->input('bio', $user->bio); // Gunakan nilai lama jika kosong

        // Handle kolom optional dengan cara yang lebih sederhana
        $user->nim = $request->filled('nim') ? $request->nim : $user->nim;
        $user->tempat_lahir = $request->filled('tempat_lahir') ? $request->tempat_lahir : $user->tempat_lahir;
        $user->tanggal_lahir = $request->filled('tanggal_lahir') ? $request->tanggal_lahir : $user->tanggal_lahir;

        // 3. Handle upload foto profil
        if ($request->hasFile('profile_photo')) {
            // Hapus foto lama jika ada
            if ($user->profile_photo_path) {
                if (Storage::disk('public')->exists($user->profile_photo_path)) {
                    Storage::disk('public')->delete($user->profile_photo_path);
                }
            }
            
            // Simpan foto baru
            $path = $request->file('profile_photo')->store('profile-photos', 'public');
            $user->profile_photo_path = $path;
        }

        // 4. Simpan ke Database
        $user->save(); 

        return redirect()->route('dashboard')->with('success', '✅ Profil berhasil diperbarui!');
    }
}