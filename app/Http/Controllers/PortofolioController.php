<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Portofolio;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PortofolioController extends Controller
{
    public function store(Request $request)
    {
        // Validasi data
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string|max:255',
            'file' => 'required|file|max:10240', // max 10MB
        ]);

        try {
            // Simpan file
            $filePath = null;
            $fileType = null;
            
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('portofolios', $fileName, 'public');
                
                // Tentukan jenis file
                $mimeType = $file->getMimeType();
                if (strpos($mimeType, 'image/') === 0) {
                    $fileType = 'image';
                } else if (strpos($mimeType, 'application/pdf') === 0) {
                    $fileType = 'pdf';
                } else {
                    $fileType = 'document';
                }
            }

            // Buat portofolio
            $portofolio = Portofolio::create([
                'title' => $request->title,
                'description' => $request->description,
                'category' => $request->category,
                'file' => $filePath,
                'file_type' => $fileType, // Tambahkan field file_type
                'user_id' => Auth::id(),
            ]);

            return redirect()->route('dashboard')->with('success', 'Karya berhasil diupload!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengupload karya: ' . $e->getMessage());
        }
    }
}