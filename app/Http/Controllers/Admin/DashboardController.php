<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aduan;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Total
        $totalAduan = Aduan::count();

        // Berdasarkan status
        $selesai  = Aduan::where('status', 'selesai')->count();
        $diproses = Aduan::where('status', 'diproses')->count();
        $ditolak  = Aduan::where('status', 'ditolak')->count();

        // Statistik per bulan (grafik)
        $statistik = Aduan::select(
                DB::raw('MONTH(tanggal) as bulan'),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy(DB::raw('MONTH(tanggal)'))
            ->orderBy('bulan')
            ->get();

        return view('admin.dashboard', compact(
            'totalAduan',
            'selesai',
            'diproses',
            'ditolak',
            'statistik'
        ));
    }
}
