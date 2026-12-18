<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Inventaris Kantor')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a href="{{ route('dashboard') }}" class="brand">
                <span class="brand-mark">IK</span>
                <span>Inventaris Kantor</span>
            </a>

            <nav class="nav-links">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dasbor</a>
                <a href="{{ route('items.index') }}" class="{{ request()->routeIs('items.*') ? 'active' : '' }}">Barang</a>
                <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">Kategori</a>
                <a href="{{ route('locations.index') }}" class="{{ request()->routeIs('locations.*') ? 'active' : '' }}">Lokasi</a>
                <a href="{{ route('suppliers.index') }}" class="{{ request()->routeIs('suppliers.*') ? 'active' : '' }}">Pemasok</a>
                <a href="{{ route('stock-movements.index') }}" class="{{ request()->routeIs('stock-movements.*') ? 'active' : '' }}">Mutasi Stok</a>
                <a href="{{ route('item-requests.index') }}" class="{{ request()->routeIs('item-requests.*') ? 'active' : '' }}">Permintaan</a>
            </nav>

            <div class="user-area">
                <span>{{ auth()->user()->name }}</span>
                <span class="badge {{ auth()->user()->isAdmin() ? 'badge-warning' : '' }}">{{ ucfirst(auth()->user()->role) }}</span>
                <form method="POST" action="{{ route('logout') }}" class="inline-form">
                    @csrf
                    <button type="submit" class="btn btn-sm">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <main class="container">
        @include('partials.flash')

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
