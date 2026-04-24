@extends('layouts.app')

@section('title', 'Detail Produk - ' . $product->nama_sepatu)

@section('content')
<div class="container" style="margin-top: 30px; margin-bottom: 50px;">
    <div class="row">
        <div class="col-md-8">
            <h2 style="color: #8b3a62; font-weight: bold;">Detail Produk</h2>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar
            </a>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-5 mb-4">
            @if ($product->foto)
                <img src="{{ asset('assets/images/' . $product->foto) }}" alt="{{ $product->nama_sepatu }}" 
                     style="width: 100%; border-radius: 15px; box-shadow: 0 8px 20px rgba(0,0,0,0.15); object-fit: cover; height: 400px;">
            @else
                <div style="background-color: #fceef5; border-radius: 15px; height: 400px; display: flex; align-items: center; justify-content: center; color: #8b3a62; border: 2px dashed #8b3a62;">
                    <div class="text-center">
                        <span style="font-size: 4rem;">👠</span>
                        <p>Belum ada foto produk</p>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-md-7">
            <div style="background: white; padding: 40px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); height: 100%;">
                <h1 style="color: #333; font-weight: bold; margin-bottom: 5px;">{{ $product->nama_sepatu }}</h1>
                <p style="color: #8b3a62; font-size: 1.1rem; font-weight: 500;">{{ $product->merk }}</p>
                
                <h3 style="color: #c41e3a; font-weight: 800; margin-top: 20px;">
                    Rp {{ number_format($product->harga, 0, ',', '.') }}
                </h3>

                <hr style="margin: 25px 0; border-color: #eee;">

                <div class="row">
                    <div class="col-6 mb-3">
                        <small style="color: #999; text-transform: uppercase; letter-spacing: 1px;">Warna</small>
                        <p style="font-weight: 600; color: #444;">{{ $product->warna }}</p>
                    </div>
                    <div class="col-6 mb-3">
                        <small style="color: #999; text-transform: uppercase; letter-spacing: 1px;">Ukuran</small>
                        <p style="font-weight: 600; color: #444;">{{ $product->ukuran }}</p>
                    </div>
                    <div class="col-6 mb-3">
                        <small style="color: #999; text-transform: uppercase; letter-spacing: 1px;">Ketersediaan</small>
                        <div>
                            <span class="badge" style="background-color: {{ $product->stok > 0 ? '#4caf50' : '#f44336' }}; padding: 8px 12px;">
                                {{ $product->stok > 0 ? 'Stok Ready: ' . $product->stok : 'Stok Habis' }}
                            </span>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 20px;">
                    <small style="color: #999; text-transform: uppercase; letter-spacing: 1px;">Deskripsi</small>
                    <p style="color: #666; line-height: 1.7; margin-top: 10px;">
                        {{ $product->deskripsi ?: 'Tidak ada deskripsi untuk produk ini.' }}
                    </p>
                </div>

                <div class="d-flex gap-3 mt-4">
                    <a href="{{ route('products.edit', $product->id) }}" class="btn" 
                       style="background-color: #8b3a62; color: white; flex: 1; padding: 12px; font-weight: bold; border-radius: 8px;">
                       Edit Produk
                    </a>
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="flex: 1;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100" 
                                style="padding: 12px; font-weight: bold; border-radius: 8px;"
                                onclick="return confirm('Apakah kamu yakin ingin menghapus produk {{ $product->nama_sepatu }}?')">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection