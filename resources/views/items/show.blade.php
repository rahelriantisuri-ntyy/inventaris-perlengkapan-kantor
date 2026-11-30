@extends('layouts.app')

@section('title', $item->name)

@section('content')
    <div class="page-header">
        <div>
            <h1>{{ $item->name }}</h1>
            <p class="muted">Kode {{ $item->code }} &middot; {{ $item->category->name }}</p>
        </div>
        <div class="actions">
            <a href="{{ route('stock-movements.create', ['item_id' => $item->id]) }}" class="btn btn-primary">Catat Mutasi</a>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('items.edit', $item) }}" class="btn btn-secondary">Ubah Barang</a>
            @endif
            <a href="{{ route('items.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>

    @if ($item->isLowStock())
        <div class="alert alert-danger">Stok saat ini {{ $item->stock }} {{ $item->unit }}, di bawah atau sama dengan batas minimum {{ $item->min_stock }} {{ $item->unit }}.</div>
    @endif

    <div class="card">
        <h2 class="card-title">Informasi Barang</h2>
        <div class="form-grid">
            <div class="form-field">
                <label>Kategori</label>
                <p>{{ $item->category->name }}</p>
            </div>
            <div class="form-field">
                <label>Lokasi</label>
                <p>{{ $item->location->name }} &middot; {{ $item->location->building }}</p>
            </div>
            <div class="form-field">
                <label>Stok saat ini</label>
                <p class="{{ $item->isLowStock() ? 'text-danger' : '' }}">{{ $item->stock }} {{ $item->unit }}</p>
            </div>
            <div class="form-field">
                <label>Stok minimum</label>
                <p>{{ $item->min_stock }} {{ $item->unit }}</p>
            </div>
            <div class="form-field">
                <label>Harga satuan</label>
                <p>Rp {{ number_format((float) $item->price, 0, ',', '.') }}</p>
            </div>
            <div class="form-field">
                <label>Status</label>
                <p>{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</p>
            </div>
            <div class="form-field full">
                <label>Deskripsi</label>
                <p>{{ $item->description ?? '-' }}</p>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="page-header">
            <h2 class="card-title">Riwayat Mutasi</h2>
            <span class="muted">Stok hanya berubah melalui mutasi.</span>
        </div>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Stok</th>
                        <th>Petugas</th>
                        <th>Pemasok</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($movements as $movement)
                        <tr>
                            <td>{{ $movement->moved_at->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge {{ $movement->type === 'in' ? 'badge-success' : 'badge-warning' }}">
                                    {{ $movement->type === 'in' ? 'Masuk' : 'Keluar' }}
                                </span>
                            </td>
                            <td>{{ $movement->quantity }} {{ $item->unit }}</td>
                            <td>{{ $movement->stock_before }} &rarr; {{ $movement->stock_after }}</td>
                            <td>{{ $movement->user->name }}</td>
                            <td>{{ $movement->supplier->name ?? '-' }}</td>
                            <td>{{ $movement->note ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">Belum ada mutasi stok untuk barang ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $movements->links('pagination::simple') }}
    </div>
@endsection
