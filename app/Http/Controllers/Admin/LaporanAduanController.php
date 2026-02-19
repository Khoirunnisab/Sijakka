<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Aduan;
use App\Models\KategoriFasilitas;
use Barryvdh\DomPDF\Facade\Pdf;


class LaporanAduanController extends Controller
{
    public function index(Request $request)
    {
        // Ambil data kategori untuk dropdown
        $kategoriFasilitas = KategoriFasilitas::where('status', 1)->get();

        // Query utama aduan
        $query = Aduan::with('kategoriFasilitas');

        // Filter tanggal
        if ($request->filled('tanggal_dari') && $request->filled('tanggal_sampai')) {
            $query->whereBetween('tanggal', [
                $request->tanggal_dari,
                $request->tanggal_sampai
            ]);
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('kategori_fasilitas_id', $request->kategori);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Ambil data (urutkan terbaru)
        $aduans = $query->orderBy('tanggal', 'desc')->get();

        return view('admin.laporanaduan', compact(
            'aduans',
            'kategoriFasilitas'
        ));
    }

        public function cetakPdf(Request $request)
    {
        $query = Aduan::with('kategoriFasilitas');

        // Filter tanggal
        if ($request->filled('tanggal_dari') && $request->filled('tanggal_sampai')) {
            $query->whereBetween('tanggal', [
                $request->tanggal_dari,
                $request->tanggal_sampai
            ]);
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('kategori_fasilitas_id', $request->kategori);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $aduans = $query->orderBy('tanggal', 'desc')->get();

        $pdf = Pdf::loadView('admin.laporanaduanpdf', [
            'aduans' => $aduans,
            'request' => $request
        ])->setPaper('A4', 'landscape');

        return $pdf->download('laporan-aduan.pdf');
    }
}
