<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Portofolio;
use App\Models\User;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman beranda dengan data portofolio publik
     */
    public function index()
    {
        try {
            // Ambil data portofolio terbaru dari SEMUA pengguna (hanya yang public)
            $portofolios = Portofolio::with('user')
                ->latest()
                ->take(6)
                ->get();

            // Hitung data statistik dari SEMUA pengguna
            $statisticsData = Portofolio::selectRaw('category, count(*) as count')
                ->groupBy('category')
                ->get();
                
            // Siapkan data untuk grafik
            $chartLabels = $statisticsData->pluck('category')->toArray();
            $chartValues = $statisticsData->pluck('count')->toArray();

        } catch (\Exception $e) {
            // Jika ada error, set data kosong
            $portofolios = collect();
            $chartLabels = [];
            $chartValues = [];
        }

        return view('home', compact('portofolios', 'chartLabels', 'chartValues'));
    }
}