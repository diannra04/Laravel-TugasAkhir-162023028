<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

class ProductWithRelationController extends Controller
{
    /**
     * Tampilkan semua produk dengan category dan brand
     */
    public function index()
    {
        // Load produk dengan relasi category dan brand (eager loading)
        $products = Product::with('category', 'brand')->get();
        
        return view('products.index', ['products' => $products]);
    }

    /**
     * Tampilkan produk berdasarkan kategori
     */
    public function byCategory($categoryId)
    {
        $category = Category::findOrFail($categoryId);
        $products = $category->products()->with('brand')->get();
        
        return view('products.category', [
            'category' => $category,
            'products' => $products
        ]);
    }

    /**
     * Tampilkan produk berdasarkan brand
     */
    public function byBrand($brandId)
    {
        $brand = Brand::findOrFail($brandId);
        $products = $brand->products()->with('category')->get();
        
        return view('products.brand', [
            'brand' => $brand,
            'products' => $products
        ]);
    }

    /**
     * Tampilkan detail produk
     */
    public function show($id)
    {
        // Load produk dengan relasi category dan brand
        $product = Product::with('category', 'brand')->findOrFail($id);
        
        return view('products.show', ['product' => $product]);
    }

    /**
     * Form untuk membuat produk baru
     */
    public function create()
    {
        // Ambil semua kategori dan brand untuk dropdown
        $categories = Category::all();
        $brands = Brand::all();
        
        return view('products.create', [
            'categories' => $categories,
            'brands' => $brands
        ]);
    }

    /**
     * Simpan produk baru
     */
    public function store()
    {
        $validated = request()->validate([
            'category_id' => 'required|exists:category,id',
            'brand_id' => 'required|exists:brand,brand_id',
            'nama_sepatu' => 'required|string|max:100',
            'merk' => 'required|string|max:50',
            'deskripsi' => 'required|string',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'warna' => 'required|string|max:30',
            'ukuran' => 'required|string|max:10',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        Product::create($validated);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan');
    }

    /**
     * Form edit produk
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        $brands = Brand::all();
        
        return view('products.edit', [
            'product' => $product,
            'categories' => $categories,
            'brands' => $brands
        ]);
    }

    /**
     * Update produk
     */
    public function update($id)
    {
        $product = Product::findOrFail($id);

        $validated = request()->validate([
            'category_id' => 'required|exists:category,id',
            'brand_id' => 'required|exists:brand,brand_id',
            'nama_sepatu' => 'required|string|max:100',
            'merk' => 'required|string|max:50',
            'deskripsi' => 'required|string',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'warna' => 'required|string|max:30',
            'ukuran' => 'required|string|max:10',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $product->update($validated);

        return redirect()->route('products.show', $product->id)->with('success', 'Produk berhasil diupdate');
    }

    /**
     * Hapus produk
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus');
    }

    /**
     * Tampilkan semua kategori dengan statistik
     */
    public function categories()
    {
        $categories = Category::withCount('products')->get();
        
        return view('categories.index', ['categories' => $categories]);
    }

    /**
     * Tampilkan semua brand dengan statistik
     */
    public function brands()
    {
        $brands = Brand::withCount('products')->get();
        
        return view('brands.index', ['brands' => $brands]);
    }

    /**
     * Produk dengan harga tertinggi di setiap kategori
     */
    public function mostExpensiveByCategory()
    {
        $categories = Category::with([
            'products' => function ($query) {
                $query->orderBy('harga', 'desc')->limit(1);
            }
        ])->get();

        return view('products.expensive', ['categories' => $categories]);
    }

    /**
     * Statistik kategori - jumlah produk per kategori
     */
    public function categoryStats()
    {
        $stats = Category::withCount('products')
            ->orderBy('products_count', 'desc')
            ->get();

        return view('statistics.categories', ['stats' => $stats]);
    }

    /**
     * Statistik brand - jumlah produk per brand
     */
    public function brandStats()
    {
        $stats = Brand::withCount('products')
            ->orderBy('products_count', 'desc')
            ->get();

        return view('statistics.brands', ['stats' => $stats]);
    }
}
