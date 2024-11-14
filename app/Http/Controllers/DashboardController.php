<?php

namespace App\Http\Controllers;

use App\Models\BarangModel;
use App\Models\CartModel;
use App\Models\KategoriModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
class DashboardController extends Controller
{
    // Fungsi untuk menampilkan dashboard admin
    public function index()
    {
        return view('Admin.Dashboard');
    }

    // Fungsi untuk menampilkan halaman pelanggan

    public function Pelanggan(Request $request)
    {
        $search = $request->search ?? null;

        if($search)
        {
            $product = BarangModel::where('nama_barang',"like","%".$search."%")->get();
        }else{
            $product = BarangModel::all();
        }
        $kategori = KategoriModel::all();
        $user = Auth::user();
        $user_id = $user->id;
        $search = '';
        $count = CartModel::where('id', $user_id)->count();
        // $count = CartModel::where('qty')->count();
        return view('Pelanggan.home.index', compact('kategori', 'product', 'user', 'count', 'search'));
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
