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
            'nama_custom' => 'required|string|max:50',
            'deskripsi'=>'required|string|max:50',
            'catatan'=>'required|string|max:250',
        ]);

        CustomProdukModel::create([
            'nama_custom' => $request->nama,
            'deksripsi' => $request->deskripsi,
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('products.index')->with('success', 'Kategori berhasil ditambahkan.');
    }
    public function hapus($id_kategori)
    {
        $kategori = CustomProdukModel::findOrFail($id_kategori);

        // Soft delete pada data kategori
        $kategori->delete();

        return redirect()->route('products.index')->with('success', 'Kategori berhasil dihapus');
    }
}
