<?php

namespace App\Http\Controllers;

use App\Models\BarangModel;
use App\Models\CartModel;
use App\Models\CustomProdukModel;
use App\Models\KategoriModel;
use App\Models\PesananModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
class DashboardController extends Controller
{
    // ADMINNN
    // Fungsi untuk menampilkan dashboard admin
    public function index()
    {
        $terjual = PesananModel::where('status', 'sudah')->count();
        $totalPenjualan = CartModel::where('status', 'Tidak')->sum('sub_total');
        $pelanggan = PesananModel::where('status', 'sudah')
            ->with(['user', 'cart', 'barang'])
            ->get();
        return view('Admin.home.Dashboard', compact('terjual', 'totalPenjualan', 'pelanggan'));
    }

    // Fungsi untuk menampilkan halaman pelanggan

    public function Pelanggan(Request $request)
    {
        $search = $request->search ?? null;

        if ($search) {
            $product = BarangModel::where('nama_barang', 'like', '%' . $search . '%')->get();
        } else {
            $product = BarangModel::all();
        }

        // Jika hasil pencarian kosong, ambil rekomendasi
        $rekomendasi = [];
        if ($product->isEmpty()) {
            $rekomendasi = BarangModel::inRandomOrder()->limit(8)->get(); // Ambil 8 produk secara acak
        }

        $kategori = KategoriModel::all();
        $custom = CustomProdukModel::all();
        $user = Auth::user();
        $user_id = $user->id;
        $count = CartModel::where('id', $user_id)->count();

        return view('Pelanggan.home.index', compact('kategori', 'product', 'rekomendasi', 'user', 'count', 'search','custom'));
    }

    public function About()
    {
        $user = Auth::user();
        $user_id = $user->id;
        $count = CartModel::where('id', $user_id)->count();
        // $count = CartModel::where('qty')->count();
        return view('Pelanggan.about.about', compact('user', 'count'));
    }
}
