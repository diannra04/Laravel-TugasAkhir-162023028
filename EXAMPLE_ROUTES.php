<?php

// CONTOH ROUTES UNTUK MENGGUNAKAN RELASI CATEGORY, BRAND, DAN PRODUCT
// Salin dan tempel ke dalam routes/web.php

use App\Http\Controllers\ProductWithRelationController;

Route::controller(ProductWithRelationController::class)->group(function () {
    
    // ===== PRODUCT ROUTES =====
    
    // Tampilkan semua produk dengan category dan brand
    Route::get('/products', 'index')->name('products.index');
    
    // Tampilkan detail produk beserta category dan brand
    Route::get('/products/{id}', 'show')->name('products.show');
    
    // Form buat produk baru
    Route::get('/products/create', 'create')->name('products.create');
    
    // Simpan produk baru
    Route::post('/products', 'store')->name('products.store');
    
    // Form edit produk
    Route::get('/products/{id}/edit', 'edit')->name('products.edit');
    
    // Update produk
    Route::put('/products/{id}', 'update')->name('products.update');
    
    // Hapus produk
    Route::delete('/products/{id}', 'destroy')->name('products.destroy');

    // ===== CATEGORY ROUTES =====
    
    // Tampilkan semua kategori dengan jumlah produk
    Route::get('/categories', 'categories')->name('categories.index');
    
    // Tampilkan produk berdasarkan kategori
    Route::get('/categories/{categoryId}/products', 'byCategory')->name('products.by-category');

    // ===== BRAND ROUTES =====
    
    // Tampilkan semua brand dengan jumlah produk
    Route::get('/brands', 'brands')->name('brands.index');
    
    // Tampilkan produk berdasarkan brand
    Route::get('/brands/{brandId}/products', 'byBrand')->name('products.by-brand');

    // ===== STATISTICS ROUTES =====
    
    // Produk paling mahal di setiap kategori
    Route::get('/statistics/expensive-by-category', 'mostExpensiveByCategory')
        ->name('statistics.expensive-by-category');
    
    // Statistik kategori
    Route::get('/statistics/categories', 'categoryStats')
        ->name('statistics.categories');
    
    // Statistik brand
    Route::get('/statistics/brands', 'brandStats')
        ->name('statistics.brands');
});

// ===== CONTOH QUERY TAMBAHAN =====
// Bisa langsung di route tanpa perlu controller:

// 1. Tampilkan produk dengan kategori dan brand menggunakan eager loading
Route::get('/test/eager-loading', function () {
    $products = \App\Models\Product::with('category', 'brand')->get();
    return $products;
});

// 2. Tampilkan kategori dengan semua produknya
Route::get('/test/category-products', function () {
    $category = \App\Models\Category::with('products')->first();
    return $category;
});

// 3. Tampilkan brand dengan semua produknya
Route::get('/test/brand-products', function () {
    $brand = \App\Models\Brand::with('products')->first();
    return $brand;
});

// 4. Cari produk berdasarkan category_id
Route::get('/test/products-by-category/{id}', function ($id) {
    $products = \App\Models\Product::where('category_id', $id)
        ->with('brand')
        ->get();
    return $products;
});

// 5. Cari produk berdasarkan brand_id
Route::get('/test/products-by-brand/{id}', function ($id) {
    $products = \App\Models\Product::where('brand_id', $id)
        ->with('category')
        ->get();
    return $products;
});

// 6. Hitung jumlah produk per kategori
Route::get('/test/category-count', function () {
    $categories = \App\Models\Category::withCount('products')->get();
    return $categories;
});

// 7. Hitung jumlah produk per brand
Route::get('/test/brand-count', function () {
    $brands = \App\Models\Brand::withCount('products')->get();
    return $brands;
});

// 8. Produk dengan harga paling tinggi di setiap kategori
Route::get('/test/max-price-by-category', function () {
    $result = \App\Models\Category::with([
        'products' => function ($query) {
            $query->orderBy('harga', 'desc')->limit(1);
        }
    ])->get();
    return $result;
});

// 9. Produk dari kategori tertentu dengan brand tertentu
Route::get('/test/filter/{categoryId}/{brandId}', function ($categoryId, $brandId) {
    $products = \App\Models\Product::where('category_id', $categoryId)
        ->where('brand_id', $brandId)
        ->with('category', 'brand')
        ->get();
    return $products;
});

// 10. Produk dengan stok terendah
Route::get('/test/low-stock', function () {
    $products = \App\Models\Product::orderBy('stok', 'asc')
        ->with('category', 'brand')
        ->limit(10)
        ->get();
    return $products;
});
