@extends('layouts.app')

@section('content')
<div class="hero-section">
    <h1>Toko Flatshoes Wanita</h1>
    <p>Tampil cantik dimulai dari sini - Flatshez make your day~</p>
    <a href="#produk" class="btn btn-dark" style="margin-top: 20px;">Lihat Produk</a>
</div>

<div class="container">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div style="padding: 20px 0;">
        <h2 style="text-align: center; margin-bottom: 30px;">Statistik</h2>
        <div class="stats-section">
            <div class="stat-card">
                <h3>Total Produk</h3>
                <div class="number">{{ $products->total() }}</div>
            </div>
            <div class="stat-card">
                <h3>Varian Warna</h3>
                <div class="number">{{ $totalColors ?? 0 }}</div>
            </div>
            <div class="stat-card">
                <h3>Total Stok</h3>
                <div class="number">{{ $totalStock ?? 0 }}</div>
            </div>
        </div>
    </div>

    <h2 class="section-title" id="produk">Daftar Produk Flatshoes</h2>
    
    @auth
        <div style="margin-bottom: 30px;">
            <a href="#form-tambah" class="btn btn-primary" style="background-color: #8b3a62; border: none;">+ Tambah Produk Baru</a>
        </div>
    @endauth

    <div class="row" style="margin-bottom: 30px;">
        @forelse ($products as $product)
            <div class="col-md-4 col-sm-6 col-12 mb-4">
                <div class="product-card">
                    @if ($product->foto)
                        <img src="{{ asset('assets/images/' . $product->foto) }}" alt="{{ $product->nama_sepatu }}" class="product-image">
                    @else
                        <div class="product-image" style="display: flex; align-items: center; justify-content: center; background-color: #fceef5;">
                            <span style="color: #8b3a62;">👠 No Image</span>
                        </div>
                    @endif
                    
                    <div class="product-info">
                        <div class="product-name">{{ $product->nama_sepatu }}</div>
                        <div class="product-price">Rp {{ number_format($product->harga, 0, ',', '.') }}</div>
                        <div class="product-stock">Tersedia: {{ $product->stok }} pasang</div>
                        
                        <div class="product-actions mt-3">
                            <a href="{{ route('products.show', $product->id) }}" class="btn-beli text-center" style="text-decoration: none;">Detail</a>
                            @auth
                                <a href="{{ route('products.edit', $product->id) }}" class="btn-keranjang text-center" style="text-decoration: none;">Edit</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p style="text-align: center; color: #666; padding: 50px;">Belum ada produk yang tersedia.</p>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mb-5">
        {{ $products->links() }}
    </div>

    @auth
        <hr style="margin: 40px 0;">
        <h2 class="section-title" id="form-tambah">Tambah Produk Baru</h2>
        
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); margin-bottom: 50px;">
            <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" name="nama_sepatu" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori/Merk</label>
                        <input type="text" class="form-control" name="merk" required placeholder="Contoh: Casual/Elegant">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" class="form-control" name="harga" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" class="form-control" name="stok" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Gambar</label>
                        <input type="file" class="form-control" name="foto">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Warna</label>
                        <input type="text" class="form-control" name="warna" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Ukuran</label>
                        <input type="text" class="form-control" name="ukuran" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea class="form-control" name="deskripsi" rows="3" required></textarea>
                </div>

                <button type="submit" class="btn text-white w-100" style="background-color: #8b3a62;">Simpan Produk</button>
            </form>
        </div>
    @endauth
</div>
@endsection