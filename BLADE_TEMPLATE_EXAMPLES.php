<!-- FILE: resources/views/products/index.blade.php -->
<!-- Contoh view untuk menampilkan semua produk dengan kategori dan brand -->

<div class="container mt-5">
    <h1>Daftar Produk</h1>
    
    <table class="table table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Sepatu</th>
                <th>Kategori</th>
                <th>Brand</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $product->nama_sepatu }}</td>
                    <!-- Menampilkan relasi Category -->
                    <td>{{ $product->category->nama_kategori ?? 'Tidak ada' }}</td>
                    <!-- Menampilkan relasi Brand -->
                    <td>{{ $product->brand->nama_brand ?? 'Tidak ada' }}</td>
                    <td>Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                    <td>
                        @if ($product->stok > 0)
                            <span class="badge bg-success">{{ $product->stok }}</span>
                        @else
                            <span class="badge bg-danger">Habis</span>
                        @endif
                    </td>
                    <td>
                        <a href="#" class="btn btn-sm btn-info">Detail</a>
                        <a href="#" class="btn btn-sm btn-warning">Edit</a>
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada produk</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

---

<!-- FILE: resources/views/products/show.blade.php -->
<!-- Contoh view untuk menampilkan detail produk dengan kategori dan brand -->

<div class="container mt-5">
    <div class="row">
        <div class="col-md-6">
            @if ($product->foto)
                <img src="/images/{{ $product->foto }}" class="img-fluid" alt="{{ $product->nama_sepatu }}">
            @else
                <div class="bg-light p-5 text-center">
                    <p>Tidak ada gambar</p>
                </div>
            @endif
        </div>
        
        <div class="col-md-6">
            <h1>{{ $product->nama_sepatu }}</h1>
            
            <!-- Menampilkan relasi Category -->
            <p>
                <strong>Kategori:</strong> 
                <a href="@if($product->category) #categories/{{ $product->category->id }} @endif">
                    {{ $product->category->nama_kategori ?? 'Tidak ada' }}
                </a>
            </p>
            
            <!-- Menampilkan relasi Brand -->
            <p>
                <strong>Brand:</strong> 
                <a href="@if($product->brand) #brands/{{ $product->brand->brand_id }} @endif">
                    {{ $product->brand->nama_brand ?? 'Tidak ada' }}
                </a>
            </p>
            
            <p><strong>Deskripsi:</strong> {{ $product->deskripsi }}</p>
            
            <p>
                <strong>Harga:</strong> 
                <span class="text-danger fs-5">Rp {{ number_format($product->harga, 0, ',', '.') }}</span>
            </p>
            
            <p>
                <strong>Warna:</strong> {{ $product->warna }}
            </p>
            
            <p>
                <strong>Ukuran:</strong> {{ $product->ukuran }}
            </p>
            
            <p>
                <strong>Stok:</strong> 
                @if ($product->stok > 0)
                    <span class="badge bg-success">{{ $product->stok }} tersedia</span>
                @else
                    <span class="badge bg-danger">Habis</span>
                @endif
            </p>
            
            <div class="mt-4">
                <a href="#" class="btn btn-warning">Edit</a>
                <button class="btn btn-danger">Hapus</button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>

---

<!-- FILE: resources/views/categories/index.blade.php -->
<!-- Contoh view untuk menampilkan kategori dengan jumlah produk -->

<div class="container mt-5">
    <h1>Daftar Kategori</h1>
    
    <div class="row">
        @forelse ($categories as $category)
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{ $category->nama_kategori }}</h5>
                        <p class="card-text">{{ $category->deskripsi }}</p>
                        
                        <!-- Menampilkan jumlah produk menggunakan withCount -->
                        <p>
                            <strong>Jumlah Produk:</strong> 
                            <span class="badge bg-primary">{{ $category->products_count }}</span>
                        </p>
                        
                        <a href="#categories/{{ $category->id }}/products" class="btn btn-sm btn-primary">
                            Lihat Produk
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-center">Tidak ada kategori</p>
            </div>
        @endforelse
    </div>
</div>

---

<!-- FILE: resources/views/brands/index.blade.php -->
<!-- Contoh view untuk menampilkan brand dengan jumlah produk -->

<div class="container mt-5">
    <h1>Daftar Brand</h1>
    
    <div class="row">
        @forelse ($brands as $brand)
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{ $brand->nama_brand }}</h5>
                        <p class="card-text">{{ $brand->deskripsi }}</p>
                        
                        <!-- Menampilkan jumlah produk menggunakan withCount -->
                        <p>
                            <strong>Jumlah Produk:</strong> 
                            <span class="badge bg-info">{{ $brand->products_count }}</span>
                        </p>
                        
                        <a href="#brands/{{ $brand->brand_id }}/products" class="btn btn-sm btn-info">
                            Lihat Produk
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-center">Tidak ada brand</p>
            </div>
        @endforelse
    </div>
</div>

---

<!-- FILE: resources/views/products/category.blade.php -->
<!-- Contoh view untuk menampilkan produk berdasarkan kategori -->

<div class="container mt-5">
    <h1>Produk Kategori: {{ $category->nama_kategori }}</h1>
    <p class="text-muted">{{ $category->deskripsi }}</p>
    
    <div class="row mt-4">
        @forelse ($products as $product)
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->nama_sepatu }}</h5>
                        
                        <!-- Menampilkan relasi Brand -->
                        <p class="card-text">
                            <strong>Brand:</strong> 
                            <span class="badge bg-secondary">{{ $product->brand->nama_brand ?? 'N/A' }}</span>
                        </p>
                        
                        <p class="text-danger">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                        
                        <a href="#products/{{ $product->id }}" class="btn btn-sm btn-primary">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-center">Tidak ada produk di kategori ini</p>
            </div>
        @endforelse
    </div>
    
    <a href="#categories" class="btn btn-secondary mt-3">Kembali</a>
</div>

---

<!-- FILE: resources/views/products/brand.blade.php -->
<!-- Contoh view untuk menampilkan produk berdasarkan brand -->

<div class="container mt-5">
    <h1>Produk Brand: {{ $brand->nama_brand }}</h1>
    <p class="text-muted">{{ $brand->deskripsi }}</p>
    
    <div class="row mt-4">
        @forelse ($products as $product)
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->nama_sepatu }}</h5>
                        
                        <!-- Menampilkan relasi Category -->
                        <p class="card-text">
                            <strong>Kategori:</strong> 
                            <span class="badge bg-secondary">{{ $product->category->nama_kategori ?? 'N/A' }}</span>
                        </p>
                        
                        <p class="text-danger">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                        
                        <a href="#products/{{ $product->id }}" class="btn btn-sm btn-primary">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-center">Tidak ada produk dari brand ini</p>
            </div>
        @endforelse
    </div>
    
    <a href="#brands" class="btn btn-secondary mt-3">Kembali</a>
</div>

---

<!-- TIPS UNTUK MENGGUNAKAN RELASI DI BLADE -->

<!-- 1. Mengakses data relasi -->
{{ $product->category->nama_kategori }}
{{ $product->brand->nama_brand }}

<!-- 2. Mengecek jika data relasi ada -->
{{ $product->category->nama_kategori ?? 'Tidak ada' }}

<!-- 3. Mengecek dengan @if -->
@if ($product->category)
    {{ $product->category->nama_kategori }}
@else
    Tidak ada kategori
@endif

<!-- 4. Loop relasi One to Many -->
@foreach ($category->products as $product)
    {{ $product->nama_sepatu }}
@endforeach

<!-- 5. Menampilkan jumlah relasi (jika menggunakan withCount) -->
Jumlah Produk: {{ $category->products_count }}
