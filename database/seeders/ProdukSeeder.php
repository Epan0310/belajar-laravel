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
        DB::table('tb_kategori')->insert([
            [
                'nama_kategori' => 'Elektronik',
                'deskripsi_kategori' => 'Kategori untuk produk elektronik',
            ],
            [
                'nama_kategori' => 'Rumah Tangga',
                'deskripsi_kategori' => 'Kategori untuk produk rumah tangga',
            ],
        ]);

        //query untuk menambahkan data ke tabel "tb_produk"
        DB::table("tb_produk")->insert([
            [
                'kode_produk' => 'PRD001',
                'nama_produk' => 'iphone 14 Pro Max',
                'harga' => 15000000,
                'deskripsi_produk' => 'ini adalah sebuah deskripsi dummy',
                'stok' => 100,
                'id_kategori' => 1,
                'created_at' => now(),
            ],
            [
                'kode_produk' => 'PRD002',
                'nama_produk' => 'iphone 15 Pro Max',
                'harga' => 20000000,
                'deskripsi_produk' => 'ini adalah sebuah deskripsi dummy',
                'stok' => 50,
                'id_kategori' => 1,
                'created_at' => now(),
            ],
            [
                'kode_produk' => 'PRD003',
                'nama_produk' => 'Sapu Lidi',
                'harga' => 50000,
                'deskripsi_produk' => 'ini adalah sebuah deskripsi dummy',
                'stok' => 10,
                'id_kategori' => 2,
                'created_at' => now(),
            ],
        ]);
    }
}
