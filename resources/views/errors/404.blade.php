@extends('layouts.guest')

@section('title', 'Halaman Tidak Ditemukan')

@section('content')
    <div class="error-page">
        <span class="error-code">404</span>
        <h1>Halaman tidak ditemukan</h1>
        <p class="muted">Data atau alamat yang Anda tuju tidak tersedia.</p>
        <a href="{{ url('/') }}" class="btn btn-primary">Kembali ke beranda</a>
    </div>
@endsection
