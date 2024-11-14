<style>
    .quantity-group {
        display: flex;
        align-items: center;
        border: 1px solid #ddd;
        border-radius: 5px;
        overflow: hidden;
        width: 140px;
    }

    .quantity-group button {
        background: none;
        border: none;
        padding: 0 2px;
        color: #4CAF50;
        /* Warna hijau untuk tombol plus dan minus */
        font-size: 20px;
        cursor: pointer;
    }

    .quantity-group input {
        border: none;
        text-align: center;
        width: 60px;
    }

    .quantity-group button:focus,
    .quantity-group input:focus {
        outline: none;
    }
</style>
@extends('layouts.app')
@section('title') <section class="ftco-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-5 ftco-animate">
                    <a href="{{ asset('images/' . $product->image) }}" alt="{{ $product->nama_barang }}"
                        class="image-popup prod-img-bg"><img src="{{ asset('images/' . $product->image) }}"
                            alt="{{ $product->nama_barang }}" class="img-fluid"></a>
                </div>
                <div class="col-lg-6 product-details pl-md-5 ftco-animate">
                    <h3 class="font-weight-bold"><strong>{{ $product->nama_barang }}</strong></h3>
                    <p class="price">
                        <span
                            style="font-size: 22px"><strong>Rp.{{ number_format($product->harga_barang, 0, ',', '.') }}</strong></span>
                    </p>
                    <div class="row mt-3">
                        <div class="cart-total mt-0">
                            <h3 class="mt-1">Deskripsi</h3>
                            <p style="text-align: justify; color:#000">{{ $product->deskripsi }}</p>
                            <h3 class="mt-5">Atur Kuantitas Pesanan</h3>
                            <p class="d-flex">
                                <span style="color: #5d5252">Subtotal</span>
                                <span id="total-harga" style="color: #000; font-weight:bold">
                                    <strong>Rp.{{ number_format($product->harga_barang, 0, ',', '.') }}</strong>
                                </span>
                            </p>
                            <p class="d-flex">
                                <span>Discount</span>
                                <span>GAADA</span>
                            </p>
                            <div class="d-flex align-items-center">
                                <div class="quantity-group">
                                    <button type="button" class="quantity-left-minus" data-type="minus"
                                        style="color: red">−</button>
                                        <input type="text" id="quantity" name="quantity" value="{{ old('quantity', 1) }}"
                                        min="1" max="100" data-harga="{{ $product->harga_barang }}">
                                    <button type="button" class="quantity-right-plus" data-type="plus"
                                        style="color: black">+</button>
                                </div>
                                <span style="color: #656363; margin-left:10px">STOK</span>
                                <span style="color: #F36819;margin-left:5px;font-weight:bold"> {{$product->stok}}</span>
                            </div>


                            <hr>
                            <p class="d-flex total-price">
                                <span>Total</span>
                            </p>
                        </div>
                        <div class="d-flex gap-3 mt-3">
                            <form action="{{ url('/cart/' . $product->nama_barang) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-primary py-2 px-4">TAMBAH KERANJANG</button>
                                <input type="hidden" id="quantity-hidden" name="quantity" value="1">
                            </form>
                        </div>
                        <div class="d-flex gap-3 mt-3">
                            <form action="{{ url('/checkout') }}" method="GET" id="buy-now-form">
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" value="1" id="buy-quantity-hidden">
                                <button type="submit" class="btn btn-primary py-2 px-4">Beli</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!-- loader -->
        <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px">
                <circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4"
                    stroke="#eeeeee" />
                <circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4"
                    stroke-miterlimit="10" stroke="#F96D00" />
            </svg></div>


        <script src="{{ asset('Pelanggan/js/jquery.min.js') }}"></script>
        <script src="{{ asset('Pelanggan/js/jquery-migrate-3.0.1.min.js') }}"></script>
        <script src="{{ asset('Pelanggan/js/popper.min.js') }}"></script>
        <script src="{{ asset('Pelanggan/js/bootstrap.min.js') }}"></script>
        <script src="{{ asset('Pelanggan/js/jquery.easing.1.3.js') }}"></script>
        <script src="{{ asset('Pelanggan/js/jquery.waypoints.min.js') }}"></script>
        <script src="{{ asset('Pelanggan/js/jquery.stellar.min.js') }}"></script>
        <script src="{{ asset('Pelanggan/js/owl.carousel.min.js') }}"></script>
        <script src="{{ asset('Pelanggan/js/jquery.magnific-popup.min.js') }}"></script>
        <script src="{{ asset('Pelanggan/js/aos.js') }}"></script>
        <script src="{{ asset('Pelanggan/js/jquery.animateNumber.min.js') }}"></script>
        <script src="{{ asset('Pelanggan/js/bootstrap-datepicker.js') }}"></script>
        <script src="{{ asset('Pelanggan/js/scrollax.min.js') }}"></script>
        <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
        <script src="{{ asset('Pelanggan/js/google-map.js') }}"></script>
        <script src="{{ asset('Pelanggan/js/main.js') }}"></script>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

        <script>
            $(document).ready(function() {
                const hargaBarang = parseInt($('#quantity').data('harga'));

                // Fungsi untuk memperbarui total harga
                function updateTotal() {
                    let quantity = parseInt($('#quantity').val());
                    if (quantity > 100) {
                        quantity = 100;
                        $('#quantity').val(quantity);
                    } else if (quantity < 1 || isNaN(quantity)) {
                        quantity = 1;
                        $('#quantity').val(quantity);
                    }

                    // Update nilai quantity-hidden untuk form submit
                    $('#quantity-hidden').val(quantity);

                    const totalHarga = quantity * hargaBarang;
                    $('#total-harga').text('Rp.' + new Intl.NumberFormat('id-ID').format(totalHarga));
                }

                // Pastikan updateTotal dijalankan saat halaman pertama dimuat
                updateTotal();

                // Event handler untuk perubahan input
                $('#quantity').on('input', updateTotal);

                // Event handler untuk tombol tambah
                $('.quantity-right-plus').on('click', function(e) {
                    e.preventDefault();
                    let quantity = parseInt($('#quantity').val());
                    if (quantity < 100) {
                        $('#quantity').val(quantity + 1);
                        updateTotal();
                    }
                });

                // Event handler untuk tombol kurang
                $('.quantity-left-minus').on('click', function(e) {
                    e.preventDefault();
                    let quantity = parseInt($('#quantity').val());
                    if (quantity > 1) {
                        $('#quantity').val(quantity - 1);
                        updateTotal();
                    }
                });
            });
        </script>
