<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'nama_produk',
        'deskripsi',
        'harga',
        'gambar',
        'stock',
        'sold',
        'category_group',
        'category_sub',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
    ];
}
