@extends('layouts.app')

@section('title', 'Barang')

@section('content')
    <div class="page-header">
        <div>
            <h1>Barang</h1>
            <p class="muted">Daftar perlengkapan kantor beserta stok dan lokasinya.</p>
        </div>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('items.create') }}" class="btn btn-primary">Tambah Barang</a>
        @endif
    </div>

    <div class="card">
        <form method="GET" action="{{ route('items.index') }}" class="filters">
            <div class="form-field">
                <label for="q">Cari</label>
                <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Nama atau kode barang">
            </div>
            <div class="form-field">
                <label for="category_id">Kategori</label>
                <select id="category_id" name="category_id">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-field">
                <label for="location_id">Lokasi</label>
                <select id="location_id" name="location_id">
                    <option value="">Semua lokasi</option>
                    @foreach ($locations as $location)
                        <option value="{{ $location->id }}" @selected(request('location_id') == $location->id)>{{ $location->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="checkbox-field">
                <input id="low_stock" type="checkbox" name="low_stock" value="1" @checked(request()->boolean('low_stock'))>
                <label for="low_stock">Hanya stok menipis</label>
            </div>
            <button type="submit" class="btn btn-secondary">Terapkan</button>
            <button type="button" class="btn btn-primary" data-api-load>Muat via API</button>
        </form>

        <p class="api-status" data-api-status role="status" aria-live="polite"></p>

        <div class="table-wrap">
            <table class="table" data-items-table
                   data-api-url="{{ url('/api/items') }}"
                   data-show-base="{{ url('/items') }}"
                   data-is-admin="{{ auth()->user()->isAdmin() ? '1' : '0' }}">
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Stok</th>
                        <th>Minimum</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody data-items-body>
                    @forelse ($items as $item)
                        <tr>
                            <td>
                                <a href="{{ route('items.show', $item) }}">{{ $item->name }}</a><br>
                                <span class="muted">{{ $item->code }}</span>
                            </td>
                            <td>{{ $item->category->name }}</td>
                            <td>{{ $item->location->name }}</td>
                            <td>
                                <span class="badge {{ $item->isLowStock() ? 'badge-danger' : 'badge-success' }}">
                                    {{ $item->stock }} {{ $item->unit }}
                                </span>
                            </td>
                            <td>{{ $item->min_stock }} {{ $item->unit }}</td>
                            <td class="money">Rp {{ number_format((float) $item->price, 0, ',', '.') }}</td>
                            <td>{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('items.show', $item) }}" class="btn btn-secondary btn-sm">Detail</a>
                                    @if (auth()->user()->isAdmin())
                                        <a href="{{ route('items.edit', $item) }}" class="btn btn-secondary btn-sm">Ubah</a>
                                        <form method="POST" action="{{ route('items.destroy', $item) }}" class="inline-form" onsubmit="return confirm('Hapus barang ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-state">Tidak ada barang yang sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div data-items-pagination>
            {{ $items->links('pagination::simple') }}
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/items-api.js') }}" defer></script>
@endpush
