<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pembelian extends Model
{
    protected $table = 'pembelian';

protected $fillable = [
    'nama_pelanggan','total_akhir','total_harga','diskon','total_bayar','kembalian',
];

public function detail()
{
    return $this->hasMany(DetailPembelian::class);
}

public function pembeli()
{
    
    return $this->belongsTo(pembeli::class, 'id_pembeli'); 
}


}
