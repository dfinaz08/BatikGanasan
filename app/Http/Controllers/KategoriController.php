<?php

namespace App\Http\Controllers;

use App\Models\BarangModel;
use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\KategoriModel;

class KategoriController extends Controller
{
    // Fungsi untuk menampilkan semua kategori
    public function index()
    {
        // $kategori = KategoriModel::whereNull('deleted_at')->get(); // Mengambil data kategori yang belum dihapus (soft delete)
        // $product = BarangModel::all();
        return view('Admin.custom-product.custom');
    }


    // Fungsi untuk menambahkan kategori baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:50',
        ]);

        KategoriModel::create([
            'nama_kategori' => $request->nama_kategori,
        ]);

        return redirect()->route('products.index')->with('success', 'Kategori berhasil ditambahkan.');
    }
    public function hapus($id_kategori)
    {
        $kategori = KategoriModel::findOrFail($id_kategori);

        // Soft delete pada data kategori
        $kategori->delete();

        return redirect()->route('products.index')->with('success', 'Kategori berhasil dihapus');
    }
}
