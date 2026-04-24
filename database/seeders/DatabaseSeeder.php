<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product; // Import Model Product yang sudah kita buat

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'nama_sepatu' => 'Amora Ribbon Flats',
                'merk' => 'Bellashoes',
                'deskripsi' => 'Flatshoes manis dengan detail pita di bagian depan. Bahan kulit sintetis yang lembut dan anti lecet.',
                'harga' => 135000,
                'stok' => 20,
                'warna' => 'Baby Pink',
                'ukuran' => '38',
                'foto' => 'amora_pink.jpg',
            ],
            [
                'nama_sepatu' => 'Classic Pointed Toe',
                'merk' => 'Charles & Keith',
                'deskripsi' => 'Sepatu ujung lancip berwarna netral. Cocok untuk pergi ke kantor atau acara formal.',
                'harga' => 250000,
                'stok' => 15,
                'warna' => 'Nude',
                'ukuran' => '39',
                'foto' => 'classic_nude.jpg',
            ],
            [
                'nama_sepatu' => 'Suede Moccasin Comfy',
                'merk' => 'Yongki Komaladi',
                'deskripsi' => 'Bahan full suede premium. Insole sangat empuk, tidak membuat kaki pegal dipakai seharian.',
                'harga' => 180000,
                'stok' => 30,
                'warna' => 'Black',
                'ukuran' => '37',
                'foto' => 'suede_black.jpg',
            ],
            [
                'nama_sepatu' => 'Glitter Party Flats',
                'merk' => 'Payless',
                'deskripsi' => 'Tampil elegan di pesta dengan flatshoes full glitter yang mewah.',
                'harga' => 199000,
                'stok' => 10,
                'warna' => 'Silver',
                'ukuran' => '40',
                'foto' => 'glitter_silver.jpg',
            ]
        ];

        // Looping untuk memasukkan data ke database menggunakan Model
        foreach ($products as $item) {
            Product::create($item);
        }
    }
}