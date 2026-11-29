@extends('layouts.master')

@section('content')
    <h1>Daftar Produk</h1>
    <hr>

    @if (session('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif

    <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title">{{ $data_toko['nama_toko'] }}</h5>
            <p class="card-text mb-1">Alamat: {{ $data_toko['alamat_toko'] }}</p>
            <p class="card-text"><small class="text-muted">Status: {{ $data_toko['status_toko'] }}</small></p>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Data Produk</span>
            <a href="/product/addProduct" class="btn btn-primary btn-sm">Tambah Produk</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Nama Produk</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Stok</th>
                            <th scope="col">Deskripsi</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data_produk as $item)
                            <tr>
                                <th scope="row">{{ ($data_produk->perPage() * ($data_produk->currentPage() - 1)) + $loop->iteration }}</th>
                                <td>{{ $item->name_product }}</td>
                                <td>Rp. {{ number_format($item->price_product, 0, ',', '.') }}</td>
                                <td>{{ $item->stock_product }} pcs</td>
                                <td>{{ $item->desc_product }}</td>
                                <td class="text-nowrap">
                                    <a href="/product/{{ $item->id_product }}" class="btn btn-info btn-sm">Detail</a>
                                    <a href="/product/{{ $item->id_product }}/edit" class="btn btn-warning btn-sm">Edit</a>
                                    <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#hapus{{ $item->id_product }}">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Data produk masih kosong.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <small class="text-muted">
                        Halaman: {{ $data_produk->currentPage() }} |
                        Jumlah Data: {{ $data_produk->total() }} |
                        Data Per Halaman: {{ $data_produk->perPage() }}
                    </small>
                </div>
                <div>
                    {{ $data_produk->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>

    @foreach ($data_produk as $item)
        <div class="modal fade" id="hapus{{ $item->id_product }}" tabindex="-1" aria-labelledby="modalLabel{{ $item->id_product }}" aria-hidden="true">
            <div class="modal-dialog">
                <form action="/product/{{ $item->id_product }}" method="POST" class="modal-content">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalLabel{{ $item->id_product }}">KONFIRMASI ULANG !!!</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Apakah anda yakin akan menghapus data <strong>{{ $item->name_product }}</strong> ini?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Hapus Data</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endsection