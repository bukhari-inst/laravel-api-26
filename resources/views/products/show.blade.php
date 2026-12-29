@extends('layouts.app')

@section('title', 'Detail Produk')

@section('content')
    <h1 class="mb-3">Detail Produk</h1>
    <table class="table table-bordered">
        <tr><th>ID</th><td>{{ $product->id }}</td></tr>
        <tr><th>SKU</th><td>{{ $product->sku }}</td></tr>
        <tr><th>Kategori</th><td>{{ $product->category?->name ?? '-' }}</td></tr>
        <tr><th>Nama</th><td>{{ $product->name }}</td></tr>
        <tr><th>Harga</th><td>Rp {{ number_format($product->price, 0, ',', '.') }}</td></tr>
    </table>
    <a href="{{ route('web.products.edit', $product) }}" class="btn btn-warning">Edit</a>
    <a href="{{ route('web.products.index') }}" class="btn btn-secondary">Kembali</a>
@endsection

