<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pembeli extends Model
{
    protected $table = 'pembeli';
    protected $fillable = ['nama_pembeli', 'no_hp', 'status', 'point_of_sale'];
}
