@extends('layouts.app')

@section('content')
<div class="container" style="margin-top: 30px; margin-bottom: 50px;">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 style="color: #8b3a62; font-weight: bold;">Edit Produk: {{ $product->nama_sepatu }}</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('products.index') }}" class="btn btn-secondary">← Kembali</a>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" style="margin-bottom: 20px;">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        <form method="POST" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 20px;">
                <label for="nama_sepatu" style="display: block; margin-bottom: 8px; color: #333; font-weight: 500;">Nama Sepatu *</label>
                <input type="text" class="form-control" id="nama_sepatu" name="nama_sepatu" 
                       value="{{ old('nama_sepatu', $product->nama_sepatu) }}" required>
            </div>

            <div style="margin-bottom: 20px;">
                <label for="merk" style="display: block; margin-bottom: 8px; color: #333; font-weight: 500;">Kategori *</label>
                <select class="form-control" id="merk" name="merk" required>
                    <option value="Elegant" {{ old('merk', $product->merk) == 'Elegant' ? 'selected' : '' }}>Elegant</option>
                    <option value="Casual" {{ old('merk', $product->merk) == 'Casual' ? 'selected' : '' }}>Casual</option>
                    <option value="Premium" {{ old('merk', $product->merk) == 'Premium' ? 'selected' : '' }}>Premium</option>
                </select>
            </div>

            <div style="margin-bottom: 20px;">
                <label for="deskripsi" style="display: block; margin-bottom: 8px; color: #333; font-weight: 500;">Deskripsi *</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required>{{ old('deskripsi', $product->deskripsi) }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div style="margin-bottom: 20px;">
                        <label for="harga" style="display: block; margin-bottom: 8px; color: #333; font-weight: 500;">Harga (Rp) *</label>
                        <input type="number" class="form-control" id="harga" name="harga" 
                               value="{{ old('harga', $product->harga) }}" required min="0">
                    </div>
                </div>
                <div class="col-md-6">
                    <div style="margin-bottom: 20px;">
                        <label for="stok" style="display: block; margin-bottom: 8px; color: #333; font-weight: 500;">Stok *</label>
                        <input type="number" class="form-control" id="stok" name="stok" 
                               value="{{ old('stok', $product->stok) }}" required min="0">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div style="margin-bottom: 20px;">
                        <label for="warna" style="display: block; margin-bottom: 8px; color: #333; font-weight: 500;">Warna *</label>
                        <input type="text" class="form-control" id="warna" name="warna" 
                               value="{{ old('warna', $product->warna) }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div style="margin-bottom: 20px;">
                        <label for="ukuran" style="display: block; margin-bottom: 8px; color: #333; font-weight: 500;">Ukuran *</label>
                        <input type="text" class="form-control" id="ukuran" name="ukuran" 
                               value="{{ old('ukuran', $product->ukuran) }}" required>
                    </div>
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; color: #333; font-weight: 500;">Gambar Produk</label>
                @if ($product->foto)
                    <div style="margin-bottom: 15px;">
                        <p style="color: #666; margin-bottom: 10px;"><strong>Gambar saat ini:</strong></p>
                        <img src="{{ asset('images/' . $product->foto) }}" alt="Foto Produk" 
                             style="max-width: 150px; border-radius: 5px;">
                    </div>
                @endif
                <label for="foto" style="display: block; margin-bottom: 8px; color: #666; font-size: 0.9rem;">Ganti gambar (biarkan kosong jika tidak ingin mengubah):</label>
                <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                <small style="color: #999;">Format: JPEG, PNG, JPG, GIF (Max: 2MB)</small>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn" style="background-color: #8b3a62; color: white; border: none; padding: 10px 25px;">
                    ✓ Perbarui Produk
                </button>
                <a href="{{ route('products.show', $product->id) }}" class="btn" style="background-color: #999; color: white; border: none; padding: 10px 25px;">
                    ✗ Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
                    <label for="foto" class="form-label">Foto Produk</label>
                    @if ($product->foto)
                        <div class="mb-2">
                            <img src="{{ asset('images/' . $product->foto) }}" alt="Foto Produk" style="max-height: 150px;">
                        </div>
                    @endif
                    <input type="file" class="form-control @error('foto') is-invalid @enderror" 
                           id="foto" name="foto" accept="image/*">
                    <small class="text-muted">Format: JPEG, PNG, JPG, GIF. Max: 2MB (Kosongkan jika tidak ingin mengganti)</small>
                    @error('foto')
                        <span class="invalid-feedback d-block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Perbarui</button>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
