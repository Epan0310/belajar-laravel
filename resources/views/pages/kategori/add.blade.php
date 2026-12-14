@extends('layouts.master')
@section('title', 'Tambah Kategori')
@section('content')
    <div class="card">
        <div class="card-header">
            Tambah Kategori
        </div>
        <div class="card-body">
            <form action="/kategori" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" name="nama_kategori" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi_kategori" class="form-control" rows="4" required></textarea>
                </div>
                <button type="submit" class="btn btn-danger">Tambah Kategori</button>
                <a href="/kategori" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection