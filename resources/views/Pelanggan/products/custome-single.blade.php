@extends('layouts.app')

@section('title', 'Cutome Order')

@section('content')

    <style>
        .text-content {
            max-width: 100%;
            /* Membatasi lebar maksimum */
            white-space: nowrap;
            /* Menghindari teks membungkus ke baris baru */
            overflow: hidden;
            /* Menyembunyikan teks yang melebihi batas */
            text-overflow: ellipsis;
            /* Menambahkan tanda elipsis (...) jika teks terlalu panjang */
        }
    </style>
    <section class="ftco-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-10 ftco-animate">
                    <form action="#" class="billing-form">
                        <h3 class="mt-5 billing-heading text-dark"><strong>{{ $custom->nama }} CUSTOM</strong>
                        </h3>
                        <div class="row mt-3">
                            <div class="cart-total mt-0">
                                <h3 class="mt-1">Deskripsi</h3>
                                <p style="text-align: justify; color:#000">{{ $custom->deskripsi }}</p>
                                <p style="text-align: justify; color:#000">{{ $custom->catatan }}</p>
                    </form>
                </div>
            </div>
            </form><!-- END -->
        </div> <!-- .col-md-8 -->
        </div>
        </div>
    </section> <!-- .section -->
@endsection
