@extends('Admin.layouts.auth')

@section('content')
    <div class="container">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Bagian Produk -->
        <div class="row">
            <div class="col-12">
                <div class="card mb-4 mx-4">
                    <div class="card-header pb-0">
                        <div class="d-flex flex-row justify-content-between">
                            <div>
                                <h5 class="mb-0">KELOLA PRODUK PENJUALAN</h5>
                            </div>
                            <a href="{{ route('produk.create') }}" class="btn bg-gradient-primary btn-sm mb-0">+ Tambah
                                Barang</a>
                        </div>
                    </div>
                    <div class="card-body px-0 pt-0 pb-2">
                        <div class="table-responsive p-0">
                            <table class="table align-items-center mb-0">
                                <thead>
                                    <tr>
                                        <th>Photo</th>
                                        <th class="text-center">Nama Produk</th>
                                        <th class="text-center">Kategori</th>
                                        <th class="text-center">Stock</th>
                                        <th class="text-center">Harga</th>
                                        <th class="text-center">Deskripsi</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($product as $item)
                                        <tr>
                                            <td><img src="{{ asset('images/' . $item->image) }}"
                                                    alt="{{ $item->nama_barang }}" class="avatar avatar-large"></td>
                                            <td class="text-center">{{ $item->nama_barang }}</td>
                                            <td class="text-center">{{ $item->kategori->nama_kategori }}</td>
                                            <td class="text-center">{{ $item->stok }}</td>
                                            <td class="text-center">Rp.
                                                {{ number_format($item->harga_barang, 0, ',', '.') }}</td>
                                            <td class="text-center">
                                                <span class="description">{{ Str::limit($item->deskripsi, 50) }}</span>
                                                @if (strlen($item->deskripsi) > 50)
                                                    <button class="btn btn-link p-0 toggle-description"
                                                        onclick="toggleDescription(this)">Lihat Selengkapnya</button>
                                                @endif
                                                <span class="full-description d-none">{{ $item->deskripsi }}</span>
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('products.edit', $item->id_barang) }}" class="mx-3"
                                                    data-bs-toggle="tooltip" title="Edit Barang">
                                                    <i class="fas fa-user-edit text-secondary"></i>
                                                </a>
                                                <form action="{{ route('products.destroy', $item->id_barang) }}"
                                                    method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-link text-secondary"
                                                        data-bs-toggle="tooltip" title="Hapus Barang"
                                                        onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Bagian Kategori -->

    </div>
@endsection
@section('kategori')
    <div>
        <div class="row">
            <div class="col-12">
                <div class="card mb-4 mx-4">
                    <div class="card-header pb-0">
                        <div class="d-flex flex-row justify-content-between">
                            <div>
                                <h5 class="mb-0">DAFTAR KATEGORI</h5>
                            </div>
                            <a href="{{ route('kategori.form') }}" class="btn bg-gradient-primary btn-sm mb-0"
                                type="button">+&nbsp; Tambah Kategori</a>
                        </div>
                    </div>
                    <div class="card-body px-0 pt-0 pb-2">
                        <div class="table-responsive p-0">
                            <table class="table align-items-center mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th class="text-center">Nama Kategori</th>
                                        <th class="text-center">action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($kategori as $item)
                                        <tr>
                                            <td class="text-center">
                                                <p class="text-xs font-weight-bold mb-0">{{ $item->id_kategori }}</p>
                                            </td>
                                            <td class="text-center">
                                                <p class="text-xs font-weight-bold mb-0">{{ $item->nama_kategori }}</p>
                                            </td>
                                            <td class="text-center">
                                                <form
                                                    action="{{ route('kategori.hapus', ['id_kategori' => $item->id_kategori]) }}"
                                                    method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-link text-secondary"
                                                        data-bs-toggle="tooltip" data-bs-original-title="Hapus Kategori">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

<script>
    function toggleDescription(button) {
        const fullDescription = button.previousElementSibling;
        const shortDescription = fullDescription.previousElementSibling;

        if (fullDescription.classList.contains('d-none')) {
            fullDescription.classList.remove('d-none');
            shortDescription.classList.add('d-none');
            button.textContent = 'Tutup';
        } else {
            fullDescription.classList.add('d-none');
            shortDescription.classList.remove('d-none');
            button.textContent = 'Lihat Selengkapnya';
        }
    }
</script>

<style>
    .description {
        display: inline;
    }

    .full-description {
        display: inline;
    }

    .d-none {
        display: none;
    }
</style>
