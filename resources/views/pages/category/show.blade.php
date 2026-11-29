@extends('layouts.master')

@section('content')
    <h1>Daftar Kategori</h1>
    <hr>

    <div class="card">
        <div class="card-header">
            Produk Kami
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Nama Kategori</th>
                        <th scope="col">Deskripsi</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $key => $item)
                        <tr>
                            <th scope="row">{{ $categories->firstItem() + $key }}</th>
                            <td>{{ $item->category_name }}</td>
                            <td>{{ $item->description }}</td>
                            <td>
                                <a href="/category/{{ $item->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
                                <button type="button" class="btn btn-danger btn-sm">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Data kategori belum tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                <p class="mb-1">Halaman : {{ $categories->currentPage() }}</p>
                <p class="mb-1">Jumlah Data : {{ $categories->total() }}</p>
                <p class="mb-3">Data Per Halaman : {{ $categories->perPage() }}</p>

                {{ $categories->links() }}
            </div>
        </div>
    </div>
@endsection