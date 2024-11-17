@extends('Admin.layouts.auth')
@section('content')
    <div>
        <div class="row">
            <div class="col-12">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <div class="card mb-4 mx-4">
                    <div class="card-header pb-0">
                        <div class="d-flex flex-row justify-content-between">
                            <div>
                                <h5 class="mb-0">DAFTAR KATEGORI</h5>
                            </div>
                            <a href="{{ route('custom.form') }}" class="btn bg-gradient-primary btn-sm mb-0"
                                type="button">+&nbsp; Tambah Kategori</a>
                        </div>
                    </div>
                    <div class="card-body px-0 pt-0 pb-2">
                        <div class="table-responsive p-0">
                            <table class="table align-items-center mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th class="text-center">Produk Custom</th>
                                        <th class="text-center">Deskripsi</th>
                                        <th class="text-center">Catatan</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($custom as $custom)
                                        <tr>
                                            <td class="text-center">
                                                <p class="text-xs font-weight-bold mb-0">{{ $custom->id_custom }}</p>
                                            </td>
                                            <td class="text-center">
                                                <p class="text-xs font-weight-bold mb-0">{{ $custom->nama }}</p>
                                            </td>
                                            </td>
                                            <td class="text-center">
                                                <p class="text-xs font-weight-bold mb-0">{{ $custom->deskripsi }}</p>
                                            </td>
                                            </td>
                                            <td class="text-center">
                                                <p class="text-xs font-weight-bold mb-0">{{ $custom->catatan }}</p>
                                            </td>
                                            <td class="text-center">
                                        <form action="{{ route('custom.hapus', ['id_custom' => $custom->id_custom]) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link text-secondary" data-bs-toggle="tooltip" data-bs-original-title="Hapus Custom">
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
