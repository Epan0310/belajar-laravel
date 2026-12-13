@extends('layouts.master')

@section('content')
    <h1>Update Produk</h1>
    <div class="card">
        <div class="card-header">
            Update Data Produk
        </div>
        <div class="card-body">
            <!-- Form untuk menambahkan produk -->
            <form action="/products/{{$produk->id_produk}}" method="POST">
                @method('PUT')
                @csrf
                <div class="row">
                    <div class="col-ms-6">
                        <div class="mb-3">
                            <label class="form-label">Nama Porduk</label>
                            <input type="text" name="nama_produk" class="form-control" value="{{$produk->nama_produk}}">
                            @error('nama_produk')
                                <div id="emailHelp" class="form-text text-danger">{{$message}}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-ms-6">
                        <div class="mb-3">
                            <label class="form-label">Harga Produk</label>
                            <input type="number" name="harga_produk" class="form-control" value="{{$produk->harga}}">
                            @error('harga_produk')
                                <div id="emailHelp" class="form-text text-danger">{{$message}}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-floating">
                            <textarea class="form-control" name="deskripsi_produk" placeholder="Leave a comment here"
                                style="height: 100px"> {{$produk->deskripsi_produk}}</textarea>
                            <label>Deskripsi Produk</label>
                            @error('deskripsi_produk')
                                <div id="emailHelp" class="form-text text-danger">{{$message}}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-sm-12 mt-3">
                        <button type="submit" class="btn btn-danger">Update Produk</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection