@extends('layouts.app')

@section('title', 'Mutasi Stok')

@section('content')
    <div class="page-header">
        <div>
            <h1>Mutasi Stok</h1>
            <p class="muted">Catatan barang masuk dan keluar. Riwayat mutasi tidak dapat diubah.</p>
        </div>
        <a href="{{ route('stock-movements.create') }}" class="btn btn-primary">Catat Mutasi</a>
    </div>

    <div class="card">
        <form method="GET" action="{{ route('stock-movements.index') }}" class="filters">
            <div class="form-field">
                <label for="item_id">Barang</label>
                <select id="item_id" name="item_id">
                    <option value="">Semua barang</option>
                    @foreach ($items as $item)
                        <option value="{{ $item->id }}" @selected(request('item_id') == $item->id)>{{ $item->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-field">
                <label for="type">Jenis</label>
                <select id="type" name="type">
                    <option value="">Semua jenis</option>
                    <option value="in" @selected(request('type') === 'in')>Masuk</option>
                    <option value="out" @selected(request('type') === 'out')>Keluar</option>
                </select>
            </div>
            <button type="submit" class="btn btn-secondary">Terapkan</button>
        </form>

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
                        <th>Pemasok</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($movements as $movement)
                        <tr>
                            <td>{{ $movement->moved_at->format('d/m/Y') }}</td>
                            <td><a href="{{ route('items.show', $movement->item) }}">{{ $movement->item->name }}</a></td>
                            <td>
                                <span class="badge {{ $movement->type === 'in' ? 'badge-success' : 'badge-warning' }}">
                                    {{ $movement->type === 'in' ? 'Masuk' : 'Keluar' }}
                                </span>
                            </td>
                            <td>{{ $movement->quantity }} {{ $movement->item->unit }}</td>
                            <td>{{ $movement->stock_before }} &rarr; {{ $movement->stock_after }}</td>
                            <td>{{ $movement->user->name }}</td>
                            <td>{{ $movement->supplier->name ?? '-' }}</td>
                            <td>{{ $movement->note ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-state">Belum ada mutasi yang sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $movements->links('pagination::simple') }}
    </div>
@endsection
