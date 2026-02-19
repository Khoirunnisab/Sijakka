<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aduan;
use App\Models\KategoriFasilitas;
use Illuminate\Support\Str;

class SistemAduanController extends Controller
{
    public function beranda()
    {
        return view('aduan.beranda', [
            'total' => Aduan::count(),
            'selesai' => Aduan::where('status','selesai')->count(),
            'proses' => Aduan::where('status','diproses')->count(),
        ]);
    }

    public function buatAduan()
{
    $kategori = KategoriFasilitas::where('status', 1)->get();

    return view('aduan.buataduan', compact('kategori'));
}


    public function simpanAduan(Request $request)
{
    $request->validate([
        'nama' => 'required',
        'tanggal' => 'required',
        'kategori_fasilitas_id' => 'required|exists:kategori_fasilitas,id',
        'lokasi' => 'required',
        'deskripsi' => 'required',
    ]);

    $kode = 'ADU-' . date('Y') . '-' . rand(100,999);

    $foto = null;
    if ($request->hasFile('foto')) {
        $foto = $request->file('foto')->store('foto-aduan');
    }

    Aduan::create([
        'kode_aduan' => $kode,
        'nama' => $request->nama,
        'tanggal' => $request->tanggal,
        'kategori_fasilitas_id' => $request->kategori_fasilitas_id,
        'lokasi' => $request->lokasi,
        'deskripsi' => $request->deskripsi,
        'foto' => $foto,
    ]);

    return view('aduan.aduansukses', [
        'kode' => $kode,
        'nama' => $request->nama
    ]);

    }

public function cekStatus()
{
    return view('aduan.cekstatusaduan');
}

public function cariStatus(Request $request)
{
    $request->validate([
        'keyword' => 'required'
    ]);

    $aduan = Aduan::where('kode_aduan', $request->keyword)
        ->orWhere('nama', 'like', '%'.$request->keyword.'%')
        ->with(['riwayats' => function ($q) {
            $q->latest(); // ambil riwayat terbaru
        }])
        ->orderBy('updated_at', 'desc')
        ->first();

    return view('aduan.cekstatusaduan', compact('aduan'));
}



    public function tentang()
    {
        return view('aduan.tentangkami');
    }

    public function kontak()
    {
        return view('aduan.kontak');
    }
}
