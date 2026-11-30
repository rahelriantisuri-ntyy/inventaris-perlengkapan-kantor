@extends('layouts.app')

@section('title', 'Permintaan #'.$itemRequest->id)

@section('content')
    <div class="page-header">
        <div>
            <h1>Permintaan #{{ $itemRequest->id }}</h1>
            <p class="muted">Diajukan {{ $itemRequest->created_at->format('d/m/Y H:i') }} oleh {{ $itemRequest->requester->name }}.</p>
        </div>
        <div class="actions">
            @if ($itemRequest->status === 'approved')
                <span class="badge badge-success">Disetujui</span>
            @elseif ($itemRequest->status === 'rejected')
                <span class="badge badge-danger">Ditolak</span>
            @else
                <span class="badge badge-warning">Menunggu</span>
            @endif
            <a href="{{ route('item-requests.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="card">
        <div class="form-grid">
            <div class="form-field">
                <label>Lokasi tujuan</label>
                <p>{{ $itemRequest->location->name }} &middot; {{ $itemRequest->location->building }}</p>
            </div>
            <div class="form-field">
                <label>Pemohon</label>
                <p>{{ $itemRequest->requester->name }} ({{ ucfirst($itemRequest->requester->role) }})</p>
            </div>
            <div class="form-field full">
                <label>Catatan</label>
                <p>{{ $itemRequest->note ?? '-' }}</p>
            </div>
        </div>
    </div>

    <div class="card">
        <h2 class="card-title">Barang yang Diminta</h2>
        <ul class="detail-list">
            @foreach ($itemRequest->details as $detail)
                <li>
                    <span>
                        <a href="{{ route('items.show', $detail->item) }}">{{ $detail->item->name }}</a>
                        <span class="muted">({{ $detail->item->code }})</span>
                    </span>
                    <strong>{{ $detail->quantity }} {{ $detail->item->unit }}</strong>
                </li>
            @endforeach
        </ul>
    </div>

    @if ($itemRequest->status === 'approved')
        <div class="card">
            <h2 class="card-title">Persetujuan</h2>
            <p class="muted">Disetujui oleh {{ $itemRequest->approvedBy->name ?? '-' }} pada {{ $itemRequest->approved_at?->format('d/m/Y H:i') }}. Stok barang sudah dikurangi melalui mutasi keluar.</p>
        </div>
    @elseif ($itemRequest->status === 'rejected')
        <div class="card">
            <h2 class="card-title">Penolakan</h2>
            <p class="muted">Ditolak oleh {{ $itemRequest->approvedBy->name ?? '-' }} pada {{ $itemRequest->approved_at?->format('d/m/Y H:i') }}.</p>
            <p>{{ $itemRequest->rejection_reason }}</p>
        </div>
    @elseif (auth()->user()->isAdmin())
        <div class="card">
            <h2 class="card-title">Keputusan Admin</h2>

            <div class="actions">
                <form method="POST" action="{{ route('item-requests.approve', $itemRequest) }}" onsubmit="return confirm('Setujui permintaan ini? Stok barang akan dikurangi.')">
                    @csrf
                    <button type="submit" class="btn btn-primary">Setujui dan Kurangi Stok</button>
                </form>
            </div>

            <hr>

            <form method="POST" action="{{ route('item-requests.reject', $itemRequest) }}">
                @csrf
                <div class="form-field">
                    <label for="rejection_reason">Alasan penolakan</label>
                    <textarea id="rejection_reason" name="rejection_reason" required>{{ old('rejection_reason') }}</textarea>
                    @error('rejection_reason')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" class="btn btn-danger">Tolak Permintaan</button>
            </form>
        </div>
    @else
        <div class="alert alert-success">Permintaan sedang menunggu persetujuan admin.</div>
    @endif
@endsection
