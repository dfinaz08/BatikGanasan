@extends('Admin.layouts.auth')

@section('content')
<div class="container">
    <h4>FORM CUSTOM</h4>
    <form action="{{ route('custom.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Nama Produk Custom</label>
            <input type="text" class="form-control" id="nama" name="nama" required>
        </div>
        <div class="mb-3">
            <label for="name" class="form-label">Deskripsi</label>
            <input type="text" class="form-control" id="deskripsi" name="deskripsi" required>
        </div>
        <div class="mb-3">
            <label for="name" class="form-label">Catatan</label>
            <input type="text" class="form-control" id="catatan" name="catatan" required>
        </div>
        <button type="submit" class="btn bg-gradient-primary">Simpan</button>
        <a button type="submit" class="btn bg-gradient-primary" href="{{url('Dashboard')}}">kembali</a>
    </form>
</div>
@endsection
