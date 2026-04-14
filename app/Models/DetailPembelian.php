<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPembelian extends Model
{
    protected $table = 'detail_pembelian';

protected $fillable = [
    'pembelian_id','produk_id','nama_produk','qty','harga','subtotal',
];

public function produk()
{
    return $this->belongsTo(Produk::class);
}

public function pembelian()
{
    return $this->belongsTo(pembelian::class);
}

}
