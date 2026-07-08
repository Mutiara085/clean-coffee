@extends('layouts.admin')

@section('page-title', 'Edit Menu')

@section('content')
<div class="card-fitsu p-4" style="max-width:650px;">
    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="mb-3 text-center">
            <img src="{{ $product->image_url }}" width="100" height="100" class="rounded mb-2" style="object-fit:cover;">
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Menu</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control rounded @error('name') is-invalid @enderror" required autofocus>
            @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Kategori</label>
            <select name="category_id" class="form-select rounded">
                <option value="">- Pilih Kategori -</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Deskripsi</label>
            <textarea name="description" class="form-control rounded" rows="3">{{ old('description', $product->description) }}</textarea>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}" class="form-control rounded @error('price') is-invalid @enderror" min="0" required>
                @error('price') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Stok</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" class="form-control rounded @error('stock') is-invalid @enderror" min="0" required>
                @error('stock') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Ganti Gambar (opsional)</label>
            <input type="file" name="image" class="form-control rounded @error('image') is-invalid @enderror" accept="image/*">
            @error('image') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Tampilkan di toko (Aktif)</label>
        </div>
        <button class="btn btn-fitsu">Update</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-fitsu">Batal</a>
    </form>
</div>
@endsection
