# Dokumentasi Struktur Database - Tugas Akhir Week 5

## Ringkasan
Proyek ini mengimplementasikan struktur database untuk toko online sepatu dengan relasi:
- **One to Many**: Category → Product
- **One to Many**: Brand → Product

## Struktur Database

### 1. Tabel Category
```sql
CREATE TABLE category (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    nama_kategori VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

**Kolom:**
- `id`: Primary Key (auto increment)
- `nama_kategori`: Nama kategori produk (Sneaker, Olahraga, Formal, dll)
- `deskripsi`: Deskripsi kategori
- `created_at`: Timestamp dibuat
- `updated_at`: Timestamp diupdate

---

### 2. Tabel Brand
```sql
CREATE TABLE brand (
    brand_id BIGINT PRIMARY KEY AUTO_INCREMENT,
    nama_brand VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

**Kolom:**
- `brand_id`: Primary Key (auto increment) - Sesuai spesifikasi
- `nama_brand`: Nama brand sepatu (Nike, Adidas, Puma, dll)
- `deskripsi`: Deskripsi brand
- `created_at`: Timestamp dibuat
- `updated_at`: Timestamp diupdate

---

### 3. Tabel Product
```sql
CREATE TABLE product (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    category_id BIGINT UNSIGNED,
    brand_id BIGINT UNSIGNED,
    nama_sepatu VARCHAR(100),
    merk VARCHAR(50),
    deskripsi TEXT,
    harga INTEGER,
    stok INTEGER,
    warna VARCHAR(30),
    ukuran VARCHAR(10),
    foto VARCHAR(255),
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    FOREIGN KEY (category_id) REFERENCES category(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (brand_id) REFERENCES brand(brand_id) ON DELETE CASCADE ON UPDATE CASCADE
);
```

**Kolom:**
- `id`: Primary Key
- `category_id`: Foreign Key ke tabel Category (One to Many)
- `brand_id`: Foreign Key ke tabel Brand (One to Many)
- `nama_sepatu`: Nama produk
- `merk`: Merk sepatu
- `deskripsi`: Deskripsi produk
- `harga`: Harga produk
- `stok`: Jumlah stok
- `warna`: Warna sepatu
- `ukuran`: Ukuran sepatu
- `foto`: Nama file foto
- `created_at`: Timestamp dibuat
- `updated_at`: Timestamp diupdate

---

## Relasi Model (Eloquent ORM)

### Model Category
```php
class Category extends Model {
    // Relasi One to Many
    public function products() {
        return $this->hasMany(Product::class, 'category_id', 'id');
    }
}
```
**Penggunaan:**
```php
$category = Category::find(1);
$products = $category->products; // Semua produk di kategori ini
```

---

### Model Brand
```php
class Brand extends Model {
    protected $primaryKey = 'brand_id';
    
    // Relasi One to Many
    public function products() {
        return $this->hasMany(Product::class, 'brand_id', 'brand_id');
    }
}
```
**Penggunaan:**
```php
$brand = Brand::find(1);
$products = $brand->products; // Semua produk brand ini
```

---

### Model Product
```php
class Product extends Model {
    // Relasi Many to One dengan Category
    public function category() {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
    
    // Relasi Many to One dengan Brand
    public function brand() {
        return $this->belongsTo(Brand::class, 'brand_id', 'brand_id');
    }
}
```
**Penggunaan:**
```php
$product = Product::find(1);
$category = $product->category; // Kategori produk
$brand = $product->brand;       // Brand produk
```

---

## File yang Dibuat/Dimodifikasi

### Migration Files
1. `database/migrations/2026_06_11_100000_create_category_table.php` - Tabel Category
2. `database/migrations/2026_06_11_100001_create_brand_table.php` - Tabel Brand
3. `database/migrations/2026_06_11_100002_add_foreign_keys_to_product_table.php` - Foreign Keys
4. `database/migrations/2026_04_24_085047_create_product_table.php` - Updated dengan foreign keys

### Model Files
1. `app/Models/Category.php` - Model Category dengan relasi
2. `app/Models/Brand.php` - Model Brand dengan relasi
3. `app/Models/product.php` - Updated dengan relasi

### Seeder Files
1. `database/seeders/DatabaseSeeder.php` - Seeder dengan dummy data

---

## Cara Menjalankan

### Step 1: Jalankan Migration
```bash
php artisan migrate
```

Atau jika ingin reset database dan migrasi ulang:
```bash
php artisan migrate:fresh
```

### Step 2: Jalankan Seeder
```bash
php artisan db:seed
```

Atau jalankan keduanya sekaligus:
```bash
php artisan migrate:fresh --seed
```

---

## Contoh Query

### Get semua produk dari kategori tertentu
```php
$kategori = Category::find(1);
$products = $kategori->products;

// Atau menggunakan query builder
$products = Product::where('category_id', 1)->get();
```

### Get semua produk dari brand tertentu
```php
$brand = Brand::find(1);
$products = $brand->products;

// Atau menggunakan query builder
$products = Product::where('brand_id', 1)->get();
```

### Get produk dengan kategori dan brand
```php
$product = Product::with('category', 'brand')->find(1);
echo $product->category->nama_kategori;
echo $product->brand->nama_brand;
```

### Get kategori dari produk
```php
$product = Product::find(1);
$category = $product->category;
$brand = $product->brand;
```

### Filter produk dengan harga tertentu dan kategori
```php
$products = Product::where('category_id', 1)
    ->where('harga', '>', 1000000)
    ->with('brand')
    ->get();
```

---

## Catatan Penting

1. **Foreign Key Cascade**: Ketika Category atau Brand dihapus, semua Product yang terkait juga akan dihapus secara otomatis (ON DELETE CASCADE)

2. **Update Cascade**: Ketika ID Category atau Brand diupdate, semua Product yang terkait juga akan terupdate secara otomatis (ON UPDATE CASCADE)

3. **Primary Key Brand**: Brand menggunakan `brand_id` sebagai primary key sesuai dengan spesifikasi, berbeda dengan standar konvensi Laravel

4. **Nullable Foreign Keys**: Foreign keys pada tabel Product dibuat nullable, artinya product bisa dibuat tanpa harus memiliki category atau brand

---

## Dummy Data

Seeder membuat:
- **3 Categories**: Sneaker, Olahraga, Formal
- **3 Brands**: Nike, Adidas, Puma
- **5 Products**: Dengan relasi yang tepat ke category dan brand

Setiap product sudah terhubung dengan category dan brand yang sesuai.

---

## Troubleshooting

### Error: SQLSTATE[HY000]: General error: 1215 Cannot add foreign key constraint

**Solusi**: 
- Pastikan migration berjalan dengan urutan yang benar
- Pastikan tabel category dan brand sudah dibuat sebelum menjalankan migration product
- Jalankan `php artisan migrate:fresh` untuk reset semua migrations

### Error: Class not found App\Models\Category

**Solusi**:
- Pastikan file `app/Models/Category.php` dan `app/Models/Brand.php` sudah dibuat
- Run `composer dump-autoload`

---

Selesai! Struktur database sudah siap untuk digunakan. 🎉
