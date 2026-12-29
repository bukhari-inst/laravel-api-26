@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
    <h1 class="mb-3">Tambah Produk</h1>
    <form method="POST" action="{{ route('web.products.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">SKU</label>
            <input type="text" name="sku" value="{{ old('sku') }}" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="category_id" class="form-select">
                <option value="">- Pilih Kategori -</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="price" value="{{ old('price') }}" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('web.products.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
@endsection

