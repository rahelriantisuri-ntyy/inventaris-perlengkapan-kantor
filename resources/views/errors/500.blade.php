@extends('layouts.guest')

@section('title', 'Terjadi Kesalahan')

@section('content')
    <div class="error-page">
        <span class="error-code">500</span>
        <h1>Terjadi kesalahan</h1>
        <p class="muted">Server tidak dapat memproses permintaan Anda saat ini.</p>
        <a href="{{ url('/') }}" class="btn btn-primary">Kembali ke beranda</a>
    </div>
@endsection
