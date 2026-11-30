@extends('layouts.guest')

@section('title', 'Sesi Kedaluwarsa')

@section('content')
    <div class="error-page">
        <span class="error-code">419</span>
        <h1>Sesi kedaluwarsa</h1>
        <p class="muted">Muat ulang halaman lalu coba kirim formulir kembali.</p>
        <a href="{{ url('/') }}" class="btn btn-primary">Kembali ke beranda</a>
    </div>
@endsection
