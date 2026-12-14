<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\produk;
use App\Models\Kategori;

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

        $search = $request->keyword;

        $produk = produk::when($search, function ($query, $search) {
            return $query->where('nama_produk', 'like', "%{$search}%");
        })
            ->join('tb_kategori', 'tb_produk.id_kategori', '=', 'tb_kategori.id_kategori')
            ->get(); //query untuk mengambil semua data dari tabel produk
        // $queryBuilder = DB::table()->get(); //query builder untuk mengambil semua data dari tabel produk
        return view('pages.produk.show', [
            'data_toko' => $toko,
            'data_produk' => $produk,
        ]);
    }

    public function create()
    {
        //
        $data_kategori = Kategori::get();

        return view('pages.produk.add', [
            'data' => $data_kategori,
        ]);
    }

    public function store(Request $request)
    {
        //
        $request->validate([
            'nama_produk' => 'required|min:8|max:255',
            'harga_produk' => 'required',
            'deskripsi_produk' => 'required', // Sesuaikan dengan name="" di add.blade.php
            'stok' => 'required', // Sesuaikan dengan name="" di add.blade.php
            'kategori' => 'required', // Sesuaikan dengan name="" di add.blade.php
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi',
            'nama_produk.min' => 'Nama produk minimal 8 karakter',
            'nama_produk.max' => 'Nama produk maksimal 255 karakter',
            'harga_produk.required' => 'Harga produk wajib diisi',
            'deskripsi_produk.required' => 'Deskripsi produk wajib diisi',
            'stok.required' => 'Stok produk wajib diisi',
            'kategori.required' => 'Kategori produk wajib diisi',
        ]);

        produk::create([
            'kode_produk' => 'PRD' . rand(100, 999),
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga_produk, // Key kiri wajib 'harga'
            'deskripsi_produk' => $request->deskripsi_produk,
            'id_kategori' => $request->kategori,
            'stok' => $request->stok,
        ]);

        // Redirect ke halaman daftar produk dengan pesan sukses
        return redirect('/products')->with('message', 'Produk berhasil ditambahkan!');
    }

    public function show($id)
    {
        $data = produk::findOrFail($id);
        $data_kategori = Kategori::get();

        return view('pages.produk.detail', [
            'produk' => $data,
            'kategori' => $data_kategori,
        ]);
    }

    public function edit($id)
    {
        $data = produk::findOrFail($id);
        $data_kategori = Kategori::get();

        return view('pages.produk.edit', [
            'produk' => $data,
            'data' => $data_kategori,
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required|min:8|max:255',
            'harga_produk' => 'required',
            'deskripsi_produk' => 'required',
            'stok' => 'required',
            'kategori' => 'required',
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi',
            'nama_produk.min' => 'Nama produk minimal 8 karakter',
            'nama_produk.max' => 'Nama produk maksimal 255 karakter',
            'harga_produk.required' => 'Harga produk wajib diisi',
            'deskripsi_produk.required' => 'Deskripsi produk wajib diisi',
            'stok.required' => 'Stok produk wajib diisi',
            'kategori.required' => 'Kategori produk wajib diisi',
        ]);

        produk::where('id_produk', $id)->update([
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga_produk,
            'deskripsi_produk' => $request->deskripsi_produk,
            'stok' => $request->stok,
            'id_kategori' => $request->kategori,
        ]);

        return redirect('/products')->with('message', 'Produk berhasil diupdate!');
    }

    public function destroy($id)
    {
        produk::findOrFail($id)->delete();

        return redirect('/products')->with('message', 'Produk berhasil dihapus!');
    }
}
