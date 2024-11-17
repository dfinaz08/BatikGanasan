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
                <div class="col-lg-6 mb-5 ftco-animate" style="padding-top:20px">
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
                                <span style="color: #F36819;margin-left:5px;font-weight:bold"> {{ $product->stok }}</span>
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
                                <form action="{{ url('/checkout/'.$product->nama_barang) }}" method="POST" id="buy-now-form">
                                    @csrf
                                    <button type="submit" class="btn btn-primary py-2 px-4">Beli</button>
                                    <input type="hidden" name="quantity" id="buy-now-quantity" value="1">
                                </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
            $(document).ready(function() {
                const hargaBarang = parseInt($('#quantity').data('harga'));
                const maxStock = parseInt("{{ $product->stok }}"); // Get stock value from the server

                // Function to update total price and check button states
                function updateTotal() {
                    let quantity = parseInt($('#quantity').val());

                    // Enforce stock limits
                    if (quantity > maxStock) {
                        quantity = maxStock;
                        $('#quantity').val(quantity);
                    } else if (quantity < 1 || isNaN(quantity)) {
                        quantity = 1;
                        $('#quantity').val(quantity);
                    }

                    // Update the hidden quantity fields for both forms
                    $('#quantity-hidden').val(quantity);
                    $('#buy-now-quantity').val(quantity);

                    const totalHarga = quantity * hargaBarang;
                    $('#total-harga').text('Rp.' + new Intl.NumberFormat('id-ID').format(totalHarga));

                    // Disable "+" button if quantity reaches max stock
                    if (quantity >= maxStock) {
                        $('.quantity-right-plus').prop('disabled', true);
                    } else {
                        $('.quantity-right-plus').prop('disabled', false);
                    }

                    // Disable "-" button if quantity is 1
                    if (quantity <= 1) {
                        $('.quantity-left-minus').prop('disabled', true);
                    } else {
                        $('.quantity-left-minus').prop('disabled', false);
                    }
                }

                // Ensure updateTotal runs on page load
                updateTotal();

                // Event handler for quantity input changes
                $('#quantity').on('input', updateTotal);

                // Event handler for the "+" button
                $('.quantity-right-plus').on('click', function(e) {
                    e.preventDefault();
                    let quantity = parseInt($('#quantity').val());
                    if (quantity < maxStock) {
                        $('#quantity').val(quantity + 1);
                        updateTotal();
                    }
                });

                // Event handler for the "-" button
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
