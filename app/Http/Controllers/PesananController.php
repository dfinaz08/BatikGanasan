<?php

namespace App\Http\Controllers;

use App\Models\BarangModel;
use App\Models\CartModel;
use App\Models\PesananModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Midtrans\Config;
use Midtrans\Snap;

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

    public function processPayment(Request $request)
    {
        $user = Auth::user();
        $totalHarga = $request->input('total_harga');

        Log::info('Processing payment for user: ' . $user->id . ' with total: ' . $totalHarga);

        // Validasi input
        if (!$totalHarga || $totalHarga <= 0) {
            Log::warning('Invalid total price: ' . $totalHarga);
            return response()->json(['error' => 'Total harga tidak valid'], 400);
        }

        // Konfigurasi Midtrans
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');

        Log::info('Midtrans configuration set');

        $orderId = 'ORDER-' . time() . '-' . $user->id;

        // Hitung total dengan biaya tambahan
        $biayaLayanan = 1000;
        $biayaPengiriman = 500;
        $totalWithFees = $totalHarga + $biayaLayanan + $biayaPengiriman;

        $params = array(
            'transaction_details' => array(
                'order_id' => $orderId,
                'gross_amount' => (int) $totalWithFees,
            ),
            'customer_details' => array(
                'first_name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone ?? '',
            ),
            'item_details' => [
                [
                    'id' => 'ITEM1',
                    'price' => (int) $totalHarga,
                    'quantity' => 1,
                    'name' => 'Total Pembelian',
                ],
                [
                    'id' => 'ITEM2',
                    'price' => $biayaLayanan,
                    'quantity' => 1,
                    'name' => 'Biaya Layanan',
                ],
                [
                    'id' => 'ITEM3',
                    'price' => $biayaPengiriman,
                    'quantity' => 1,
                    'name' => 'Biaya Pengiriman',
                ],
            ],
        );

        Log::info('Payment params: ' . json_encode($params));

        try {
            Log::info('Attempting to get Snap Token');
            $snapToken = Snap::getSnapToken($params);
            Log::info('Snap Token received: ' . $snapToken);

            // Simpan informasi pesanan ke database
            $pesanan = new PesananModel();
            $pesanan->id_order = $orderId;
            $pesanan->id = $user->id;
            $pesanan->total_harga = $totalWithFees;
            $pesanan->status = 'pending';
            $pesanan->save();

            Log::info('Order saved to database with ID: ' . $pesanan->id);

            return response()->json([
                'snap_token' => $snapToken,
                'redirect_url' => Snap::createTransaction($params)->redirect_url,
                'order_id' => $orderId
            ]);
        } catch (\Exception $e) {
            Log::error('Midtrans Error: ' . $e->getMessage());
            Log::error('Midtrans Error Trace: ' . $e->getTraceAsString());
            return response()->json([
                'error' => 'Terjadi kesalahan saat memproses pembayaran. Silakan coba lagi.'
            ], 500);
        }
    }

    public function getSnapToken(Request $request)
{
    // Konfigurasi Midtrans
    Config::$serverKey = config('services.midtrans.server_key');
    Config::$isProduction = false;
    Config::$isSanitized = true;
    Config::$is3ds = true;

    $params = [
        'transaction_details' => [
            'order_id' => 'ORDER-' . time(),
            'gross_amount' => $request->total_harga,
        ],
        'customer_details' => [
            'first_name' => auth()->user()->name,
            'email' => auth()->user()->email,
        ],
    ];

    try {
        $snapToken = Snap::getSnapToken($params);
        return response()->json(['snap_token' => $snapToken]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}
}
