<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gudang extends Model
{
    protected $fillable = [
        'no',
        'nama_barang',
        'stok',
        'harga',
    ];
}
