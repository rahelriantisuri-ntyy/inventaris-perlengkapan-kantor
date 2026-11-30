@extends('layouts.app')

@section('title', $supplier ? 'Ubah Pemasok' : 'Tambah Pemasok')

@section('content')
    <div class="page-header">
        <div>
            <h1>{{ $supplier ? 'Ubah Pemasok' : 'Tambah Pemasok' }}</h1>
            <p class="muted">Isi data pemasok dengan lengkap.</p>
        </div>
        <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card">
        <form method="POST" action="{{ $supplier ? route('suppliers.update', $supplier) : route('suppliers.store') }}">
            @csrf
            @if ($supplier)
                @method('PUT')
            @endif

            <div class="form-grid">
                <div class="form-field">
                    <label for="name">Nama pemasok</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $supplier->name ?? '') }}" required>
                    @error('name')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="contact_person">Nama kontak</label>
                    <input id="contact_person" type="text" name="contact_person" value="{{ old('contact_person', $supplier->contact_person ?? '') }}">
                    @error('contact_person')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="phone">Telepon</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone', $supplier->phone ?? '') }}">
                    @error('phone')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $supplier->email ?? '') }}">
                    @error('email')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field full">
                    <label for="address">Alamat</label>
                    <textarea id="address" name="address">{{ old('address', $supplier->address ?? '') }}</textarea>
                    @error('address')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
