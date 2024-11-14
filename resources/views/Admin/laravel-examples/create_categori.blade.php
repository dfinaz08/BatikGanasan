@extends('Admin.layouts.auth')

@section('content')
<div class="container">
    <h4>Tambahkan Kategori Baru</h4>
    <form action="{{ route('kategori.form') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Nama kategori</label>
            <input type="text" class="form-control" id="nama_kategori" name="nama_kategori" required>
        </div>
        <button type="submit" class="btn bg-gradient-primary">Simpan</button>
        <a button type="submit" class="btn bg-gradient-primary" href="{{url('Dashboard')}}">kembali</a>
    </form>
</div>
@endsection
