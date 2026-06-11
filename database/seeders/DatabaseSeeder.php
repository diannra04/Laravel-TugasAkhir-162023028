<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat Category
        $kategoriSneaker = Category::create([
            'nama_kategori' => 'Sneaker',
            'deskripsi' => 'Sepatu sneaker casual untuk sehari-hari'
        ]);

        $kategoriOlahraga = Category::create([
            'nama_kategori' => 'Olahraga',
            'deskripsi' => 'Sepatu untuk kegiatan olahraga'
        ]);

        $kategoriFormal = Category::create([
            'nama_kategori' => 'Formal',
            'deskripsi' => 'Sepatu formal untuk acara resmi'
        ]);

        // Buat Brand
        $brandNike = Brand::create([
            'nama_brand' => 'Nike',
            'deskripsi' => 'Brand sepatu ternama asal Amerika'
        ]);

        $brandAdidas = Brand::create([
            'nama_brand' => 'Adidas',
            'deskripsi' => 'Brand sepatu terkemuka asal Jerman'
        ]);

        $brandPuma = Brand::create([
            'nama_brand' => 'Puma',
            'deskripsi' => 'Brand sepatu inovatif asal Jerman'
        ]);

        // Buat Product untuk Category Sneaker
        Product::create([
            'category_id' => $kategoriSneaker->id,
            'brand_id' => $brandNike->brand_id,
            'nama_sepatu' => 'Nike Air Force 1',
            'merk' => 'Nike',
            'deskripsi' => 'Sepatu sneaker klasik dari Nike dengan desain minimalis',
            'harga' => 1500000,
            'stok' => 15,
            'warna' => 'Putih',
            'ukuran' => '40-45',
            'foto' => 'nike-air-force-1.jpg'
        ]);

        Product::create([
            'category_id' => $kategoriSneaker->id,
            'brand_id' => $brandAdidas->brand_id,
            'nama_sepatu' => 'Adidas Stan Smith',
            'merk' => 'Adidas',
            'deskripsi' => 'Sepatu sneaker vintage dengan warna clasik',
            'harga' => 1200000,
            'stok' => 20,
            'warna' => 'Putih Hijau',
            'ukuran' => '39-45',
            'foto' => 'adidas-stan-smith.jpg'
        ]);

        // Buat Product untuk Category Olahraga
        Product::create([
            'category_id' => $kategoriOlahraga->id,
            'brand_id' => $brandNike->brand_id,
            'nama_sepatu' => 'Nike Running Shoes',
            'merk' => 'Nike',
            'deskripsi' => 'Sepatu lari profesional dengan teknologi cushioning terbaik',
            'harga' => 2000000,
            'stok' => 10,
            'warna' => 'Hitam',
            'ukuran' => '40-45',
            'foto' => 'nike-running.jpg'
        ]);

        Product::create([
            'category_id' => $kategoriOlahraga->id,
            'brand_id' => $brandPuma->brand_id,
            'nama_sepatu' => 'Puma Sports',
            'merk' => 'Puma',
            'deskripsi' => 'Sepatu olahraga dengan performa tinggi',
            'harga' => 1800000,
            'stok' => 12,
            'warna' => 'Merah',
            'ukuran' => '40-44',
            'foto' => 'puma-sports.jpg'
        ]);

        // Buat Product untuk Category Formal
        Product::create([
            'category_id' => $kategoriFormal->id,
            'brand_id' => $brandAdidas->brand_id,
            'nama_sepatu' => 'Adidas Formal',
            'merk' => 'Adidas',
            'deskripsi' => 'Sepatu formal elegan untuk acara resmi',
            'harga' => 1700000,
            'stok' => 8,
            'warna' => 'Hitam',
            'ukuran' => '39-45',
            'foto' => 'adidas-formal.jpg'
        ]);
    }
}