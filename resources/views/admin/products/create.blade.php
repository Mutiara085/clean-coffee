@extends('layouts.admin')

@section('page-title', 'Tambah Menu')

@section('content')
<div class="card-fitsu p-4" style="max-width:650px;">
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Menu</label>
            <input type="text" name="name" value="{{ old('name') }}" class="form-control rounded @error('name') is-invalid @enderror" required autofocus>
            @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Kategori</label>
            <select name="category_id" class="form-select rounded">
                <option value="">- Pilih Kategori -</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Deskripsi</label>
            <textarea name="description" class="form-control rounded" rows="3">{{ old('description') }}</textarea>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price') }}" class="form-control rounded @error('price') is-invalid @enderror" min="0" required>
                @error('price') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Stok</label>
                <input type="number" name="stock" value="{{ old('stock', 0) }}" class="form-control rounded @error('stock') is-invalid @enderror" min="0" required>
                @error('stock') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Gambar Menu</label>
            <input type="file" name="image" class="form-control rounded @error('image') is-invalid @enderror" accept="image/*">
            @error('image') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
            <label class="form-check-label" for="is_active">Tampilkan di toko (Aktif)</label>
        </div>
        <button class="btn btn-fitsu">Simpan</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-fitsu">Batal</a>
    </form>
</div>
@endsection
