<?php

namespace App\Http\Controllers;
use App\Models\BarangModel;
use App\Models\KategoriModel;
use App\Models\CustomProdukModel;

use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class PengunjungController extends Controller
{
    public function Pengunjung()
    {
        $product = BarangModel::all();
        $kategori = KategoriModel::all();
        $custom = CustomProdukModel::all();
        $user = Auth::user();
        return view('Pelanggan.index', compact('kategori', 'custom','product', 'user'));
    }
}
