<section class="ftco-section bg-light">
    <div class="container">
        <h5><b>PRODUK YANG TERSEDIA</b></h5>
        <div class="product-grid">
            @foreach ($product as $product)
                <div class="product-card">
                    <a href="product-single/{{ $product->nama_barang }}">
                        <div class="product-img">
                            <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->nama_barang }}">
                        </div>
                        <div class="product-info">
                            <h13 class="product-title">{{ $product->nama_barang }}</h13></br>
                            <h15 class="product-categori"> {{ $product->kategori->nama_kategori }}</h15>
                            <div class="product-price">
                                Rp{{ number_format($product->harga_barang, 0, ',', '.') }}
                            </div>
                            <div class="product-rating">
                                <span class="rating-star"><i class="ion-ios-star"></i></span>
                                {{ $product->rating }}
                                <span class="sold-count">{{ $product->stok }} stok tersedia</span>
                            </div>
                    </a>
                </div>
        </div>
        @endforeach
    </div>
    </br>
    <h5 id="PesanCustom"><b>PESAN CUSTOM</b></h5>
    @include('Pelanggan.products.customs')
    </div>
</section>
