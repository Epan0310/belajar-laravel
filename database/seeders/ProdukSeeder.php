<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //query untuk menambahkan data ke tabel "tb_produk"
        DB::table("tb_produk")->insert([
            [
                'nama_produk' => 'iphone 14 Pro Max',
                'harga' => 15000000,
                'deskripsi_produk' => 'ini adalah sebuah deskripsi dummy',
                'id_kategori' => 2,
                'created_at' => now(),
            ],
            [
                'nama_produk' => 'Smartwatch Samsung Galaxy Watch 5',
                'harga' => 16000000,
                'deskripsi_produk' => 'ini adalah sebuah deskripsi dummy',
                'id_kategori' => 2,
                'created_at' => now(),
            ],
            [
                'nama_produk' => 'Smartwatch Samsung Galaxy Watch 5',
                'harga' => 16000000,
                'deskripsi_produk' => 'ini adalah sebuah deskripsi dummy',
                'id_kategori' => 2,
                'created_at' => now(),
            ],
        ]);
    }
}
