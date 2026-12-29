@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
    <h1 class="mb-3">Edit Kategori</h1>
    <form method="POST" action="{{ route('web.categories.update', $category) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('web.categories.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
@endsection
