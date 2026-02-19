<?php

namespace App\Http\Controllers;

use App\Models\KategoriFasilitas;
use Illuminate\Http\Request;

class KategoriFasilitasController extends Controller
{
    public function index()
    {
        return view('admin.kategorifasilitas', [
            'kategori' => KategoriFasilitas::all(),
            'total' => KategoriFasilitas::count(),
            'aktif' => KategoriFasilitas::where('status', 1)->count(),
            'nonaktif' => KategoriFasilitas::where('status', 0)->count(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required',
            'status' => 'required',
        ]);

        KategoriFasilitas::create($request->all());

        return redirect()->back()->with('success', 'Kategori berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $kategori = KategoriFasilitas::findOrFail($id);

        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Kategori berhasil diupdate');
    }

    public function destroy($id)
    {
        $kategori = KategoriFasilitas::findOrFail($id);

        // OPSIONAL: Cegah hapus jika dipakai aduan
        if ($kategori->aduans()->count() > 0) {
            return redirect()->back()->with('error', 'Kategori masih digunakan aduan');
        }

        $kategori->delete();

        return redirect()->back()->with('success', 'Kategori berhasil dihapus');
    }
}
