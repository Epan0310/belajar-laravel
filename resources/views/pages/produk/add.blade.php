@extends('layouts.master')

@section('title', 'Tambah Produk')

@section('content')
    <div class="card">
        <div class="card-header">
            Tambah Produk
        </div>
        <div class="card-body">
            <!-- Form untuk menambahkan produk -->
            <form action="/products" method="POST">
                @csrf
                <div class="row">
                    <div class="col-ms-6">
                        <div class="mb-3">
                            <label class="form-label">Nama Porduk</label>
                            <input type="text" name="nama_produk" class="form-control" value="{{old('nama_produk')}}">
                            @error('nama_produk')
                                <div id="emailHelp" class="form-text text-danger">{{$message}}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-ms-6">
                        <div class="mb-3">
                            <label class="form-label">Harga Produk</label>
                            <input type="number" name="harga_produk" class="form-control" value="{{old('harga_produk')}}">
                            @error('harga_produk')
                                <div id="emailHelp" class="form-text text-danger">{{$message}}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-ms-6">
                        <div class="mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number" name="stok" class="form-control" value="{{old('stok')}}">
                            @error('stok')
                                <div id="emailHelp" class="form-text text-danger">{{$message}}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-ms-6">
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select class="form-select" aria-label="Default select example" name="kategori">
                                <option selected>Pilih Disini</option>
                                @foreach ($data_kategori as $item)
                                    <option value="{{$item->id_kategori}}">{{$item->nama_kategori}}</option>
                                @endforeach

                            </select>
                            @error('kategori')
                                <div id="emailHelp" class="form-text text-danger">{{$message}}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-floating">
                            <textarea class="form-control" name="deskripsi_produk" placeholder="Leave a comment here"
                                style="height: 100px"></textarea>
                            <label>Deskripsi Produk</label>
                            @error('deskripsi_produk')
                                <div id="emailHelp" class="form-text text-danger">{{$message}}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-sm-12 mt-3">
                        <button type="submit" class="btn btn-danger">Tambah Produk</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection