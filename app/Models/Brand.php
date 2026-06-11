<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;

    protected $table = 'brand';

    protected $primaryKey = 'brand_id';

    protected $fillable = [
        'nama_brand',
        'deskripsi',
    ];

    /**
     * Relasi One to Many dengan Product
     * Satu brand memiliki banyak product
     */
    public function products()
    {
        return $this->hasMany(Product::class, 'brand_id', 'brand_id');
    }
}
