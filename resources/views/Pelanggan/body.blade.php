<style>
    /* Container for search bar */
    .search-container {
        display: flex;
        align-items: center;
        background-color: #f2f2f2;
        /* Light background */
        border-radius: 90px;
        /* Rounded corners like in the Tokopedia style */
        width: 600px;
        margin: 0 auto;
        box-shadow: 0px 3px 10px rgba(0, 0, 0, 0.1);
    }

    /* Input field styling */
    .search-input {
        border: none;
        font-size: 16px;
        outline: none;
        background-color: transparent;
        color: #333;
        padding-left: 20px;
        padding-right: 10px;
        width: 100%;
    }

    /* Search button styling */
    .search-btn {
        background-color: #04AA6D;
        /* Warna hijau */
        color: white;
        border: none;
        border-radius: 0 30px 30px 0;
        /* Hanya melengkung di sisi kanan */
        padding: 10px 20px;
        font-size: 16px;
        cursor: pointer;
        transition: background-color 0.3s ease;
        margin-left: 5px;
        /* Menghilangkan jarak antara input dan tombol */
    }

    .search-btn:hover {
        background-color: #039a5d;
        /* Warna saat hover */
    }

    /* Product Card */
    .product-card {
        background-color: #fff;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        margin-bottom: 30px;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
    }

    .product-img {
        position: relative;
        width: 100%;
        height: 200px;
        /* Adjust for height */
        overflow: hidden;
    }

    .product-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .product-badge {
        position: absolute;
        top: 10px;
        left: 10px;
        background-color: #f8b400;
        color: white;
        padding: 5px 10px;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: bold;
    }

    .product-info {
        padding: 15px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .product-title {
        font-weight: bold;
        font-size: 0.8rem;
        color: #333;
        margin-bottom: 10px;
    }

    .product-categori {
        font-weight: bold font-size: 0.8rem;
        color: #333;
        margin-bottom: 10px;
    }

    .product-price {
        font-size: 1rem;
        color: #e74c3c;
        font-weight: bold;
    }

    .old-price {
        text-decoration: line-through;
        font-size: 0.9rem;
        color: #7f8c8d;
        margin-left: 10px;
    }

    .product-location {
        display: flex;
        align-items: center;
        font-size: 0.85rem;
        color: #7f8c8d;
    }

    .location-icon {
        margin-right: 5px;
    }

    .product-rating {
        display: flex;
        align-items: center;
        margin-top: 5px;
    }

    .rating-star {
        color: #f39c12;
        margin-right: 5px;
    }

    .sold-count {
        font-size: 0.85rem;
        color: #7f8c8d;
        margin-left: 10px;
    }

    /* Product Grid */
    .product-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        /* Selalu 5 kolom */
        gap: 20px;
    }

    .product-grid .product {
        max-width: 200px;
        /* Tetapkan ukuran maksimal produk */
        width: 100%;
    }

    /* Navbar Styling */
    nav ul {
        display: flex;
        align-items: center;
        list-style: none;
        gap: 0.8rem;
        /* Reduce gap between items */
        padding: 0.5rem;
        /* Reduce padding to make the navbar smaller */
    }

    nav ul li a {
        text-decoration: none;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #f73a3d;
        font-weight: 600;
        padding: 5px 10px;
        /* Reduce padding for more compact buttons */
        transition: all 300ms, background-color 300ms;
        border-radius: 30px;
        /* Smaller border radius for a compact oval look */
        border-bottom: 1px solid #f73a3d;
        font-size: 0.9rem;
        /* Slightly smaller font size */
    }

    nav ul li a:hover {
        color: #f73a3d;
        background-color: #f2f2f2;
        /* Background color on hover */
        border-bottom: 1px solid white;
        border-radius: 30px;
        /* Maintain compact shape on hover */
    }

    nav ul li a.dropdown-toggle {
        color: #f73a3d;
        font-weight: 600;
        padding: 1px 0;
        transition: all 300ms;
        border-bottom: 1px solid #f73a3d;
    }

    nav ul li a.dropdown-toggle:hover {
        color: orangered;
        border-bottom: 1px solid white;
    }

    .navbar-brand {
        font-size: 1rem;
        /* Smaller brand text */
        font-weight: bold;
    }

    .navbar-toggler {
        padding: 0.25rem 0.75rem;
        /* Make the toggler button smaller */
    }

    .navbar-collapse {
        justify-content: flex-end;
        /* Align navigation items to the right */
    }

    .slider-text {
        width: 40%;
        /* Mengatur lebar area teks */
        padding: 20px;
        color: #fff;
        z-index: 2;
    }

    .slider-text h1 {
        font-size: 2.5rem;
        /* Mengurangi ukuran font agar lebih kompak */
        color: #fff;
    }

    .slider-text p {
        font-size: 1.1rem;
        /* Sedikit lebih kecil dari sebelumnya */
        color: #fff;
    }

    .img-fluid {
        z-index: 1;
        left: 110%;
        /* Memastikan gambar tidak bergeser ke kanan */
    }

    p.mb-4 {
        width: 100%;
        /* Mengizinkan teks menggunakan seluruh lebar */
        text-align: justify;
        color: #f2f2f2;
    }

    h3 {
        text-align: justify;
        width: 100%;
        padding: 0.3rem;
        color: #f2f2f2;
    }

    .cat {
        width: 100%;
        flex-grow: 1;
        text-align: justify;
        padding: 0.3rem;
    }

    .product {
        background-color: white;
        border-radius: 15px;
        /* Membuat border lebih melengkung */
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        /* Menambahkan bayangan lembut */
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        /* Menambahkan animasi saat hover */
    }

    .product:hover {
        transform: translateY(-10px);
        /* Mengangkat sedikit produk saat hover */
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        /* Menambah efek bayangan saat hover */
    }

    .img-prod {
        border-radius: 15px 15px 0 0;
        /* Membuat bagian atas gambar lebih melengkung */
        overflow: hidden;
        /* Menjaga gambar tetap di dalam border */
    }

    .text {
        border-radius: 0 0 15px 15px;
        /* Membuat bagian bawah konten melengkung */
        color: #f2f2f2;
    }

    html {
        scroll-behavior: smooth;
    }
</style>

<body class="goto-here">
    <div class="py-1 bg-black">
        <div class="container">
            <div class="row no-gutters d-flex align-items-start align-items-center px-md-0">
                <div class="col-lg-12 d-block">
                    <div class="row d-flex">
                        <div class="col-md pr-4 d-flex topper align-items-center">
                            <div class="icon mr-2 d-flex justify-content-center align-items-center">
                            </div>

                        </div>
                        <div class="col-md pr-4 d-flex topper align-items-center">
                            <div class="icon mr-2 d-flex justify-content-center align-items-center">
                            </div>
                        </div>
                        <div class="col-md-5 pr-4 d-flex topper align-items-center text-lg-right">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
        <div class="container">
            <a class="navbar-brand" href="">BATIK GANASAN SUBANG</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav"
                aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="oi oi-menu"></span> Menu
            </button>

            <div class="collapse navbar-collapse" id="ftco-nav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item active">
                        <nav>
                            <ul>
                                <div class="search-container">
                                    <input type="text" placeholder="Cari di Website Anda" class="search-input">
                                    <button class="search-btn">Search</button>
                                </div>
                                <li>
                                    <a href="/">Home</a>
                                </li>
                                <li>
                                    <a href="/about">Gallery</a>
                                </li>
                                <li>
                                    <a href="#PesanCustom">Custom</a>
                                </li>
                                <li>
                                    <a href="/cart"><span class="icon-shopping_cart"></span>[0]</a>
                                </li>
                                <li>
                                    <a href="/login">REGISTRASI</a>
                                </li>
                            </ul>
                        </nav>
            </div>
    </nav>
    <!-- END nav -->
    <section id="home-section" class="hero">
        <div class="home-slider owl-carousel">
            <div class="slider-item js-fullheight">
                <div class="overlay"></div>
                <div class="container-fluid p-0">
                    <div class="row d-md-flex no-gutters slider-text align-items-center justify-content-end"
                        data-scrollax-parent="true">
                        <img class="one-third order-md-last img-fluid" src="Pelanggan/images/motif batik.jpg"
                            alt="" />
                        <div class="one-forth d-flex align-items-center ftco-animate"
                            data-scrollax=" properties: { translateY: '70%' }">
                            <div class="text">
                                <span class="subheading">#New Arrival</span>
                                <div class="horizontal">
                                    <h1 class="mb-4 mt-3">New Shoes Winter Collection</h1>
                                    <p class="mb-4">
                                        is simply dummy text of the printing and typesetting industry. Lorem Ipsum has
                                        been the industry's standard dummy text ever since the 1500s, when an unknown
                                        printer took a galley of type and scrambled it to make a type specimen book. It
                                        has survived not only five centuries, but also the leap into electronic
                                        typesetting, remaining essentially unchanged. It was popularised in the 1960s
                                        with the release of Letraset sheets containing Lorem Ipsum passages, and more
                                        recently with desktop publishing software like Aldus PageMaker including
                                        versions of Lorem Ipsum
                                    </p>

                                    <p><a href="/about" class="btn-custom">Kunjungi Gallery</a></p>
                                </div>
                            </div>

                            <div class="text">
                                <div class="horizontal">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="slider-item js-fullheight">
                <div class="overlay"></div>
                <div class="container-fluid p-0">
                    <div class="row d-flex no-gutters slider-text align-items-center justify-content-end"
                        data-scrollax-parent="true">
                        <img class="one-third order-md-last img-fluid" src="Pelanggan/images/bg_2.png" alt="" />
                        <div class="one-forth d-flex align-items-center ftco-animate"
                            data-scrollax=" properties: { translateY: '70%' }">
                            <div class="text">
                                <span class="subheading">#New Arrival</span>
                                <div class="horizontal">
                                    <h1 class="mb-4 mt-3">New Shoes Winter Collection</h1>
                                    <p class="mb-4">
                                        is simply dummy text of the printing and typesetting industry. Lorem Ipsum has
                                        been the industry's standard dummy text ever since the 1500s, when an unknown
                                        printer took a galley of type and scrambled it to make a type specimen book.
                                    </p>

                                    <p><a href="/about" class="btn-custom">Kunjungi Gallery</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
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
</body>
