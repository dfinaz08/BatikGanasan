<nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
    <div class="container">
        <a class="navbar-brand" href="">BATIK GANASAN SUBANG</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav"
            aria-expanded="false" aria-label="Toggle navigation">
            <span class="oi oi-menu"></span> Menu
        </button>

        <div class="collapse navbar-collapse" id="ftco-nav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item active">
                    <nav>
                        <ul>
                            <form action="{{ route('product.user') }}" method="GET">
                                <div class="search-container">
                                    <input type="text" placeholder="Cari Barang yang di inginkan"
                                        class="search-input" name="search">
                                    <button class="search-btn" type="submit">Search</button>
                                </div>
                            </form>
                            <li>
                                <a href="/index">Home</a>
                            </li>
                            <li>
                                <a href="/about">Gallery</a>
                            </li>
                            <li>
                                <a href="#PesanCustom">Custom</a>
                            </li>
                            <li>
                                <a href="/cart"><span class="icon-shopping_cart"></span>{{ $count }}</a>
                            </li>
                            <li>
                                <a href="{{ url('/logout') }}"><span class="fas fa-sign-out-alt">Keluar</span></a>
                            </li>
                        </ul>
                    </nav>
        </div>
</nav>
