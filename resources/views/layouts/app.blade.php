<!DOCTYPE html>
<html lang="en">

<head>
    <title>@yield('title', config('app.name'))</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('Pelanggan/css/open-iconic-bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Pelanggan/css/animate.css') }}">

    <link rel="stylesheet" href="{{ asset('Pelanggan/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Pelanggan/css/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Pelanggan/css/magnific-popup.css') }}">

    <link rel="stylesheet" href="{{ asset('Pelanggan/css/aos.css') }}">

    <link rel="stylesheet" href="{{ asset('Pelanggan/css/ionicons.min.css') }}">

    <link rel="stylesheet" href="{{ asset('Pelanggan/css/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('Pelanggan/css/jquery.timepicker.css') }}">


    <link rel="stylesheet" href="{{ asset('Pelanggan/css/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('Pelanggan/css/icomoon.css') }}">
    <link rel="stylesheet" href="{{ asset('Pelanggan/css/style.css') }}">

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
            padding: 5px 15px;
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

        .toast-success {
            background-color: #28a745 !important;
            /* Hijau */
            color: white !important;
        }
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body class="goto-here">
    {{-- Header --}}


    {{-- Navbar --}}
    @include('layouts.navbar')

    {{-- ini buat manggil konten --}}
    <main class="my-5">
        @yield('content')
        @yield('cart')
    </main>

    {{-- Footer --}}
    @include('layouts.footer')

    <script src="https://fontawesome.com/v5/icons/sign-out-alt?f=classic&s=solid"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src={{ asset('Pelanggan/js/jquery.min.js') }}></script>
    <script src={{ asset('Pelanggan/js/jquery-migrate-3.0.1.min.js') }}></script>
    <script src={{ asset('Pelanggan/js/popper.min.js') }}></script>
    <script src={{ asset('Pelanggan/js/bootstrap.min.js') }}></script>
    <script src={{ asset('Pelanggan/js/jquery.easing.1.3.js') }}></script>
    <script src={{ asset('Pelanggan/js/jquery.waypoints.min.js') }}></script>
    <script src={{ asset('Pelanggan/js/jquery.stellar.min.js') }}></script>
    <script src={{ asset('Pelanggan/js/owl.carousel.min.js') }}></script>
    <script src={{ asset('Pelanggan/js/jquery.magnific-popup.min.js') }}></script>
    <script src={{ asset('Pelanggan/js/aos.js') }}></script>
    <script src={{ asset('Pelanggan/js/jquery.animateNumber.min.js') }}></script>
    <script src={{ asset('Pelanggan/js/bootstrap-datepicker.js') }}></script>
    <script src={{ asset('Pelanggan/js/scrollax.min.js') }}></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
    <script src={{ asset('Pelanggan/js/google-map.js') }}></script>
    <script src={{ asset('Pelanggan/js/main.js') }}></script>

    <script>
        @if (session('success'))
            toastr.success("{{ session('success') }}");
        @endif

        @if (session('error'))
            toastr.error("{{ session('error') }}");
        @endif
    </script>

</body>

</html>
