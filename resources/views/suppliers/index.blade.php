@extends('layouts.app')

@section('title', 'Pemasok')

@section('content')
    <div class="page-header">
        <div>
            <h1>Pemasok</h1>
            <p class="muted">Daftar pemasok pengadaan perlengkapan kantor.</p>
        </div>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('suppliers.create') }}" class="btn btn-primary">Tambah Pemasok</a>
        @endif
    </div>

    <div class="card">
        <form method="GET" action="{{ route('suppliers.index') }}" class="filters">
            <div class="form-field">
                <label for="q">Cari</label>
                <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Nama pemasok atau kontak">
            </div>
            <button type="submit" class="btn btn-secondary">Cari</button>
        </form>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Kontak</th>
                        <th>Telepon</th>
                        <th>Email</th>
                        <th>Mutasi</th>
                        @if (auth()->user()->isAdmin())
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($suppliers as $supplier)
                        <tr>
                            <td>{{ $supplier->name }}</td>
                            <td>{{ $supplier->contact_person ?? '-' }}</td>
                            <td>{{ $supplier->phone ?? '-' }}</td>
                            <td>{{ $supplier->email ?? '-' }}</td>
                            <td>{{ $supplier->stock_movements_count }}</td>
                            @if (auth()->user()->isAdmin())
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-secondary btn-sm">Ubah</a>
                                        <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}" class="inline-form" onsubmit="return confirm('Hapus pemasok ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->isAdmin() ? 6 : 5 }}" class="empty-state">Belum ada pemasok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $suppliers->links('pagination::simple') }}
    </div>
@endsection
