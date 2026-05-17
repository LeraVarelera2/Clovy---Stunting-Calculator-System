<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use App\Models\Pemeriksaan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $totalBalita = Balita::count();
            $totalPemeriksaanBulanIni = Pemeriksaan::whereMonth('tanggal_pemeriksaan', date('m'))
                ->whereYear('tanggal_pemeriksaan', date('Y'))
                ->count();
            $normalCount = Pemeriksaan::where('status_pertumbuhan', 'Normal')->count();
            $totalPemeriksaan = Pemeriksaan::count();
            
            $persentaseNormal = $totalPemeriksaan > 0 
                ? round(($normalCount / $totalPemeriksaan) * 100) 
                : 0;

            $stuntingSummary = [
                'dominant_status' => [
                    'label' => 'Stabil (Admin View)',
                    'bg' => 'bg-blue-100',
                    'text' => 'text-blue-600'
                ]
            ];

            $recentActivities = Pemeriksaan::with('balita')->latest()->take(5)->get();

            // Chart Data Admin
            $chartData = [
                'Normal' => $normalCount,
                'Risiko Stunting' => Pemeriksaan::where('status_pertumbuhan', 'Risiko Stunting')->count(),
                'Stunting' => Pemeriksaan::where('status_pertumbuhan', 'Stunting')->count(),
                'Sangat Stunting' => Pemeriksaan::where('status_pertumbuhan', 'Sangat Stunting')->count(),
            ];

            return view('admin.dashboard', compact(
                'totalBalita', 
                'totalPemeriksaanBulanIni', 
                'persentaseNormal', 
                'stuntingSummary',
                'recentActivities',
                'chartData'
            ));
        }

        // User View Redirect
        return redirect()->route('balitas.index');
    }
}
