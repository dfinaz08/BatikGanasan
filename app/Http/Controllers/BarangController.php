<?php

namespace App\Http\Controllers;

use App\Models\BarangModel;
use App\Models\KategoriModel;
use Illuminate\Support\Facades\Auth;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Models\CartModel;
use App\Models\CustomProdukModel;

class BarangController extends Controller
{
    public function index()
    {
        $product = BarangModel::all();
        $kategori= KategoriModel::all();
        return view('Admin.laravel-examples.produk', compact('product','kategori'));
    }
    public function product_single($nama_barang)
    {
        $product = BarangModel::all();
        $kategori = KategoriModel::all();

        $user = Auth::user();
        $user_id = $user->id;
        $count = CartModel::where('id', $user_id)->count();
        $product = BarangModel::where('nama_barang', $nama_barang)->firstOrFail(); //nama_barang dijadikan sebagai alamat barang, dengan menggunakan where. di models, id_barang tetaplah menjadi primary
        return view('Pelanggan.products.single', compact('product', 'count'));
    }
    public function product_custom($nama)
    {
        $custom = CustomProdukModel::where('nama', $nama)->firstOrFail(); //nama_barang dijadikan sebagai alamat barang, dengan menggunakan where. di models, id_barang tetaplah menjadi primary
        $user = Auth::user();
        $user_id = $user->id;
        $count = CartModel::where('id', $user_id)->count();
        return view('Pelanggan.Products.custome-single', compact('custom', 'user', 'count'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'id_kategori' => 'required|integer|max:255',
            'stok' => 'required|integer',
            'harga_barang' => 'required|integer',
            'deskripsi' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $imageName);
        }

        BarangModel::create([
            'nama_barang' => $request->nama_barang,
            'id_kategori' => $request->id_kategori,
            'stok' => $request->stok,
            'harga_barang' => $request->harga_barang,
            'deskripsi' => $request->deskripsi,
            'image' => $imageName,
        ]);
        return redirect()->route('products.index')->with('success', 'Barang berhasil ditambahkan.');
    }
    public function create()
    {
        $kategori = KategoriModel::all(); // Mengambil semua data kategori
        return view('admin.laravel-examples.create', compact('kategori')); // Pass 'kategori' ke view
    }


    public function edit($id)
    {
        $product = BarangModel::findOrFail($id);
        $kategori = KategoriModel::all();
        return view('admin.laravel-examples.edit', compact('product','kategori'));
    }

    public function update(Request $request, $id)
    {
        $barang = BarangModel::findOrFail($id);

        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'id_kategori' => 'required|string|max:255',
            'stok' => 'required|integer',
            'harga_barang' => 'required|integer',
            'deskripsi' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $imageName);

            if (File::exists(public_path('images/' . $barang->image))) {
                File::delete(public_path('images/' . $barang->image));
            }

            $barang->update($request->except('image') + ['image' => $imageName]);
        } else {
            $barang->update($request->except('image'));
        }

        return redirect()->route('products.index')->with('success', 'Barang berhasil diupdate.');
    }

    public function destroy($id)
    {
        $barang = BarangModel::findOrFail($id);

        if (File::exists(public_path('images/' . $barang->image))) {
            File::delete(public_path('images/' . $barang->image));
        }

        $barang->delete();

        return redirect()->route('products.index');
    }

    public function Admin()
    {
        $product = BarangModel::all();
        $kategori = KategoriModel::all();
        return view('Admin.laravel-examples.produk', compact('product','kategori'));
    }
}
