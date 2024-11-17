<?php

namespace App\Http\Controllers;

use App\Models\BarangModel;
use App\Models\CartModel;
use App\Models\PesananModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PesananController extends Controller
{
    public function checkout($nama_barang, Request $request)
    {
        $barang = BarangModel::whereRaw('LOWER(nama_barang) = ?', [strtolower($nama_barang)])->first();

        if (!$barang) {
            return redirect()->back()->with('error', 'Barang tidak ditemukan');
        }

        $user = Auth::user();
        $qty = $request->input('quantity', 1);
        $tanggal_pesanan = Carbon::now();

        // Generate unique id_order
        do {
            $id_order = $tanggal_pesanan->format('YmdHis') . str_pad(mt_rand(0, 999), 3, '0', STR_PAD_LEFT);
        } while (PesananModel::where('id_order', $id_order)->exists());

        // Cek apakah pesanan untuk barang ini sudah ada
        $existingOrder = PesananModel::where('id', $user->id)
            ->where('id_barang', $barang->id_barang)
            ->where('status', 'belum')
            ->first();

        if ($existingOrder) {
            // Jika pesanan ada, perbarui qty dan total harga
            $existingOrder->qty = $qty;
            $existingOrder->total_harga = $existingOrder->qty * $barang->harga_barang;
            $existingOrder->save();
        } else {
            // Buat pesanan baru jika tidak ada
            $pesanan = new PesananModel();
            $pesanan->id = $user->id;
            $pesanan->id_barang = $barang->id_barang;
            $pesanan->qty = $qty;
            $pesanan->total_harga = $qty * $barang->harga_barang;
            $pesanan->status = 'belum';
            $pesanan->tanggal_pesanan = $tanggal_pesanan;
            $pesanan->id_order = $id_order; // Assign generated id_order
            $pesanan->save();
        }

        return redirect('/checkout/' . $nama_barang)->with('success', 'Produk berhasil ditambahkan ke daftar checkout.');
    }

    public function cartToCheckout(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Ambil barang yang dipilih dari form
        $selectedCarts = $request->input('selected_carts', []);

        if (!$selectedCarts || count($selectedCarts) === 0) {
            return redirect()->back()->with('error', 'Tidak ada barang yang dipilih untuk checkout.');
        }

        $tanggal_pesanan = Carbon::now();
        $totalBelanja = 0;
        $namaBarangDipilih = [];

        // Generate unique id_order untuk grup checkout ini
        do {
            $id_order = $tanggal_pesanan->format('YmdHis') . str_pad(mt_rand(0, 999), 3, '0', STR_PAD_LEFT);
        } while (PesananModel::where('id_order', $id_order)->exists());

        foreach ($selectedCarts as $id_cart) {
            $cart = CartModel::with('barang')->find($id_cart);

            if ($cart) {
                $barang = $cart->barang;

                if ($barang) {
                    $subTotal = $cart->qty * $barang->harga_barang; // Total harga untuk item ini
                    $totalBelanja += $subTotal; // Tambahkan ke total belanja
                    $namaBarangDipilih[] = $barang->nama_barang . " (x{$cart->qty})";

                    // Update atau buat pesanan
                    PesananModel::updateOrCreate(
                        [
                            'id' => $user->id,
                            'id_cart' => $cart->id_cart,
                            'status' => 'belum',
                        ],
                        [
                            'id_barang' => $barang->id_barang,
                            'id_order' => $id_order, // Assign generated id_order
                            'qty' => $cart->qty,
                            'total_harga' => $subTotal,
                            'tanggal_pesanan' => $tanggal_pesanan,
                        ],
                    );
                }
            }
        }

        // Simpan ke sesi
        session([
            'selected_carts' => $selectedCarts,
            'totalBelanja' => $totalBelanja, // Simpan total belanja untuk digunakan di view
        ]);

        return redirect()->route('checkout.page')->with('success', 'Barang berhasil diproses ke checkout.');
    }

    public function indexcarttocheckout(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $count = CartModel::where('id', $user->id)->count();

        // Ambil cart yang sudah dipilih dari sesi
        $selectedCarts = session('selected_carts', []);

        if (empty($selectedCarts)) {
            return redirect()->route('cart.page')->with('error', 'Tidak ada barang yang dipilih untuk checkout.');
        }

        // Ambil data barang yang dipilih
        $cartItems = CartModel::with(['barang.kategori'])
            ->whereIn('id_cart', $selectedCarts)
            ->get();

        $totalBelanja = $cartItems->sum(function ($item) {
            return $item->qty * $item->barang->harga_barang; // Hitung total berdasarkan qty dan harga
        });

        $namaBarangDipilih = $cartItems
            ->map(function ($item) {
                return "{$item->barang->nama_barang} (x{$item->qty})";
            })
            ->toArray();

        return view('Pelanggan.checkout.carttocheckout', compact('cartItems', 'totalBelanja', 'namaBarangDipilih', 'count'));
    }

    public function indextocheckout($nama_barang, Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $count = CartModel::where('id', $user->id)->count();

        // Jika $nama_barang diberikan, lakukan pengecekan untuk checkout langsung
        if ($nama_barang) {
            $barang = BarangModel::whereRaw('LOWER(nama_barang) = ?', [strtolower($nama_barang)])->first();

            if (!$barang) {
                return redirect()->back()->with('error', 'Barang tidak ditemukan.');
            }

            $produk = PesananModel::where('id', $user->id)
                ->where('id_barang', $barang->id_barang)
                ->with('barang') // Pastikan relasi dengan barang di-load
                ->get();
        } else {
            // Jika tidak ada $nama_barang, asumsikan ini adalah proses checkout dari cart
            $produk = PesananModel::where('id', $user->id)
                ->with('barang') // Pastikan relasi dengan barang di-load
                ->get();
        }
        // Mengambil semua pesanan pengguna
        // $pesanan = PesananModel::where('id', $user->id)
        //     ->with('barang') // Pastikan data barang tersedia melalui relasi
        //     ->get();

        return view('Pelanggan.checkout.checkout', compact('produk', 'count'));
    }
}
