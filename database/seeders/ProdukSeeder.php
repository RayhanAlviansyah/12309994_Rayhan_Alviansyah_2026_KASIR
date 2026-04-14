<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Produk::create([
            'nama_produk' => 'Indomie Goreng',
            'gambar' => 'indomie_goreng.jpg',
            'harga' => 3000,
            'stok' => 100
        ]);

        Produk::create([
            'nama_produk' => 'Teh Botol Sosro',
            'gambar' => 'teh_botol_sosro.jpg',
            'harga' => 5000,
            'stok' => 50
        ]);

        Produk::create([
            'nama_produk' => 'Aqua 600ml',
            'gambar' => 'aqua_600ml.jpg',
            'harga' => 4000,
            'stok' => 80
        ]);

        Produk::create([
            'nama_produk' => 'Chitato Rasa Barbeque',
            'gambar' => 'chitato_barbeque.jpg',
            'harga' => 7000,
            'stok' => 30
        ]);

        Produk::create([
            'nama_produk' => 'Silverqueen Cokelat',
            'gambar' => 'silverqueen_cokelat.jpg',
            'harga' => 15000,
            'stok' => 20
        ]);
    }
}