@extends('layouts.master')

@section('content')
    <h1>
        Detail Produk Kami
    </h1>
    <div class="card">
        <div class="card-header">
            Detail Produk Kami
        </div>
        <div class="card-body">
            @if ($produk->gambar == null)
                <p>Gambar tidak tersedia</p>
            @else
                <img src="{{asset('images/' . $produk->gambar)}}" class="img-fluid" width="500" alt="">
            @endif
            <div class="card-body">
                <p>Nama produk : {{ $produk->nama_produk }}</p>
                <p>Harga : Rp. {{ $produk->harga }}</p>
                <p>Deskripsi : {{ $produk->deskripsi_produk }}</p>
                <p>Kategori : Barang Elektronik</p>
                <p>Stok : Tersedia 5</p>
                <a href="/products" class="btn btn-danger">Kembali ke Produk</a>
            </div>
        </div>
    </div>
@endsection