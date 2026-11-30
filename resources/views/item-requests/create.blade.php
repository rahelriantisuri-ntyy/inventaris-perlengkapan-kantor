@extends('layouts.app')

@section('title', 'Ajukan Permintaan')

@section('content')
    <div class="page-header">
        <div>
            <h1>Ajukan Permintaan</h1>
            <p class="muted">Permintaan akan berstatus menunggu sampai disetujui admin.</p>
        </div>
        <a href="{{ route('item-requests.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('item-requests.store') }}">
            @csrf

            <div class="form-grid">
                <div class="form-field">
                    <label for="location_id">Lokasi tujuan</label>
                    <select id="location_id" name="location_id" required>
                        <option value="">Pilih lokasi</option>
                        @foreach ($locations as $location)
                            <option value="{{ $location->id }}" @selected(old('location_id') == $location->id)>{{ $location->name }} - {{ $location->building }}</option>
                        @endforeach
                    </select>
                    @error('location_id')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="note">Catatan</label>
                    <input id="note" type="text" name="note" value="{{ old('note') }}" maxlength="1000">
                    @error('note')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <h2 class="card-title">Daftar Barang</h2>

            <div data-item-rows>
                @php
                    $rows = old('items', [['item_id' => '', 'quantity' => 1]]);
                @endphp
                @foreach ($rows as $index => $row)
                    <div class="item-row">
                        <select name="items[{{ $index }}][item_id]" required>
                            <option value="">Pilih barang</option>
                            @foreach ($items as $item)
                                <option value="{{ $item->id }}" @selected(($row['item_id'] ?? '') == $item->id)>{{ $item->name }} ({{ $item->unit }})</option>
                            @endforeach
                        </select>
                        <input type="number" name="items[{{ $index }}][quantity]" value="{{ $row['quantity'] ?? 1 }}" min="1" required>
                        <button type="button" class="btn btn-secondary btn-sm" data-remove-item>Hapus</button>
                    </div>
                @endforeach
            </div>

            @error('items')
                <p class="error-text">{{ $message }}</p>
            @enderror
            @error('items.*.item_id')
                <p class="error-text">{{ $message }}</p>
            @enderror
            @error('items.*.quantity')
                <p class="error-text">{{ $message }}</p>
            @enderror

            <div class="form-actions">
                <button type="button" class="btn btn-secondary" data-add-item>Tambah Barang</button>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Ajukan Permintaan</button>
                <a href="{{ route('item-requests.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>

        <template id="item-row-template">
            <div class="item-row">
                <select name="items[__INDEX__][item_id]" required>
                    <option value="">Pilih barang</option>
                    @foreach ($items as $item)
                        <option value="{{ $item->id }}">{{ $item->name }} ({{ $item->unit }})</option>
                    @endforeach
                </select>
                <input type="number" name="items[__INDEX__][quantity]" value="1" min="1" required>
                <button type="button" class="btn btn-secondary btn-sm" data-remove-item>Hapus</button>
            </div>
        </template>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/item-request.js') }}" defer></script>
@endpush
