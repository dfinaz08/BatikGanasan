<?php

namespace App\Http\Controllers;

use App\Models\CustomProdukModel;
use Illuminate\Http\Request;

class CustomProdukController extends Controller
{
    public function index()
    {
        $custom = CustomProdukModel::all();
        return view('Admin.custom-product.custom', compact('custom'));
    }

    // Fungsi untuk menambahkan kategori baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:50',
            'deskripsi'=>'required|string|max:50',
            'catatan'=>'required|string|max:250',
        ]);

        CustomProdukModel::create([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('custom.index')->with('success', 'Produk Custom berhasil ditambahkan.');
    }
    public function hapus($id_custom)
    {
        $custom = CustomProdukModel::findOrFail($id_custom);
        // Soft delete pada data kategori
        $custom->delete();

        return redirect()->route('custom.index')->with('success', 'Kategori berhasil dihapus');
    }
}
