@extends('layouts.app')

@section('title', 'Home')

@section('content')
    @include('layouts.hero')
    @include('Pelanggan.products.index')
@endsection
