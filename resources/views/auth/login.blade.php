@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <div class="auth-brand">
        <span class="brand-mark">IK</span>
        <span>Inventaris Kantor</span>
    </div>

    <h1>Masuk ke sistem</h1>
    <p class="muted">Kelola perlengkapan kantor fakultas dengan aman.</p>

    <form method="POST" action="{{ route('login') }}" class="auth-form">
        @csrf

        <div class="form-field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            @error('email')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-field">
            <label for="password">Kata sandi</label>
            <input id="password" type="password" name="password" required autocomplete="current-password">
            @error('password')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary btn-block">Masuk</button>
    </form>

    <div class="demo-accounts">
        <strong>Akun uji</strong>
        <p>Admin: admin@inventaris.test / password</p>
        <p>Petugas: petugas@inventaris.test / password</p>
    </div>
@endsection
