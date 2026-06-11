# Setup Instructions - Tugas Akhir Week 5

## 📋 Ringkasan File yang Dibuat

### Database Migrations (3 file)
1. **`database/migrations/2026_06_11_100000_create_category_table.php`**
   - Membuat tabel Category dengan kolom: id, nama_kategori, deskripsi

2. **`database/migrations/2026_06_11_100001_create_brand_table.php`**
   - Membuat tabel Brand dengan kolom: brand_id, nama_brand, deskripsi
   - **Catatan**: Primary key adalah `brand_id` sesuai spesifikasi

3. **`database/migrations/2026_06_11_100002_add_foreign_keys_to_product_table.php`**
   - Menambahkan kolom foreign key ke tabel Product: category_id, brand_id
   - Menambahkan relasi constraint ke Category dan Brand

### Model Files (3 file)
1. **`app/Models/Category.php`**
   - Model Category dengan relasi One to Many ke Product
   - Method: `products()`

2. **`app/Models/Brand.php`**
   - Model Brand dengan relasi One to Many ke Product
   - Method: `products()`
   - Primary key: `brand_id`

3. **`app/Models/product.php`** (UPDATED)
   - Updated dengan foreign key columns: category_id, brand_id
   - Relasi Many to One ke Category dan Brand
   - Methods: `category()`, `brand()`

### Seeder File (1 file - UPDATED)
1. **`database/seeders/DatabaseSeeder.php`**
   - Create 3 Categories: Sneaker, Olahraga, Formal
   - Create 3 Brands: Nike, Adidas, Puma
   - Create 5 Products dengan relasi yang tepat

### Documentation Files (3 file)
1. **`DATABASE_DOCUMENTATION.md`**
   - Dokumentasi lengkap struktur database
   - Penjelasan relasi dan query examples

2. **`EXAMPLE_ROUTES.php`**
   - Contoh implementasi routes dengan relasi
   - Test routes untuk memverifikasi query

3. **`SETUP_INSTRUCTIONS.md`**
   - File ini - panduan setup dan cara menjalankan

---

## 🚀 Cara Setup & Menjalankan

### Step 1: Jalankan Migrations
```bash
php artisan migrate
```

**Output yang diharapkan:**
```
Migrated: 2026_06_11_100000_create_category_table
Migrated: 2026_06_11_100001_create_brand_table
Migrated: 2026_06_11_100002_add_foreign_keys_to_product_table
```

### Step 2: Jalankan Seeder (untuk dummy data)
```bash
php artisan db:seed
```

**Atau jalankan keduanya sekaligus:**
```bash
php artisan migrate:fresh --seed
```

---

## ✅ Verifikasi Setup

### Via Laravel Tinker
```bash
php artisan tinker
```

**Jalankan query untuk verifikasi:**

```php
// 1. Lihat semua kategori
App\Models\Category::all();

// 2. Lihat semua brand
App\Models\Brand::all();

// 3. Lihat semua produk dengan relasi
App\Models\Product::with('category', 'brand')->get();

// 4. Lihat kategori dengan produk
App\Models\Category::find(1)->products;

// 5. Lihat brand dengan produk
App\Models\Brand::find(1)->products;

// 6. Lihat kategori dari produk
App\Models\Product::find(1)->category;

// 7. Lihat brand dari produk
App\Models\Product::find(1)->brand;
```

---

## 📝 Database Schema

### Tabel: category
```
id (PK) | nama_kategori | deskripsi | created_at | updated_at
```

### Tabel: brand
```
brand_id (PK) | nama_brand | deskripsi | created_at | updated_at
```

### Tabel: product
```
id (PK) | category_id (FK) | brand_id (FK) | nama_sepatu | merk | deskripsi | harga | stok | warna | ukuran | foto | created_at | updated_at
```

**Foreign Keys:**
- `product.category_id` → `category.id` (ON DELETE CASCADE)
- `product.brand_id` → `brand.brand_id` (ON DELETE CASCADE)

---

## 🔄 Relasi Antar Model

### Category → Product (One to Many)
```php
// Dari Category
$category->products(); // Semua produk di kategori ini

// Dari Product
$product->category(); // Kategori produk
```

### Brand → Product (One to Many)
```php
// Dari Brand
$brand->products(); // Semua produk dengan brand ini

// Dari Product
$product->brand(); // Brand produk
```

---

## 💡 Contoh Implementasi

### 1. Tampilkan semua produk dengan kategori dan brand
```php
$products = Product::with('category', 'brand')->get();

foreach ($products as $product) {
    echo $product->nama_sepatu;
    echo $product->category->nama_kategori;
    echo $product->brand->nama_brand;
}
```

### 2. Tampilkan produk berdasarkan kategori
```php
$category = Category::find(1);
$products = $category->products;
```

### 3. Tampilkan produk berdasarkan brand
```php
$brand = Brand::find(1);
$products = $brand->products;
```

### 4. Filter dengan multiple conditions
```php
$products = Product::where('category_id', 1)
    ->where('brand_id', 1)
    ->where('harga', '>', 1000000)
    ->with('category', 'brand')
    ->get();
```

### 5. Statistik - Jumlah produk per kategori
```php
$stats = Category::withCount('products')->get();

foreach ($stats as $category) {
    echo $category->nama_kategori . ': ' . $category->products_count;
}
```

---

## 📊 Test Data yang Dibuat

### Categories
- **Sneaker** (2 products): Nike Air Force 1, Adidas Stan Smith
- **Olahraga** (2 products): Nike Running Shoes, Puma Sports
- **Formal** (1 product): Adidas Formal

### Brands
- **Nike** (2 products)
- **Adidas** (2 products)
- **Puma** (1 product)

---

## 🔧 Troubleshooting

### Error: Foreign key constraint fail
**Solusi**: Jalankan `php artisan migrate:fresh` untuk reset dan migrasi ulang

### Error: Class not found
**Solusi**: Jalankan `composer dump-autoload`

### Error: SQLSTATE[42S02]: Base table not found
**Solusi**: Pastikan semua migrations sudah berjalan dengan `php artisan migrate`

---

## 📚 File Dokumentasi Tambahan

1. **DATABASE_DOCUMENTATION.md** - Dokumentasi database lengkap
2. **EXAMPLE_ROUTES.php** - Contoh routes dan queries

---

## ✨ Fitur yang Sudah Diimplementasi

✅ Tabel Category dengan relasi One to Many ke Product  
✅ Tabel Brand dengan primary key `brand_id` dan relasi One to Many  
✅ Tabel Product dengan foreign keys ke Category dan Brand  
✅ Model dengan relasi yang tepat (belongsTo, hasMany)  
✅ Seeder dengan dummy data  
✅ Dokumentasi lengkap  
✅ Contoh controller dan routes  

---

## 📌 Penting

1. **Foreign Key Cascade**: Ketika Category/Brand dihapus, Produk terkait juga dihapus
2. **Eager Loading**: Selalu gunakan `with()` saat query untuk performa optimal
3. **Fillable**: Pastikan kolom foreign key ada di `$fillable` model saat create/update

---

**Selesai! Struktur database sudah siap digunakan. 🎉**
