<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class produk extends Model
{
    //inisialisasi nama tabel
    protected $table = "tb_produk";

    //inisialisasi primary key
    protected $primaryKey = "id_produk";

    //inisialisasi data yang bisa diisi
    // protected $fillable = ['nama_produk', 'harga', 'deskripsi_produk', 'id_kategori', 'stok'];

    // public $timestamps = false;

    protected $guarded = ['id_produk'];
}
