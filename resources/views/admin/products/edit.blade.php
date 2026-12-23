@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('content')
<h4 class="fw-semibold mb-4">Edit Produk</h4>

<div class="card border-0 shadow-sm" style="max-width: 700px;">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-medium">Kategori</label>
                    <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Merk</label>
                    <input type="text" name="brand" class="form-control @error('brand') is-invalid @enderror" value="{{ old('brand', $product->brand) }}" required>
                    @error('brand') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Model</label>
                    <input type="text" name="model" class="form-control" value="{{ old('model', $product->model) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Prosesor</label>
                    <input type="text" name="processor" class="form-control" value="{{ old('processor', $product->processor) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">RAM</label>
                    <input type="text" name="ram" class="form-control" value="{{ old('ram', $product->ram) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Storage</label>
                    <input type="text" name="storage" class="form-control" value="{{ old('storage', $product->storage) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Layar</label>
                    <input type="text" name="display" class="form-control" value="{{ old('display', $product->display) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Harga (Rp)</label>
                    <input type="number" name="price" class="form-control" value="{{ old('price', $product->price) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Stok</label>
                    <input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="available" @selected(old('status', $product->status) === 'available')>Tersedia</option>
                        <option value="booked" @selected(old('status', $product->status) === 'booked')>Booked</option>
                        <option value="sold" @selected(old('status', $product->status) === 'sold')>Terjual</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label fw-medium">Tambah Foto Baru</label>
                    <input type="file" name="photos[]" multiple class="form-control @error('photos.*') is-invalid @enderror" accept="image/jpeg,image/png,image/jpg,image/webp">
                    @error('photos.*') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <div class="form-text">Format: JPG, PNG, WebP. Maks 2MB per file.</div>
                </div>
                <div class="col-12">
                    <label class="form-label fw-medium">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description) }}</textarea>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn text-white fw-medium" style="background-color: #0d9488;">Simpan Perubahan</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

@if($product->photos->count() > 0)
<div class="card border-0 shadow-sm mt-4" style="max-width: 700px;">
    <div class="card-body p-4">
        <h5 class="fw-semibold mb-3">Foto Produk</h5>
        <div class="row g-3">
            @foreach($product->photos as $photo)
            <div class="col-4 col-md-3">
                <div class="position-relative border rounded p-2 text-center">
                    <img src="{{ $photo->url() }}" alt="Foto {{ $loop->iteration }}"
                         class="img-fluid rounded"
                         style="height: 100px; width: 100%; object-fit: cover;">
                    @if($photo->is_primary)
                        <span class="badge bg-success position-absolute top-0 start-0 m-1">Utama</span>
                    @endif
                    <div class="mt-2 d-flex gap-1 justify-content-center">
                        @if(!$photo->is_primary)
                        <form method="POST" action="{{ route('admin.photos.primary', $photo) }}">
                            @csrf @method('PUT')
                            <button class="btn btn-sm btn-outline-primary" title="Jadikan Utama">
                                <i class="fas fa-star"></i>
                            </button>
                        </form>
                        @endif
                        <form method="POST" action="{{ route('admin.photos.destroy', $photo) }}"
                              onsubmit="return confirm('Hapus foto ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif
@endsection
