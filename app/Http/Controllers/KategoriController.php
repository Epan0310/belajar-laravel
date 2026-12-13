<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::get();
        return view("pages.kategori.show", compact("kategori"));
    }

    public function create()
    {
        return view("pages.kategori.add");
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required',
            'deskripsi_kategori' => 'required',
        ]);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi_kategori' => $request->deskripsi_kategori,
        ]);

        return redirect('/kategori')->with('message', 'Kategori berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $data = Kategori::findOrFail($id);
        return view("pages.kategori.edit", compact("data"));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_kategori' => 'required',
            'deskripsi_kategori' => 'required',
        ]);

        Kategori::where('id_kategori', $id)->update([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi_kategori' => $request->deskripsi_kategori,
        ]);

        return redirect('/kategori')->with('message', 'Kategori berhasil diupdate!');
    }

    public function destroy(string $id)
    {
        Kategori::findOrFail($id)->delete();

        return redirect('/kategori')->with('message', 'Kategori berhasil dihapus!');
    }
}