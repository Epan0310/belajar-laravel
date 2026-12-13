<?php

use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;

Route::get('/', function () {
    return view('pages.beranda');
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