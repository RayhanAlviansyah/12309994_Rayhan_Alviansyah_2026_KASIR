<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProdukSeeder extends Seeder
{
    use WithoutModelEvents;
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'nama_produk' => 'Laptop ASUS',
                'gambar' => 'laptop_asus.jpg',
                'harga' => 7500000,
                'stok' => 10
            ],
            [
                'nama_produk' => 'Mouse Logitech',
                'gambar' => 'mouse_logitech.jpg',
                'harga' => 150000,
                'stok' => 50
            ],
            [
                'nama_produk' => 'Keyboard Mechanical',
                'gambar' => 'keyboard_mechanical.jpg',
                'harga' => 500000,
                'stok' => 20
            ],
            [
                'nama_produk' => 'Monitor LG 24 Inch',
                'gambar' => 'monitor_lg.jpg',
                'harga' => 2000000,
                'stok' => 15
            ],
        ];

        foreach ($data as $item) {
            Produk::create($item);
        }
    }
}