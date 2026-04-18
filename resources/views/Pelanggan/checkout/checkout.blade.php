<style>
    /* Shadow Box Styling */
    .shadow-box {
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        margin-right: 15px;
        width: 300px;
        max-width: 350px;
        /* Hindari box terlalu lebar */
        margin-top: -150px;
        /* Atur posisi lebih ke atas */
    }

    /* Style untuk memperbesar jarak antar elemen */
    .cart-detail p {
        margin-bottom: 10px;
        font-size: 16px;
    }

    .cart-detail .d-flex span {
        margin-right: 10px;
        /* Jarak antar teks dalam div */
    }
</style>
@extends('layouts.app')
@section('title', 'Checkout')
@section('content')
    <section class="ftco-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-10 ftco-animate mt-5">
                    <form action="#" class="billing-form">
                        <h5 class="mt-5 text-dark"><strong>Barang yang dibeli</strong></h5>
                        <div class="row">
                            <!-- Bagian Kiri: Daftar Produk -->
                            <div class="col-md-8">
                                @foreach ($produk as $item)
                                    <div class="d-flex mt-4">
                                        <div class="image-prod">
                                            <img src="{{ asset('images/' . $item->barang->image) }}"
                                                alt="{{ $item->barang->nama_barang }}" width="180" height="160">
                                        </div>
                                        <div class="ml-3">
                                            <h5><strong>{{ $item->barang->nama_barang }}</strong></h5>
                                            <p>Qty: {{ $item->qty }}</p>
                                            <p>Sub Total: Rp{{ number_format($item->total_harga, 0, ',', '.') }}</p>
                                            <p>Deskripsi: <span>{{ $item->barang->deskripsi }}</span></p>
                                            @if (strlen($item->barang->deskripsi) > 50)
                                                <button class="btn btn-link p-0 toggle-description"
                                                    onclick="toggleDescription(this)">Lihat Selengkapnya</button>
                                            @endif
                                            <span class="full-description d-none">{{ $item->barang->deskripsi }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Bagian Kanan: Ringkasan Belanja -->
                            <!-- Bagian Kanan: Ringkasan Belanja -->
                            <!-- Bagian Kanan: Ringkasan Belanja -->
                            <div class="col-md-12 d-flex justify-content-end" style="margin-top: -30px;">
                                <div class="cart-detail cart-total bg-light p-5 shadow-box"
                                    style="position: relative; top: -30px;">
                                    <p class="mt-0"
                                        style="color: black; font-size:20px; border-top: 1px solid #ddd; border-bottom:1px solid #ddd; padding-top: -19px; text-align:center;">
                                        <strong>Ringkasan Belanja</strong>
                                    </p>
                                    <div class="d-flex justify-content-between mt-3" style="margin-bottom: 10px;">
                                        <span style="color: #605e5e">User</span>
                                        <span style="color: #605e5e">{{ Auth::user()->name }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mt-3" style="margin-bottom: 10px;">
                                        <span style="color: #605e5e">Harga (1 barang)</span>
                                        <span style="color: #605e5e">{{ $item->barang->harga_barang }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mt-3" style="margin-bottom: 10px;">
                                        <span style="color: #605e5e">Nama Barang</span>
                                        <span style="color: #605e5e">{{ $item->barang->nama_barang }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mt-3" style="margin-bottom: 15px;">
                                        <span style="color: black"><strong>Total Belanja</strong></span>
                                        <span
                                            style="color: red;">Rp{{ number_format($item->total_harga, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between" style="margin-bottom: 15px;">
                                        <span>Biaya Jasa Aplikasi</span>
                                        <span>Rp500</span>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between total-price mt-3"
                                        style="margin-bottom: 20px;">
                                        <span><strong>Total Tagihan</strong></span>
                                        <span
                                            style="color: black; font-size: 18px;">Rp{{ number_format($item->total_harga + 1000 + 500, 0, ',', '.') }}</span>
                                    </div>
                                    <form action="{{ route('checkout.process') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="total_harga" value="{{ $totalBelanja }}">
                                        <button onclick="payNow()">Bayar Sekarang</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </form><!-- END -->
                </div>
            </div>
        </div>
    </section>
@endsection
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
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
<script>
    function payNow() {
        $.ajax({
            url: '{{ route("process.payment") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                total_harga: {{ $totalHarga }},
            },
            success: function(response) {
                snap.pay(response.snap_token, {
                    onSuccess: function(result) {
                        alert('Pembayaran berhasil!');
                        console.log(result);
                    },
                    onPending: function(result) {
                        alert('Pembayaran tertunda!');
                        console.log(result);
                    },
                    onError: function(result) {
                        alert('Pembayaran gagal!');
                        console.log(result);
                    },
                    onClose: function() {
                        alert('Anda menutup popup tanpa menyelesaikan pembayaran');
                    }
                });
            },
            error: function(xhr, status, error) {
                console.error(error);
                alert('Terjadi kesalahan saat memproses pembayaran.');
            }
        });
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
