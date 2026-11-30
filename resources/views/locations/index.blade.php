@extends('layouts.app')

@section('title', 'Lokasi')

@section('content')
    <div class="page-header">
        <div>
            <h1>Lokasi</h1>
            <p class="muted">Daftar ruang penyimpanan dan penggunaan perlengkapan.</p>
        </div>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('locations.create') }}" class="btn btn-primary">Tambah Lokasi</a>
        @endif
    </div>

    <div class="card">
        <form method="GET" action="{{ route('locations.index') }}" class="filters">
            <div class="form-field">
                <label for="q">Cari</label>
                <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Nama, kode, atau gedung">
            </div>
            <button type="submit" class="btn btn-secondary">Cari</button>
        </form>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Gedung</th>
                        <th>Lantai</th>
                        <th>Jumlah Barang</th>
                        @if (auth()->user()->isAdmin())
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($locations as $location)
                        <tr>
                            <td>{{ $location->code }}</td>
                            <td>{{ $location->name }}</td>
                            <td>{{ $location->building }}</td>
                            <td>{{ $location->floor ?? '-' }}</td>
                            <td>{{ $location->items_count }}</td>
                            @if (auth()->user()->isAdmin())
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('locations.edit', $location) }}" class="btn btn-secondary btn-sm">Ubah</a>
                                        <form method="POST" action="{{ route('locations.destroy', $location) }}" class="inline-form" onsubmit="return confirm('Hapus lokasi ini?')">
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
                            <td colspan="{{ auth()->user()->isAdmin() ? 6 : 5 }}" class="empty-state">Belum ada lokasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $locations->links('pagination::simple') }}
    </div>
@endsection
