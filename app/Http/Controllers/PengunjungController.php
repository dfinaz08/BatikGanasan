<?php

namespace App\Http\Controllers;
use App\Models\BarangModel;
use App\Models\KategoriModel;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class PengunjungController extends Controller
{
    public function Pengunjung()
    {
        $product = BarangModel::all();
        $kategori = KategoriModel::all();
        $user = Auth::user();
        return view('Pelanggan.index', compact('kategori', 'product', 'user'));
    }
}
