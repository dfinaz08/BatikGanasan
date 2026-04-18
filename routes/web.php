<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CustomProdukController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SessionsController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PengunjungController;
use App\Http\Controllers\PesananController;

//ketika pengunjung datang
Route::group(['guest'], function () {
    Route::get('/', [PengunjungController::class, 'pengunjung'])->name('product.user');
    Route::get('login', fn() => view('auth.login'))->name('login');
    Route::post('login', [SessionsController::class, 'login']);
});

//ketika sudah menjadi pelanggan
Route::group(['middleware' => ['auth', 'check_role:pelanggan']], function () {
    //PELANGGAN ROUTE HALAMAN AWAL
    Route::get('/index', [DashboardController::class, 'pelanggan'])->name('product.user');
    //MENAMPILKAN BARANG SESUAI DENGAN NAMA_BARANG YANG DIPILIH (BERDASARKAN ID, HANYA SAJA YANG DI GUNAKAN IALAH NAMA_BARANG NYA)
    Route::get('/{nama_kategori}/custome', [BarangController::class, 'product_custom'])->name('product_custom');
    Route::get('/product-single/{nama_barang}', [BarangController::class, 'product_single'])->name('product_single');
    Route::get('/product-single/{nama_kategori}/custome', [BarangController::class, 'product_custom'])->name('product_custom');

    //CART USER ( KERANJANG )
    Route::post('/cart/{nama_barang}', [CartController::class, 'AddToCart'])->name('cart.add');
    Route::match(['get', 'post'], '/cart/{nama_barang}', [CartController::class, 'AddToCart'])->name('cart.add');
    Route::get('/cart', [CartController::class, 'allCart'])->name('cart.all');
    Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');

    //checkout
    // Route untuk checkout langsung dari produk
    Route::post('/checkout/{nama_barang}', [PesananController::class, 'checkout'])->name('checkout.product');

    // Route untuk checkout dari cart (beberapa item sekaligus)
    Route::post('checkout', [PesananController::class, 'cartToCheckout'])->name('checkout.selected');

    // Route untuk halaman checkout yang menampilkan daftar pesanan
    Route::get('checkout/page', [PesananController::class, 'indexcarttocheckout'])->name('checkout.page');

    // (menampilkan produk tertentu di checkout)
    Route::get('checkout/{nama_barang}', [PesananController::class, 'indextocheckout'])->name('checkout.single');
    //GALLERY
    Route::get('/about', [DashboardController::class, 'About'])->name('about.user');

    Route::get('/chat', function () {
        return view('Pelanggan.chat.chat');
    });

    Route::post('/checkout/process', [PesananController::class, 'processPayment'])->name('checkout.process');
    Route::post('/process-payment', [PesananController::class, 'processPayment'])->name('process.payment');
    Route::post('/get-snap-token', [PesananController::class, 'getSnapToken'])->name('get.snap.token');
});

// ADMIN
Route::group(['middleware' => ['auth', 'check_role:admin']], function () {
    //Admin
    Route::get('/Dashboard', [DashboardController::class, 'index'])->name('dashboard');

    //profile
    Route::get('/user-profile', function () {
        return view('Admin.laravel-examples.user-profile');
    });
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // PRODUK
    Route::get('/produk', [BarangController::class, 'index'])->name('products.index');
    Route::get('/produk/create', [BarangController::class, 'create'])->name('produk.create');
    Route::post('/admin/products', [BarangController::class, 'store'])->name('products.store');
    Route::delete('products/{id}', [BarangController::class, 'destroy'])->name('products.destroy');
    Route::put('admin/products/{id}', [BarangController::class, 'update'])->name('products.update');

    //CUSTOM PRODUCT

    Route::get('/tambahcustom', function () {
        return view('Admin.custom-product.create_custom');
    })->name('custom.form');
    Route::post('/customcreate', [CustomProdukController::class, 'store'])->name('custom.store');
    Route::get('/custom', [CustomProdukController::class, 'index'])->name('custom.index');
    Route::delete('custom/{id_custom}', [CustomProdukController::class, 'hapus'])->name('custom.hapus');

    //KATEGORI
    Route::get('/kategori', function () {
        return view('Admin.laravel-examples.create_categori');
    })->name('kategori.form');
    Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
    Route::delete('admin/categori/{id_kategori}', [KategoriController::class, 'hapus'])->name('kategori.hapus');

    Route::get('admin/products/{id}/edit', [BarangController::class, 'edit'])->name('products.edit');
});

//ketika sudah menjadi pelanggan

Route::get('/logout', [SessionsController::class, 'logout']);
require __DIR__ . '/auth.php';
