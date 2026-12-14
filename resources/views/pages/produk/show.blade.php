@extends('layouts.master')
@section ('title', 'Daftar Produk')
@section('content')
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
                        <th scope="col">Kode Produk</th>
                        <th scope="col">Nama Produk</th>
                        <th scope="col">Harga</th>
                        <th scope="col">Stok</th>
                        <th scope="col">Kategori</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data_produk as $item)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td class="text-center">
                                <img src="data:image/png;base64,{{ DNS2D::getBarcodePNG(url('/products/' . $item->id_produk), 'QRCODE', 2.5, 2.5, [0, 0, 0], [255, 255, 255]) }}"
                                    alt="QR Detail">
                                <div class="small text-muted mt-1">{{ $item->kode_produk }}</div>
                            </td>
                            <td>{{$item->nama_produk}}</td>
                            <td>{{$item->harga}}</td>
                            <td>{{$item->stok}}</td>
                            <td>{{$item->nama_kategori}}</td>
                            <td>
                                <button type="button" class="btn btn-danger" data-toggle="modal"
                                    data-target="#hapus{{$item->id_produk}}">
                                    Hapus
                                </button>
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
        <!-- Modal -->
        <div class="modal fade" id="hapus{{$item->id_produk}}" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <form action="/products/{{$item->id_produk}}" method="POST" class="modal-content">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title" id="staticBackdropLabel">Konfirmasi Hapus Produk</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        Apakah Anda yakin ingin menghapus produk <b>{{$item->nama_produk}}</b>?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endsection