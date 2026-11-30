@extends('layouts.guest')

@section('title', 'Akses Ditolak')

@section('content')
    <div class="error-page">
        <span class="error-code">403</span>
        <h1>Akses ditolak</h1>
        <p class="muted">Anda tidak memiliki izin untuk membuka halaman ini.</p>
        <a href="{{ url('/') }}" class="btn btn-primary">Kembali ke beranda</a>
    </div>
@endsection
