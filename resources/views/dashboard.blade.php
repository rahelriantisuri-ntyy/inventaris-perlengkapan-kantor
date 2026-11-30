@extends('layouts.app')

@section('title', 'Dasbor')

@section('content')
    <div class="page-header">
        <div>
            <h1>Dasbor</h1>
            <p class="muted">Ringkasan inventaris perlengkapan kantor fakultas.</p>
        </div>
        <a href="{{ route('stock-movements.create') }}" class="btn btn-primary">Catat Mutasi Stok</a>
    </div>

    <div class="grid-stats">
        <div class="stat-card">
            <div class="label">Jenis Barang</div>
            <div class="value">{{ $stats['items'] }}</div>
            <div class="hint">Barang terdaftar</div>
        </div>
        <div class="stat-card">
            <div class="label">Stok Menipis</div>
            <div class="value {{ $stats['low_stock'] > 0 ? 'text-danger' : '' }}">{{ $stats['low_stock'] }}</div>
            <div class="hint">Stok di bawah batas minimum</div>
        </div>
        <div class="stat-card">
            <div class="label">Permintaan Menunggu</div>
            <div class="value">{{ $stats['pending_requests'] }}</div>
            <div class="hint">Belum diproses admin</div>
        </div>
        <div class="stat-card">
            <div class="label">Nilai Inventaris</div>
            <div class="value">Rp {{ number_format($stats['inventory_value'], 0, ',', '.') }}</div>
            <div class="hint">Total stok x harga</div>
        </div>
    </div>

    <div class="card">
        <div class="page-header">
            <h2 class="card-title">Stok Menipis</h2>
            <a href="{{ route('items.index', ['low_stock' => 1]) }}" class="btn btn-secondary btn-sm">Lihat semua</a>
        </div>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Stok</th>
                        <th>Minimum</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($lowStockItems as $item)
                        <tr>
                            <td><a href="{{ route('items.show', $item) }}">{{ $item->name }}</a><br><span class="muted">{{ $item->code }}</span></td>
                            <td>{{ $item->category->name }}</td>
                            <td>{{ $item->location->name }}</td>
                            <td class="text-danger">{{ $item->stock }} {{ $item->unit }}</td>
                            <td>{{ $item->min_stock }} {{ $item->unit }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">Tidak ada barang dengan stok menipis.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="page-header">
            <h2 class="card-title">Mutasi Terbaru</h2>
            <a href="{{ route('stock-movements.index') }}" class="btn btn-secondary btn-sm">Lihat semua</a>
        </div>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Barang</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Stok</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentMovements as $movement)
                        <tr>
                            <td>{{ $movement->moved_at->format('d/m/Y') }}</td>
                            <td>{{ $movement->item->name }}</td>
                            <td>
                                <span class="badge {{ $movement->type === 'in' ? 'badge-success' : 'badge-warning' }}">
                                    {{ $movement->type === 'in' ? 'Masuk' : 'Keluar' }}
                                </span>
                            </td>
                            <td>{{ $movement->quantity }} {{ $movement->item->unit }}</td>
                            <td>{{ $movement->stock_before }} &rarr; {{ $movement->stock_after }}</td>
                            <td>{{ $movement->user->name }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">Belum ada mutasi stok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="page-header">
            <h2 class="card-title">Permintaan Menunggu Persetujuan</h2>
            <a href="{{ route('item-requests.index') }}" class="btn btn-secondary btn-sm">Lihat semua</a>
        </div>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Diajukan</th>
                        <th>Pemohon</th>
                        <th>Lokasi Tujuan</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pendingRequests as $itemRequest)
                        <tr>
                            <td>{{ $itemRequest->created_at->format('d/m/Y') }}</td>
                            <td>{{ $itemRequest->requester->name }}</td>
                            <td>{{ $itemRequest->location->name }}</td>
                            <td><span class="badge badge-warning">Menunggu</span></td>
                            <td><a href="{{ route('item-requests.show', $itemRequest) }}" class="btn btn-secondary btn-sm">Detail</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">Tidak ada permintaan yang menunggu.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
