@extends('layouts.app')

@section('title', 'Kategori')

@section('content')
    <div class="page-header">
        <div>
            <h1>Kategori</h1>
            <p class="muted">Kelompokkan perlengkapan kantor berdasarkan jenisnya.</p>
        </div>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('categories.create') }}" class="btn btn-primary">Tambah Kategori</a>
        @endif
    </div>

    <div class="card">
        <form method="GET" action="{{ route('categories.index') }}" class="filters">
            <div class="form-field">
                <label for="q">Cari</label>
                <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Nama atau kode kategori">
            </div>
            <button type="submit" class="btn btn-secondary">Cari</button>
        </form>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Barang</th>
                        @if (auth()->user()->isAdmin())
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>{{ $category->code }}</td>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->description ?? '-' }}</td>
                            <td>{{ $category->items_count }}</td>
                            @if (auth()->user()->isAdmin())
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('categories.edit', $category) }}" class="btn btn-secondary btn-sm">Ubah</a>
                                        <form method="POST" action="{{ route('categories.destroy', $category) }}" class="inline-form" onsubmit="return confirm('Hapus kategori ini?')">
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
                            <td colspan="{{ auth()->user()->isAdmin() ? 5 : 4 }}" class="empty-state">Belum ada kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $categories->links('pagination::simple') }}
    </div>
@endsection
