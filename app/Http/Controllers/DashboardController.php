<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Portofolio;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        try {
            // Ambil data portofolio milik user yang login
            $portofolios = Portofolio::where('user_id', $user->id)
                ->latest()
                ->take(8)
                ->get();

            // Hitung statistik hanya untuk user ini
            $statisticsData = Portofolio::where('user_id', $user->id)
                ->selectRaw('category, count(*) as count')
                ->groupBy('category')
                ->get();
                
            $chartLabels = $statisticsData->pluck('category')->toArray();
            $chartValues = $statisticsData->pluck('count')->toArray();

            // Hitung persentase
            $totalItems = array_sum($chartValues);
            $chartPercentages = [];
            
            if ($totalItems > 0) {
                foreach ($chartValues as $value) {
                    $chartPercentages[] = round(($value / $totalItems) * 100, 1);
                }
            } else {
                $chartPercentages = array_fill(0, count($chartValues), 0);
            }

        } catch (\Exception $e) {
            $portofolios = collect();
            $chartLabels = ['Student ATMI', 'Gamer', 'Tukang Jajan'];
            $chartValues = [0, 0, 0];
            $chartPercentages = [0, 0, 0];
        }

        return view('dashboard', compact('user', 'portofolios', 'chartLabels', 'chartValues', 'chartPercentages'));
    }
}