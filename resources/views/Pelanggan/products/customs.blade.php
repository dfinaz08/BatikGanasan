<section>
    <div class="product-grid">
        @foreach ($kategori as $item)
            <div class="product-card">
                <a href="/product-single/{{ $item->nama_kategori }}/custome">
                    <div class="product-info">
                        <h13 class="product-title">{{ $item->nama_kategori }}</h13></br>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</section>
