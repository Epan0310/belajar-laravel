<?php

use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;
use App\Models\produk;
use App\Models\Kategori;

Route::get('/', function () {
    $total_produk = produk::count();
    $total_kategori = Kategori::count();
    $total_stok = produk::sum('stok');
    $nilai_aset = produk::selectRaw('SUM(harga * stok) as total')->value('total') ?? 0;

    $produk_terbaru = produk::join('tb_kategori', 'tb_produk.id_kategori', '=', 'tb_kategori.id_kategori')
        ->select('tb_produk.*', 'tb_kategori.nama_kategori')
        ->orderBy('tb_produk.id_produk', 'desc')
        ->limit(5)
        ->get();

    $stok_menipis = produk::where('stok', '<=', 10)
        ->orderBy('stok', 'asc')
        ->limit(5)
        ->get();

    return view('pages.beranda', compact(
        'total_produk',
        'total_kategori',
        'total_stok',
        'nilai_aset',
        'produk_terbaru',
        'stok_menipis'
    ));
});

Route::get('/about', function () {
    $data = [
        'nama' => 'epan',
        'umur' => 20,
        'alamat' => 'Jl. Raya No. 123',
    ];
    return view('pages.about', $data);
});

Route::view('/contact', 'pages.contact');

// satu controller banyak method
Route::get('/products', [ProdukController::class, 'index']); //read data
Route::get('/products/create', [ProdukController::class, 'create']); //tambah data
Route::post('/products', [ProdukController::class, 'store']); //simpan data
Route::get('/products/{id}', [ProdukController::class, 'show']); //detail data
Route::get('/products/{id}/edit', [ProdukController::class, 'edit']); //edit data
Route::put('/products/{id}', [ProdukController::class, 'update']); //update
Route::delete('/products/{id}', [ProdukController::class, 'destroy']); //hapus

Route::resource('/kategori', KategoriController::class); //membuat routing menggunakan resource