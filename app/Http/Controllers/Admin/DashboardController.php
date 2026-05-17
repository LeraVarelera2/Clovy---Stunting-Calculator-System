<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Balita;
use App\Models\Pemeriksaan;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::where('role', 'user')->count();
        $totalBalitas = Balita::count();
        $totalPemeriksaans = Pemeriksaan::count();

        // Get distribution of latest statuses for the chart
        // We only want the *latest* pemeriksaan for each balita
        $latestPemeriksaans = DB::table('pemeriksaans')
            ->select('balita_id', DB::raw('MAX(tanggal_pemeriksaan) as max_tanggal'))
            ->groupBy('balita_id');

        $statusData = DB::table('pemeriksaans as p')
            ->joinSub($latestPemeriksaans, 'latest', function ($join) {
                $join->on('p.balita_id', '=', 'latest.balita_id')
                     ->on('p.tanggal_pemeriksaan', '=', 'latest.max_tanggal');
            })
            ->select('p.status_pertumbuhan', DB::raw('COUNT(*) as total'))
            ->groupBy('p.status_pertumbuhan')
            ->get();

        $labels = [];
        $data = [];
        foreach ($statusData as $item) {
            $labels[] = $item->status_pertumbuhan;
            $data[] = $item->total;
        }

        return view('admin.dashboard', compact('totalUsers', 'totalBalitas', 'totalPemeriksaans', 'labels', 'data'));
    }
}
