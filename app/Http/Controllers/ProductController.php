<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::paginate(9);
        $totalColors = Product::distinct('warna')->count('warna');
        $totalStock = Product::sum('stok');
        
        return view('products.index', compact('products', 'totalColors', 'totalStock'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_sepatu' => 'required|string|max:100',
            'merk' => 'required|string|max:50',
            'deskripsi' => 'required|string',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'warna' => 'required|string|max:30',
            'ukuran' => 'required|string|max:10',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $fotoName = time() . '.' . $foto->getClientOriginalExtension();
            $foto->move(public_path('images'), $fotoName);
            $validated['foto'] = $fotoName;
        }

        Product::create($validated);

        return redirect()->route('products.index')
                       ->with('success', 'Produk berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'nama_sepatu' => 'required|string|max:100',
            'merk' => 'required|string|max:50',
            'deskripsi' => 'required|string',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'warna' => 'required|string|max:30',
            'ukuran' => 'required|string|max:10',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            if ($product->foto && file_exists(public_path('images/' . $product->foto))) {
                unlink(public_path('images/' . $product->foto));
            }
            $foto = $request->file('foto');
            $fotoName = time() . '.' . $foto->getClientOriginalExtension();
            $foto->move(public_path('images'), $fotoName);
            $validated['foto'] = $fotoName;
        }

        $product->update($validated);

        return redirect()->route('products.index')
                       ->with('success', 'Produk berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        
        if ($product->foto && file_exists(public_path('images/' . $product->foto))) {
            unlink(public_path('images/' . $product->foto));
        }
        
        $product->delete();

        return redirect()->route('products.index')
                       ->with('success', 'Produk berhasil dihapus');
    }
}
