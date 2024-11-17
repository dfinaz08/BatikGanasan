@extends('layouts.V_app')

@section('title', 'Custom Order')

@section('cart')
    <section class="ftco-section ftco-cart">
        <div class="container">
            <div class="row">
                <div class="col-md-12 ftco-animate mt-1">
                    <div class="cart-list">
                        <form action="{{ route('checkout.selected') }}" method="POST">
                            @csrf
                            <table class="table">
                                <thead class="thead-primary">
                                    <tr class="text-center">
                                        <th>Pilih</th>
                                        <th>Gambar</th>
                                        <th>Produk</th>
                                        <th>Harga</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($cart as $item)
                                        <tr>
                                            <td>
                                                <input type="checkbox" name="selected_carts[]" value="{{ $item->id_cart }}"
                                                    class="product-select">
                                            </td>
                                            <td class="image-prod">
                                                <img width="100" src="{{ asset('images/' . $item->barang->image) }}"
                                                    alt="{{ $item->barang->nama_barang }}">
                                            </td>
                                            <td>{{ $item->barang->nama_barang }}</td>
                                            <td>{{ number_format($item->barang->harga_barang, 0, ',', '.') }}</td>
                                            <td>{{ $item->qty }}</td>
                                            <td class="total-row">{{ number_format($item->sub_total, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <button type="submit" class="btn btn-primary py-2 px-4 mt-3">Checkout Sekarang</button>
                        </form>

                    </div>
                </div>
            </div>
            <div class="row justify-content-start">
                <div class="col col-lg-5 col-md-6 mt-5 cart-wrap ftco-animate">
                    <div class="cart-total mb-3">
                        <h3>Cart Totals</h3>
                        <div id="cart-totals-container">
                            <!-- Total barang akan diperbarui oleh JavaScript -->
                        </div>
                        <hr>
                        <p class="d-flex total-price">
                            <span>Total Semua Barang</span>
                            <span id="total">Rp0</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            function calculateTotal() {
                let total = 0;

                // Iterasi semua checkbox yang dipilih
                $('.product-select:checked').each(function() {
                    const row = $(this).closest('tr');
                    const totalRow = parseFloat(row.find('.total-row').text().replace(/[^\d]/g,
                        '')); // Ambil nilai total
                    total += totalRow;
                });

                // Perbarui tampilan total
                $('#total').text(total.toLocaleString('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                }));
            }

            // Ketika checkbox berubah, hitung ulang total
            $('.product-select').on('change', calculateTotal);

            // Hitung saat halaman pertama kali dimuat
            calculateTotal();
        });
    </script>




@endsection
