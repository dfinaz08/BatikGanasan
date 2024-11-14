@extends('Admin.layouts.app')

@section('auth')


    @if (\Request::is('static-sign-up'))
        @include('Admin.layouts.nav')
        @yield('content')
        @include('Admin.layouts.footer')
    @elseif (\Request::is('static-sign-in'))
        @include('Admin.layouts.nav')
        @yield('content')
        @include('Admin.layouts.footer')
    @else
        @if (\Request::is('rtl'))
            @include('Admin.layouts.navbars.auth.sidebar-rtl')
            <main class="main-content position-relative max-height-vh-100 h-100 mt-1 border-radius-lg overflow-hidden">
                @include('Admin.layouts.navbars.auth.nav-rtl')
                <div class="container-fluid py-4">
                    @yield('content')
                    @include('Admin.layouts.footer')
                </div>
            </main>
        @elseif (\Request::is('profile'))
            @include('Admin.layouts.sidebar')
            <div class="main-content position-relative bg-gray-100 max-height-vh-100 h-100">
                @include('Admin.layouts.nav')
                @yield('content')
            </div>
        @elseif (\Request::is('virtual-reality'))
            @include('Admin.layouts.nav')
            <div class="border-radius-xl mt-3 mx-3 position-relative"
                style="background-image: url(' Admin/assets/img/vr-bg.jpg') ; background-size: cover;">
                @include('Admin.layouts.sidebar')
                <main class="main-content mt-1 border-radius-lg">
                    @yield('content')
                </main>
            </div>
            @include('Admin.layouts.footer')

            {{-- tampilan --}}
            {{-- ketika requestnya login dan register maka include dan yield yang dijalankan seperti dibawah, yaitu tanpa side bar --}}
        @elseif (\Request::is('login', 'register'))
            <main
                class="main-content position-relative max-height-vh-100 h-100 mt-1 border-radius-lg {{ Request::is('rtl') ? 'overflow-hidden' : '' }}">
                {{-- @include('Admin.layouts.nav') --}}
                <div class="container-fluid py-4">

                    @yield('content')
                    @include('Admin.layouts.footer')
                </div>
            </main>

        @elseif (\Request::is('produk'))
        @include('Admin.layouts.sidebar')
        <div class="main-content position-relative bg-gray-100 max-height-vh-100 h-100">
            @include('Admin.layouts.nav')
            @yield('content')
            @yield('kategori')
        </div>
        @elseif (\Request::is('custom'))
        @include('Admin.layouts.sidebar')
        <div class="main-content position-relative bg-gray-100 max-height-vh-100 h-100">
            @include('Admin.layouts.nav')
            @yield('content')
        </div>
        @else
            @include('Admin.layouts.sidebar')
            <main
                class="main-content position-relative max-height-vh-100 h-100 mt-1 border-radius-lg {{ Request::is('rtl') ? 'overflow-hidden' : '' }}">

                <div class="container-fluid py-4">
                    @yield('content')
                    @include('Admin.layouts.footer')
                </div>
            </main>
        @endif
    @endif
@endsection
