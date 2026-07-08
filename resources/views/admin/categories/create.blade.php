@extends('layouts.admin')

@section('page-title', 'Tambah Kategori')

@section('content')
<div class="card-fitsu p-4" style="max-width:500px;">
    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Kategori</label>
            <input type="text" name="name" value="{{ old('name') }}" class="form-control rounded @error('name') is-invalid @enderror" required autofocus>
            @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        <button class="btn btn-fitsu">Simpan</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-fitsu">Batal</a>
    </form>
</div>
@endsection
