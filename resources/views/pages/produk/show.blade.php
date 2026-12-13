@extends('layouts.master')

@section('content')
    <h1>
        Daftar Produk Kami
    </h1>
    <a href="/products/create" type="button" class="btn btn-danger mb-3">Tambah Produk</a>
    <div class="alert alert-danger">
        <b>Nama :</b> {{$data_toko['nama_toko']}}
        <br>
        <b>Alamat :</b> {{$data_toko['alamat_toko']}}
        <br>
        <b>Tipe Toko :</b> {{$data_toko['type']}}
    </div>
    @if (session('message'))
        <div class="alert alert-danger">{{ session('message') }}</div>
    @endif
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            Daftar Produk Kami
            <div class="d-flex gap-2">
                @if (Request()->keyword != '')
                    <a href="/products" class="btn btn-info">Reset</a>
                @endif
                <form class="input-group" style="width: 350px;">
                    <input type="text" class="form-control" value="{{Request()->keyword}}" name="keyword"
                        placeholder="Cari data produk">
                    <button class="btn btn-success" type="submit" id="button-addon2">Cari Data Produk</button>
                </form>
            </div>
        </div>
        <div class="card-body">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Nama Produk</th>
                        <th scope="col">Harga</th>
                        <th scope="col">Deskripsi</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>

                    @forelse ($data_produk as $item)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>{{$item->nama_produk}}</td>
                            <td>{{$item->harga}}</td>
                            <td>{{$item->deskripsi_produk}}</td>
                            <td>
                                <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                    data-bs-target="#hapus{{$item->id_produk}}">
                                    Hapus
                                </button>
                                <!-- <button type="button" class="btn btn-danger">Hapus</button> -->
                                <a href="/products/{{$item->id_produk}}/edit" type="button" class="btn btn-warning">Edit</a>
                                <a href="/products/{{$item->id_produk}}" type="button" class="btn btn-primary">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Data Produk Tidak Ditemukan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <!-- Modal -->
    @foreach ($data_produk as $item)
        <div class="modal fade" id="hapus{{$item->id_produk}}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
            <td>{{$item->harga}}</td>
            <td>{{$item->deskripsi_produk}}</td>
            <td>
                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#hapus{{$item->id_produk}}">
                    Hapus
                </button>
                <!-- <button type="button" class="btn btn-danger">Hapus</button> -->
                <a href="/products/{{$item->id_produk}}/edit" type="button" class="btn btn-warning">Edit</a>
                <a href="/products/{{$item->id_produk}}" type="button" class="btn btn-primary">Detail</a>
            </td>
            </tr>
    @endforeach

        </tbody>
        </table>
    </div>
    </div>
    <!-- Modal -->
    @foreach ($data_produk as $item)
        <div class="modal fade" id="hapus{{$item->id_produk}}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
            aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog">
                <form action="/products/{{$item->id_produk}}" method="POST" class="modal-content">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title" id="staticBackdropLabel">Konfirmasi Hapus Produk</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Apakah Anda yakin ingin menghapus produk {{$item->nama_produk}}?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="sumbit" class="btn btn-danger">Ya, Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endsection