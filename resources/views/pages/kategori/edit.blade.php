@extends('layouts.master')

@section('content')
    <h1>Update Kategori</h1>
    <div class="card">
        <div class="card-header">
            Update Data Kategori
        </div>
        <div class="card-body">
            <form action="/kategori/{{ $data->id_kategori }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" name="nama_kategori" class="form-control" value="{{ $data->nama_kategori }}"
                        required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi_kategori" class="form-control" rows="4"
                        required>{{ $data->deskripsi_kategori }}</textarea>
                </div>
                <button type="submit" class="btn btn-danger">Update Kategori</button>
                <a href="/kategori" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection