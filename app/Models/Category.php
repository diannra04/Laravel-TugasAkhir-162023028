<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $table = 'category';

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
    ];

    /**
     * Relasi One to Many dengan Product
     * Satu category memiliki banyak product
     */
    public function products()
    {
        return $this->hasMany(Product::class, 'category_id', 'id');
    }
}
