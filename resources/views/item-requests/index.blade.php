@extends('layouts.app')

@section('title', 'Permintaan')

@section('content')
    <div class="page-header">
        <div>
            <h1>Permintaan Barang</h1>
            <p class="muted">Pengajuan perlengkapan untuk suatu lokasi dan persetujuannya oleh admin.</p>
        </div>
        <a href="{{ route('item-requests.create') }}" class="btn btn-primary">Ajukan Permintaan</a>
    </div>

    <div class="card">
        <form method="GET" action="{{ route('item-requests.index') }}" class="filters">
            <div class="form-field">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="">Semua status</option>
                    <option value="pending" @selected(request('status') === 'pending')>Menunggu</option>
                    <option value="approved" @selected(request('status') === 'approved')>Disetujui</option>
                    <option value="rejected" @selected(request('status') === 'rejected')>Ditolak</option>
                </select>
            </div>
            <button type="submit" class="btn btn-secondary">Terapkan</button>
        </form>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tanggal</th>
                        <th>Pemohon</th>
                        <th>Lokasi Tujuan</th>
                        <th>Jumlah Barang</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($itemRequests as $itemRequest)
                        <tr>
                            <td>{{ $itemRequest->id }}</td>
                            <td>{{ $itemRequest->created_at->format('d/m/Y') }}</td>
                            <td>{{ $itemRequest->requester->name }}</td>
                            <td>{{ $itemRequest->location->name }}</td>
                            <td>{{ $itemRequest->details_count }}</td>
                            <td>
                                @if ($itemRequest->status === 'approved')
                                    <span class="badge badge-success">Disetujui</span>
                                @elseif ($itemRequest->status === 'rejected')
                                    <span class="badge badge-danger">Ditolak</span>
                                @else
                                    <span class="badge badge-warning">Menunggu</span>
                                @endif
                            </td>
                            <td><a href="{{ route('item-requests.show', $itemRequest) }}" class="btn btn-secondary btn-sm">Detail</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">Belum ada permintaan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $itemRequests->links('pagination::simple') }}
    </div>
@endsection
