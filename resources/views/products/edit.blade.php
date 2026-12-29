@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
    <h1 class="mb-3">Edit Produk</h1>
    <form method="POST" action="{{ route('web.products.update', $product) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">SKU</label>
            <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="category_id" class="form-select">
                <option value="">- Pilih Kategori -</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="price" value="{{ old('price', $product->price) }}" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('web.products.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
@endsection

