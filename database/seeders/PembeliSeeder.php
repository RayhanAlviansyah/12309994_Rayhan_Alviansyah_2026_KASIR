<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pembeli;

class PembeliSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Pembeli::create([
            'nama_pembeli' => 'John Doe',
            'no_hp' => '081234567890',
            'status' => 'member',
            'point_of_sale' => 100
        ]);

        Pembeli::create([
            'nama_pembeli' => 'Jane Smith',
            'no_hp' => '082345678901',
            'status' => 'member',
            'point_of_sale' => 25
        ]);
    }
}
