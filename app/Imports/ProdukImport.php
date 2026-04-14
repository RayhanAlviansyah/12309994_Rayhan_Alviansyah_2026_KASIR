<?php

namespace App\Imports;

use App\Models\Produk;
use Maatwebsite\Excel\Concerns\ToModel;

class ProdukImport implements ToModel
{
    public function model(array $row)
    {
        return new Produk([
            'nama_produk' => $row['nama_produk'],
            'harga'       => $row['harga'],
            'stok'        => $row['stok'],
        ]);
    }
}