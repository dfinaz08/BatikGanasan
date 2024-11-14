@extends('layouts.V_app')

@section('title', 'Custom Order')

@section('cart')
    <section class="ftco-section ftco-cart">
        <div class="container">
            <div class="row">
                <div class="col-md-12 ftco-animate mt-1">
                    <div class="cart-list">
                        <table class="table">
                            <thead class="thead-primary">
                                <tr class="text-center">
                                    <th>Pilih</th>
                                    <th>&nbsp;</th>
                                    <th>&nbsp;</th>
                                    <th>Product</th>
                                    <th>Harga</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cart as $item)
                                    <tr id="cart-item-{{ $item->id_barang }}" class="text-center">
                                        <td>
                                            <input type="checkbox" class="product-select"
                                                data-price="{{ $item->sub_total }}" data-id="{{ $item->id_barang }}">
                                        </td>
                                        <td class="product-remove">
                                            <a href="javascript:void(0)"
                                                onclick="removeFromCart({{ $item->id_barang }})"><span
                                                    class="ion-ios-close"></span></a>
                                        </td>
                                        <td class="image-prod">
                                            <img width="150" src="{{ asset('images/' . $item->produk->image) }}">
                                        </td>
                                        <td class="product-name">
                                            <!-- Link ke halaman produk berdasarkan id_barang -->
                                            <a href="{{ route('product_single', $item->produk->nama_barang) }}" class="product-link">
                                                <h3>{{ $item->produk->nama_barang }}</h3>
                                            </a>
                                        </td>
                                        <td class="price">{{ number_format($item->produk->harga_barang, 0, ',', '.') }}
                                        </td>
                                        <td class="quantity">
                                            <span id="quantity-{{ $item->id_barang }}">{{ $item->qty }}</span>
                                        </td>
                                        <td class="total-price">
                                            <span
                                                id="total-price-{{ $item->id_barang }}">{{ number_format($item->sub_total, 0, ',', '.') }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row justify-content-start">
                <div class="col col-lg-5 col-md-6 mt-5 cart-wrap ftco-animate">
                    <div class="cart-total mb-3">
                        <h3>Cart Totals</h3>
                        <p class="d-flex">
                            <span>Selected Items Total</span>
                            <span id="selected-total">0</span>
                        </p>
                        <p class="d-flex">
                            <span>Delivery</span>
                            <span>$0.00</span>
                        </p>
                        <hr>
                        <p class="d-flex total-price">
                            <span>Total</span>
                            <span id="total">0</span>
                        </p>
                    </div>
                    <p class="text-center"><a href="/checkout" class="btn btn-primary py-3 px-4">Proceed to Checkout</a></p>
                </div>
            </div>
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // ketika checkbox di klik, update select total
            $('.product-select').on('change', function() {
                updateSelectedTotal();
            });

            function updateSelectedTotal() {
                let selectedTotal = 0;

                // pengulangan pengitungan
                $('.product-select:checked').each(function() {
                    let price = parseFloat($(this).data('price'));
                    selectedTotal += price;
                });

                // update yang dipilih
                $('#selected-total').text(selectedTotal.toLocaleString('id-ID', {
                    style: 'currency',
                    currency: 'IDR'
                }));
                $('#total').text(selectedTotal.toLocaleString('id-ID', {
                    style: 'currency',
                    currency: 'IDR'
                }));
            }

            window.updateQuantity = function(id_barang, change) {
                let quantityElement = $('#quantity-' + id_barang);
                let currentQuantity = parseInt(quantityElement.text());

            function removeFromCart(id_barang) {
                $.ajax({
                    url: "{{ route('cart.destroy', '') }}/" + id_barang,
                    type: 'DELETE',
                    data: {
                        "_token": "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        //menghapus item di tabel
                        $('#cart-item-' + id_barang).remove();

                        // Update subtotal and total
                        updateSelectedTotal();
                    }
                });
            }
        }
        });
    </script>
@endsection
