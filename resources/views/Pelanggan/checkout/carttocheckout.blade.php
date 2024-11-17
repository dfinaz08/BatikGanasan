<style>
    .shadow-box {
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        margin-top: 20px;
    }

    .image-prod {
        margin-right: 20px;
    }

    .cart-detail {
        margin: auto;
        max-height: 400px;
        /* Batas tinggi agar tidak terlalu panjang */
        overflow-y: auto;
        /* Scroll bar muncul jika konten terlalu panjang */
    }

    .cart-total {
        padding: 20px;
        border-radius: 8px;
    }

    .ringkasan-belanja {
        border-top: 1px solid #ddd;
        border-bottom: 1px solid #ddd;
        font-size: 20px;
        color: black;
        padding: 10px 0;
        margin-bottom: 15px;
    }

    .detail {
        color: black;
        margin-bottom: 5px;
    }

    .description {
        display: inline-block;
    }

    .scrollable-content {
        max-height: 200px;
        /* Ketinggian maksimal */
        overflow-y: auto;
        /* Scroll otomatis jika tinggi lebih dari batas */
        padding-right: 10px;
    }

    .total-price {
        margin-top: 15px;
    }

    .d-flex {
        gap: 10px;
    }

    .mb-5 {
        margin-bottom: 2rem !important;
    }

    /* Hilangkan scrollbar di Webkit (opsional, jika tidak diinginkan) */
    .scrollable-content::-webkit-scrollbar {
        width: 5px;
    }

    .scrollable-content::-webkit-scrollbar-thumb {
        background: #ddd;
        border-radius: 10px;
    }
</style>

@extends('layouts.app')
@section('title', 'Checkout')
@section('content')
    <section class="ftco-section">
        <div class="container">
            <div class="row justify-content-center align-items-center mt-5">
                <!-- Kolom Kiri: Daftar Produk -->
                <div class="col-md-7 mt-5">
                    @if ($cartItems->isEmpty())
                        <p>Tidak ada barang yang dipilih untuk checkout.</p>
                    @else
                        @foreach ($cartItems as $item)
                            <div class="d-flex mt-4 mb-5 shadow-box">
                                <div class="image-prod">
                                    <img src="{{ asset('images/' . $item->barang->image) }}"
                                        alt="{{ $item->barang->nama_barang }}" width="180" height="160">
                                </div>
                                <div class="ml-3">
                                    <h5><strong>{{ $item->barang->nama_barang }}</strong></h5>
                                    <p class="detail">Kategori: {{ $item->barang->kategori->nama_kategori }}</p>
                                    <p class="detail"> Rp.{{ number_format($item->barang->harga_barang) }} (x{{$item->qty }})</p>
                                    <p class="detail">Sub Total: {{ number_format($item->sub_total) }}</p>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>

                <!-- Kolom Kanan: Ringkasan Belanja -->
                <div class="col-md-4">
                    <div class="cart-detail cart-total bg-light shadow-box text-center">
                        <p class="ringkasan-belanja"><strong>Ringkasan Belanja</strong></p>
                        <div class="d-flex justify-content-between mt-3">
                            <span style="color: #605e5e">User</span>
                            <span style="color: #605e5e">{{ Auth::user()->name }}</span>
                        </div>
                        <div class="d-flex justify-content-between mt-3 cart-detail">
                            <span style="color: #605e5e; text-align:left;">Nama Barang</span>
                            <div class="scrollable-content" style="color: #605e5e; font-size:13px; text-align:right;">
                                @foreach ($namaBarangDipilih as $namaBarangDipilih)
                                    <div>{{ $namaBarangDipilih }}</div>
                                @endforeach
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mt-3">
                            <span style="color: black"><strong>Total Belanja</strong></span>
                            <span style="color: red;">Rp{{ number_format($totalBelanja, 0, ',', '.') }}</span>
                        </div>
                        <hr>
                        <p><a href="#" class="btn btn-primary py-3 px-4 w-100">Bayar</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection


<script>
    function toggleDescription(button) {
        const fullDescription = button.previousElementSibling;
        const shortDescription = fullDescription.previousElementSibling;

        if (fullDescription.classList.contains('d-none')) {
            fullDescription.classList.remove('d-none');
            shortDescription.classList.add('d-none');
            button.textContent = 'Tutup';
        } else {
            fullDescription.classList.add('d-none');
            shortDescription.classList.remove('d-none');
            button.textContent = 'Lihat Selengkapnya';
        }
    }
</script>

<style>
    .description {
        display: inline;
    }

    .full-description {
        display: inline;
    }

    .d-none {
        display: none;
    }
</style>
