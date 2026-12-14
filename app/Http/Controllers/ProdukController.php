<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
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
        $data_kategori = Kategori::get();

        return view('pages.produk.add', [
            'data_kategori' => $data_kategori,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|min:8|max:255',
            'harga_produk' => 'required',
            'deskripsi_produk' => 'required',
            'stok' => 'required',
            'kategori' => 'required',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi',
            'nama_produk.min' => 'Nama produk minimal 8 karakter',
            'nama_produk.max' => 'Nama produk maksimal 255 karakter',
            'harga_produk.required' => 'Harga produk wajib diisi',
            'deskripsi_produk.required' => 'Deskripsi produk wajib diisi',
            'stok.required' => 'Stok produk wajib diisi',
            'kategori.required' => 'Kategori produk wajib diisi',
            'gambar.required' => 'Gambar produk wajib diunggah',
        ]);

        // Ambil kode produk berformat PRDxxx terbesar di database
        $lastProduk = produk::where('kode_produk', 'like', 'PRD%')
            ->orderBy('kode_produk', 'desc')
            ->first();

        $urutan = $lastProduk ? (int) substr($lastProduk->kode_produk, 3) + 1 : 1;
        $kodeProduk = 'PRD' . str_pad($urutan, 3, '0', STR_PAD_LEFT);

        $namaFile = Str::random(10) . '.' . $request->gambar->extension();
        $request->gambar->move(public_path('images'), $namaFile);

        produk::create([
            'kode_produk' => $kodeProduk,
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga_produk,
            'deskripsi_produk' => $request->deskripsi_produk,
            'id_kategori' => $request->kategori,
            'stok' => $request->stok,
            'gambar' => $namaFile,
        ]);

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
            'gambar' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi',
            'nama_produk.min' => 'Nama produk minimal 8 karakter',
            'nama_produk.max' => 'Nama produk maksimal 255 karakter',
            'harga_produk.required' => 'Harga produk wajib diisi',
            'deskripsi_produk.required' => 'Deskripsi produk wajib diisi',
            'stok.required' => 'Stok produk wajib diisi',
            'kategori.required' => 'Kategori produk wajib diisi',
            'gambar' => 'Ganti disini',
        ]);

        if ($request->hasFile('gambar')) {
            $namaFile = Str::random(10) . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('images'), $namaFile);
        } else {
            $data_lama = Produk::findOrFail($id);
            $namaFile = $data_lama->gambar;
        }

        produk::where('id_produk', $id)->update([
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga_produk,
            'deskripsi_produk' => $request->deskripsi_produk,
            'stok' => $request->stok,
            'id_kategori' => $request->kategori,
            'gambar' => $namaFile
        ]);

        return redirect('/products')->with('message', 'Produk berhasil diupdate!');
    }

    public function destroy($id)
    {
        produk::findOrFail($id)->delete();

        return redirect('/products')->with('message', 'Produk berhasil dihapus!');
    }
}
