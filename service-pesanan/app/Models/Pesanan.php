<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $fillable = [
        'produk_id',
        'jumlah',
        'total_harga',
        'status',
    ];
}