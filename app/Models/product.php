<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    
    protected $table = 'product';

    protected $fillable = [
        'category_id',
        'brand_id',
        'nama_sepatu',
        'merk',
        'deskripsi',
        'harga',
        'stok',
        'warna',
        'ukuran',
        'foto'
    ];

    /**
     * Relasi Many to One dengan Category
     * Banyak product memiliki satu category
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    /**
     * Relasi Many to One dengan Brand
     * Banyak product memiliki satu brand
     */
    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id', 'brand_id');
    }
}