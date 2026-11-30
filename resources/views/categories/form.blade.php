@extends('layouts.app')

@section('title', $category ? 'Ubah Kategori' : 'Tambah Kategori')

@section('content')
    <div class="page-header">
        <div>
            <h1>{{ $category ? 'Ubah Kategori' : 'Tambah Kategori' }}</h1>
            <p class="muted">Isi data kategori dengan lengkap.</p>
        </div>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card">
        <form method="POST" action="{{ $category ? route('categories.update', $category) : route('categories.store') }}">
            @csrf
            @if ($category)
                @method('PUT')
            @endif

            <div class="form-grid">
                <div class="form-field">
                    <label for="code">Kode kategori</label>
                    <input id="code" type="text" name="code" value="{{ old('code', $category->code ?? '') }}" required>
                    @error('code')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="name">Nama kategori</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $category->name ?? '') }}" required>
                    @error('name')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field full">
                    <label for="description">Deskripsi</label>
                    <textarea id="description" name="description">{{ old('description', $category->description ?? '') }}</textarea>
                    @error('description')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('categories.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
