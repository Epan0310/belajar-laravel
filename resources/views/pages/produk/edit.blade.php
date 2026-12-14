@extends('layouts.master')

@section('content')
    <h1>Update Produk</h1>
    <div class="card">
        <div class="card-header">
            Update Data Produk
        </div>
        <div class="card-body">
            <form action="/products/{{$produk->id_produk}}" method="POST" enctype="multipart/form-data">
                @method('PUT')
                @csrf
                <div class="row">
                    <div class="col-sm-6">
                        @if ($produk->gambar == null)
                            <p>Gambar tidak tersedia</p>
                        @else
                            <img src="{{asset('images/' . $produk->gambar)}}" class="img-fluid" width="500" alt="">
                        @endif
                        <div class="mb-3">
                            <label class="form-label">Gambar Produk</label>
                            <input type="file" class="form-control" name="gambar">
                            <div class="form-text text-muted">*Isi bagian ini jika ingin mengganti gambar yang sudah ada.
                            </div>
                            @error('gambar')
                                <div class="form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="mb-3">
                            <label class="form-label">Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control" value="{{$produk->nama_produk}}">
                            @error('nama_produk')
                                <div class="form-text text-danger">{{$message}}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="mb-3">
                            <label class="form-label">Harga Produk</label>
                            <input type="number" name="harga_produk" class="form-control" value="{{$produk->harga}}">
                            @error('harga_produk')
                                <div class="form-text text-danger">{{$message}}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number" name="stok" class="form-control" value="{{$produk->stok}}">
                            @error('stok')
                                <div class="form-text text-danger">{{$message}}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select class="custom-select" aria-label="Default select example" name="kategori">
                                @foreach ($data as $item)
                                    <option value="{{$item->id_kategori}}" {{$item->id_kategori == $produk->id_kategori ? 'selected' : ''}}>
                                        {{$item->nama_kategori}}
                                    </option>
                                @endforeach
                            </select>
                            @error('kategori')
                                <div class="form-text text-danger">{{$message}}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-floating">

                            <label>Deskripsi Produk</label>
                            <textarea class="form-control" name="deskripsi_produk" placeholder="Leave a comment here"
                                style="height: 100px">{{$produk->deskripsi_produk}}</textarea>
                            @error('deskripsi_produk')
                                <div class="form-text text-danger">{{$message}}</div>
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