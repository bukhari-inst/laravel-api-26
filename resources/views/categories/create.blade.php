@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
    <h1 class="mb-3">Tambah Kategori</h1>
    <form method="POST" action="{{ route('web.categories.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('web.categories.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
@endsection
