@extends('layouts.app')

@section('title', 'Catat Mutasi Stok')

@section('content')
    <div class="page-header">
        <div>
            <h1>Catat Mutasi Stok</h1>
            <p class="muted">Stok masuk menambah persediaan, stok keluar akan divalidasi terhadap stok tersedia.</p>
        </div>
        <a href="{{ route('stock-movements.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('stock-movements.store') }}">
            @csrf

            <div class="form-grid">
                <div class="form-field">
                    <label for="item_id">Barang</label>
                    <select id="item_id" name="item_id" required>
                        <option value="">Pilih barang</option>
                        @foreach ($items as $item)
                            <option value="{{ $item->id }}" @selected(old('item_id', $selectedItem) == $item->id)>
                                {{ $item->name }} (stok {{ $item->stock }} {{ $item->unit }})
                            </option>
                        @endforeach
                    </select>
                    @error('item_id')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="type">Jenis mutasi</label>
                    <select id="type" name="type" required>
                        <option value="">Pilih jenis</option>
                        <option value="in" @selected(old('type') === 'in')>Masuk</option>
                        <option value="out" @selected(old('type') === 'out')>Keluar</option>
                    </select>
                    @error('type')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="quantity">Jumlah</label>
                    <input id="quantity" type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" required>
                    @error('quantity')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="moved_at">Tanggal mutasi</label>
                    <input id="moved_at" type="datetime-local" name="moved_at" value="{{ old('moved_at', now()->format('Y-m-d\TH:i')) }}">
                    @error('moved_at')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="supplier_id">Pemasok (untuk stok masuk)</label>
                    <select id="supplier_id" name="supplier_id">
                        <option value="">Tanpa pemasok</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" @selected(old('supplier_id') == $supplier->id)>{{ $supplier->name }}</option>
                        @endforeach
                    </select>
                    @error('supplier_id')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="note">Catatan</label>
                    <input id="note" type="text" name="note" value="{{ old('note') }}" maxlength="255">
                    @error('note')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Mutasi</button>
                <a href="{{ route('stock-movements.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
