<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aduan;
use App\Models\KategoriFasilitas;
use App\Models\AduanRiwayat;
use Illuminate\Http\Request;

class AduanController extends Controller
{

public function index(Request $request)
{
    $query = Aduan::with('kategoriFasilitas');

    if ($request->status && $request->status != 'semua') {
        $query->where('status', $request->status);
    }

    if ($request->kategori && $request->kategori != 'semua') {
        $query->where('kategori_fasilitas_id', $request->kategori);
    }

    if ($request->cari) {
        $query->where(function ($q) use ($request) {
            $q->where('kode_aduan', 'like', "%{$request->cari}%")
              ->orWhere('nama', 'like', "%{$request->cari}%")
              ->orWhere('lokasi', 'like', "%{$request->cari}%");
        });
    }

    $aduans = $query->orderBy('tanggal', 'desc')->get();
    $kategoriList = KategoriFasilitas::where('status',1)->get();

    return view('admin.dataaduan', compact('aduans', 'kategoriList'));
}


    public function show(Aduan $aduan)
    {
        $aduan->load('riwayats');
        return view('admin.detailaduan', compact('aduan'));
    }

    public function update(Request $request, Aduan $aduan)
{
    $request->validate([
        'status' => 'required|in:diproses,selesai,ditolak',
        'keterangan' => 'required',
        'tanggal_keterangan' => 'required|date'
    ]);

    // update status utama
    $aduan->update([
        'status' => $request->status
    ]);

    // gabungkan tanggal + keterangan
    $keterangan = date('d M Y', strtotime($request->tanggal_keterangan))
                . ' - ' . $request->keterangan;

    // simpan riwayat
    AduanRiwayat::create([
        'aduan_id' => $aduan->id,
        'status' => $request->status,
        'keterangan' => $keterangan,
    ]);

    return back()->with('success', 'Aduan berhasil diperbarui');
}

}
