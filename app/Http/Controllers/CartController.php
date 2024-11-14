<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BarangModel;
use App\Models\CartModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;

class CartController extends Controller
{
    public function allCart()
    {

        if(Auth::id())
        {
            $user = Auth::user();

            $user_id=$user->id;
            $count = CartModel::where('id',$user_id)->count();
            $cart = CartModel::where('id',$user_id)->get();
        }
        return view('Pelanggan.cart.cart',compact('count','cart'));
    }
    public function AddToCart($nama_barang, Request $request)
    {
        // Cari barang berdasarkan nama_barang
        $barang = BarangModel::where('nama_barang', $nama_barang)->first();

        // Cek apakah barang ditemukan
        if (!$barang) {
            return redirect()
                ->back()
                ->withErrors(['msg' => 'Barang tidak ditemukan']);
        }
        $user = Auth::user();

        // Ambil qty dari request, default ke 1 jika tidak ada
        $qty = $request->input('quantity', 1);

        // Hitung sub_total (qty * harga_barang)
        $sub_total = $qty * $barang->harga_barang;

        // Debug untuk memeriksa nilai qty, sub_total dan id_barang
        Log::debug('Menambahkan ke keranjang:', [
            'user_id' => $user->id,
            'id_barang' => $barang->id,
            'qty' => $qty,
            'sub_total' => $sub_total,
        ]);

        // Simpan ke tabel cart
        $data = new CartModel();
        $data->id = $user->id; // Menyimpan id pengguna
        $data->id_barang = $barang->id_barang; // Menyimpan id_barang yang didapat dari hasil query
        $data->qty = $qty; // Menyimpan qty
        $data->sub_total = $sub_total; // Menyimpan sub_total yang dihitung

        // Simpan data ke database
        $data->save();

        return redirect()->back()->with('success', 'Barang berhasil ditambahkan ke keranjang!');
    }
    public function destroy($id)
    {
        $cartItem = CartModel::findOrFail($id);
        $cartItem->delete();

        return response()->json(['success' => true]);
    }
    public function update(Request $request)
    {
        $request->validate([
            'id_barang' => 'required|exists:cart,id_barang',
            'quantity' => 'required|integer|min:1'
        ]);

        // Temukan item cart berdasarkan id_barang
        $cartItem = CartModel::where('id_barang', $request->id_barang)->first();

        if ($cartItem) {
            $cartItem->qty = $request->quantity;
            $cartItem->sub_total = $cartItem->qty * $cartItem->produk->harga_barang;
            $cartItem->save();

            // Kirimkan data terbaru sub_total sebagai response JSON
            return response()->json([
                'sub_total' => $cartItem->sub_total,
            ]);
        }

        return response()->json(['error' => 'Cart item not found'], 404);
    }
}

?>
