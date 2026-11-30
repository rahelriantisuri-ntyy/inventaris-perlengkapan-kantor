@extends('layouts.app')

@section('title', $item ? 'Ubah Barang' : 'Tambah Barang')

@section('content')
    <div class="page-header">
        <div>
            <h1>{{ $item ? 'Ubah Barang' : 'Tambah Barang' }}</h1>
            <p class="muted">Stok tidak diubah dari formulir ini. Gunakan menu mutasi stok.</p>
        </div>
        <a href="{{ $item ? route('items.show', $item) : route('items.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card">
        <form method="POST" action="{{ $item ? route('items.update', $item) : route('items.store') }}">
            @csrf
            @if ($item)
                @method('PUT')
            @endif

            <div class="form-grid">
                <div class="form-field">
                    <label for="code">Kode barang</label>
                    <input id="code" type="text" name="code" value="{{ old('code', $item->code ?? '') }}" required>
                    @error('code')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="name">Nama barang</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $item->name ?? '') }}" required>
                    @error('name')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="category_id">Kategori</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $item->category_id ?? '') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="location_id">Lokasi</label>
                    <select id="location_id" name="location_id" required>
                        <option value="">Pilih lokasi</option>
                        @foreach ($locations as $location)
                            <option value="{{ $location->id }}" @selected(old('location_id', $item->location_id ?? '') == $location->id)>{{ $location->name }} - {{ $location->building }}</option>
                        @endforeach
                    </select>
                    @error('location_id')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="unit">Satuan</label>
                    <input id="unit" type="text" name="unit" value="{{ old('unit', $item->unit ?? '') }}" placeholder="Pcs, Rim, Unit" required>
                    @error('unit')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="min_stock">Stok minimum</label>
                    <input id="min_stock" type="number" name="min_stock" value="{{ old('min_stock', $item->min_stock ?? 0) }}" min="0" required>
                    @error('min_stock')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="price">Harga satuan (Rp)</label>
                    <input id="price" type="number" name="price" value="{{ old('price', $item->price ?? 0) }}" min="0" step="0.01" required>
                    @error('price')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field full">
                    <label for="description">Deskripsi</label>
                    <textarea id="description" name="description">{{ old('description', $item->description ?? '') }}</textarea>
                    @error('description')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="checkbox-field">
                <input id="is_active" type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active ?? true))>
                <label for="is_active">Barang aktif dan dapat diminta</label>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ $item ? route('items.show', $item) : route('items.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
