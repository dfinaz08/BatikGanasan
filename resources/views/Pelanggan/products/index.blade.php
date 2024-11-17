<section class="ftco-section bg-light">
    <div class="container">
        @if ($product->isEmpty())
            <div class="mt-2">
                <p style="font-weight: bold; color:black; font-size:25px">Hasil Pencarian</p>
                <h9 style="color: rgb(78, 76, 76)"><b>Oopss, Produk tidak ditemukan !!!</b></h9>
                <h9><a style="color: red" href="/index"> gunakan kata kunci lain </a></h9>
            </div>
            <h5>
                <div class="mt-5">
                    <p style="font-weight: bold">REKOMENDASI UNTUK ANDA</p>
                </div>
            </h5>
            <div class="product-grid">
                @foreach ($rekomendasi as $recommendation)
                    <div class="product-card">
                        <a href="product-single/{{ $recommendation->nama_barang }}">
                            <div class="product-img">
                                <img src="{{ asset('images/' . $recommendation->image) }}"
                                    alt="{{ $recommendation->nama_barang }}">
                            </div>
                            <div class="product-info">
                                <h13 class="product-title">{{ $recommendation->nama_barang }}</h13></br>
                                <h15 class="product-categori" style="padding-top: 0px">{{ $recommendation->kategori->nama_kategori }}</h15>
                                <div class="product-price">
                                    Rp{{ number_format($recommendation->harga_barang, 0, ',', '.') }}
                                </div>
                                <div class="product-rating">
                                    <span class="rating-star"><i class="ion-ios-star"></i></span>
                                    {{ $recommendation->rating }}
                                    <span class="sold-count">{{ $recommendation->stok }} stok tersedia</span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Tampilkan Produk Yang Ditemukan -->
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
                                <h15 class="product-categori" style="padding-top: 0px">{{ $product->kategori->nama_kategori }}</h15>
                                <div class="product-price">
                                    Rp{{ number_format($product->harga_barang, 0, ',', '.') }}
                                </div>
                                <div class="product-rating">
                                    <span class="rating-star"><i class="ion-ios-star"></i></span>
                                    {{ $product->rating }}
                                    <span class="sold-count">{{ $product->stok }} stok tersedia</span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
        <h5 id="PesananCustom"><b>PESAN CUSTOM</b></h5>
        @include('Pelanggan.products.customs')
    </div>
</section>
