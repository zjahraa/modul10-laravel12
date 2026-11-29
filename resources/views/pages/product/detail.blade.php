@extends('layouts.master')

@section('content')
    <h1>Detail Produk</h1>
    <hr>

    <div class="card">
        <div class="card-header">
            Detail Produk
        </div>
        <div class="card-body">
            <div class="card mb-3" style="max-width: 540px;">
                <div class="row g-0">
                    <div class="col-md-4">
                        <img src="https://placehold.co/400" class="img-fluid rounded-start" alt="{{ $detail_produk->name_product }}">
                    </div>
                    <div class="col-md-8">
                        <div class="card-body">
                            <h5 class="card-title mb-3">{{ $detail_produk->name_product }}</h5>

                            <ul class="list-group list-group-flush mb-3">
                                <li class="list-group-item">
                                    <strong>Harga:</strong> Rp. {{ number_format($detail_produk->price_product, 0, ',', '.') }}
                                </li>
                                <li class="list-group-item">
                                    <strong>Stok:</strong> {{ $detail_produk->stock_product }} pcs
                                </li>
                                <li class="list-group-item">
                                    <strong>Tipe Saus:</strong> {{ $detail_produk->desc_product }}
                                </li>
                            </ul>

                            <a href="/product" class="btn btn-primary">Kembali ke Product</a>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent">
                    <small class="text-muted">Terakhir diperbarui: {{ $detail_produk->updated_at }}</small>
                </div>
            </div>
        </div>
    </div>
@endsection