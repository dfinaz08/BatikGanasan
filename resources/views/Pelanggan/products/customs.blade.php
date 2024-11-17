<section>
    <div class="product-grid">
        @foreach ($custom as $custom)
            <div class="product-card">
                <a href="/{{ $custom->nama }}/custome">
                    <div class="product-info">
                        <h13 class="product-title">{{ $custom->nama }}</h13>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</section>
