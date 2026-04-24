<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $table = 'product';

    protected $fillable = [
        'nama_sepatu',
        'merk',
        'deskripsi',
        'harga',
        'stok',
        'warna',
        'ukuran',
        'foto'
    ];
}