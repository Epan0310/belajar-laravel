<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\produk;

class ProdukController extends Controller
{
    //
    public function index(Request $request)
    {
        //
        $toko = [
            'nama_toko' => 'Toko Epan',
            'alamat_toko' => 'Jl. Raya No. 123',
            'type' => 'Toko Online',
        ];

        $request->keyword;

        $produk = produk::when($request->keyword, function ($query, $keyword) {
            return $query->where('nama_produk', 'like', "%{$keyword}%");
        })->get(); //query untuk mengambil semua data dari tabel produk
        // $queryBuilder = DB::table()->get(); //query builder untuk mengambil semua data dari tabel produk
        return view('pages.produk.show', [
            'data_toko' => $toko,
            'data_produk' => $produk,
        ]);
    }

    public function create()
    {
        //
        return view('pages.produk.add');
    }

    public function store(Request $request)
    {
        //
        $request->validate([
            'nama_produk' => 'required|min:8|max:255',
            'harga_produk' => 'required',
            'deskripsi_produk' => 'required', // Sesuaikan dengan name="" di add.blade.php
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi',
            'nama_produk.min' => 'Nama produk minimal 8 karakter',
            'nama_produk.max' => 'Nama produk maksimal 255 karakter',
            'harga_produk.required' => 'Harga produk wajib diisi',
            'deskripsi_produk.required' => 'Deskripsi produk wajib diisi',
        ]);

        produk::create([
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga_produk, // Key kiri wajib 'harga'
            'deskripsi_produk' => $request->deskripsi_produk,
            'id_kategori' => '1',
        ]);

        // Redirect ke halaman daftar produk dengan pesan sukses
        return redirect('/products')->with('message', 'Produk berhasil ditambahkan!');
    }

    public function show($id)
    {
        $data = produk::findOrFail($id);

        return view('pages.produk.detail', [
            'produk' => $data
        ]);
    }

    public function edit($id)
    {
        $data = produk::findOrFail($id);

        return view('pages.produk.edit', [
            'produk' => $data
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required|min:8|max:255',
            'harga_produk' => 'required',
            'deskripsi_produk' => 'required', // Sesuaikan dengan name="" di add.blade.php
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi',
            'nama_produk.min' => 'Nama produk minimal 8 karakter',
            'nama_produk.max' => 'Nama produk maksimal 255 karakter',
            'harga_produk.required' => 'Harga produk wajib diisi',
            'deskripsi_produk.required' => 'Deskripsi produk wajib diisi',
        ]);

        produk::where('id_produk', $id)->update([
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga_produk, // Key kiri wajib 'harga'
            'deskripsi_produk' => $request->deskripsi_produk,
        ]);

        return redirect('/products')->with('message', 'Produk berhasil diupdate!');
    }

    public function destroy($id)
    {
        produk::findOrFail($id)->delete();

        return redirect('/products')->with('message', 'Produk berhasil dihapus!');
    }
}
