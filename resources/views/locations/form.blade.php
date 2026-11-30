@extends('layouts.app')

@section('title', $location ? 'Ubah Lokasi' : 'Tambah Lokasi')

@section('content')
    <div class="page-header">
        <div>
            <h1>{{ $location ? 'Ubah Lokasi' : 'Tambah Lokasi' }}</h1>
            <p class="muted">Isi data ruang atau gedung dengan lengkap.</p>
        </div>
        <a href="{{ route('locations.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card">
        <form method="POST" action="{{ $location ? route('locations.update', $location) : route('locations.store') }}">
            @csrf
            @if ($location)
                @method('PUT')
            @endif

            <div class="form-grid">
                <div class="form-field">
                    <label for="code">Kode lokasi</label>
                    <input id="code" type="text" name="code" value="{{ old('code', $location->code ?? '') }}" required>
                    @error('code')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="name">Nama lokasi</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $location->name ?? '') }}" required>
                    @error('name')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="building">Gedung</label>
                    <input id="building" type="text" name="building" value="{{ old('building', $location->building ?? '') }}" required>
                    @error('building')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="floor">Lantai</label>
                    <input id="floor" type="text" name="floor" value="{{ old('floor', $location->floor ?? '') }}">
                    @error('floor')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field full">
                    <label for="description">Deskripsi</label>
                    <textarea id="description" name="description">{{ old('description', $location->description ?? '') }}</textarea>
                    @error('description')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('locations.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
