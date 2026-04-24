<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('product', function (Blueprint $table) {
        $table->id();
        $table->string('nama_sepatu', 100);
        $table->string('merk', 50);
        $table->text('deskripsi');
        $table->integer('harga');
        $table->integer('stok');
        $table->string('warna', 30);
        $table->string('ukuran', 10); 
        $table->string('foto')->nullable(); // Untuk menyimpan nama file gambar
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product');
    }
};
