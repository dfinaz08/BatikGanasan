@extends('Admin.layouts.auth')
@section('content')

<div class="container">
    <h4>Edit Produk</h4>
    <form action="{{ route('products.update', $product->id_barang) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Nama Produk</label>
            <input type="text" class="form-control" id="nama_barang" name="nama_barang" value="{{ $product->nama_barang }}" required>
            @error('nama_barang')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="category" class="form-label">Kategori</label>
            <select name="id_kategori" id="kategori" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategori as $item)
                    <option value="{{ $item->id_kategori }}">{{ $item->nama_kategori }}</option>
                @endforeach
            </select>
            @error('id_kategori')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>


        <div class="mb-3">
            <label for="stock" class="form-label">Stock</label>
            <input type="number" class="form-control" id="stok" name="stok" value="{{ $product->stok }}" required>
            @error('stok')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">Harga</label>
            <input type="number" class="form-control" id="harga_barang" name="harga_barang" value="{{ $product->harga_barang }}" required>
            @error('harga_barang')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi</label>
            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required>{{ $product->deskripsi }}</textarea>
            @error('deskripsi')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Upload Gambar</label>
            <input type="file" class="form-control" id="image" name="image" accept="image/*">
            @error('image')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            @if($product->image)
                <img src="{{ asset('storage/'.$product->image) }}" alt="Gambar Produk" class="img-thumbnail mt-3" width="150">
            @endif
        </div>

        <button type="submit" class="btn bg-gradient-primary">Update</button>
        <a class="btn bg-gradient-primary" href="{{url('/produk')}}">Kembali</a>
    </form>
</div>
@endsection
