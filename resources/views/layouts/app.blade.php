<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Nusacart - Tim 6 Toko Online')</title>
    <link rel="stylesheet" href="{{ asset('css/nusacart.css') }}">
</head>
<body>
    <header>
        <div class="brand-wrap">
            <a href="{{ route('home') }}" class="logo">nusacart</a>
            <span class="brand-subtitle">@yield('subtitle', 'SI4907 — Kelompok 6 Toko Online')</span>
        </div>

        <nav>
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('profil.index') }}" class="{{ request()->routeIs('profil.*') ? 'active' : '' }}">Profil</a>
            <a href="{{ route('alamat.index') }}" class="{{ request()->routeIs('alamat.*') ? 'active' : '' }}">Alamat</a>
            <a href="{{ route('modul.index') }}" class="{{ request()->routeIs('modul.*') ? 'active' : '' }}">Modul RBAC</a>
            <a href="{{ route('merek.index') }}" class="{{ request()->routeIs('merek.*') ? 'active' : '' }}">Merek</a>
            <a href="{{ route('produk.index') }}" class="{{ request()->routeIs('produk.*') ? 'active' : '' }}">Produk</a>
            <a href="{{ route('varian.index') }}" class="{{ request()->routeIs('varian.*') ? 'active' : '' }}">Varian</a>
            <a href="{{ route('voucher.index') }}" class="{{ request()->routeIs('voucher.*') ? 'active' : '' }}">Voucher</a>
            <a href="{{ route('pengiriman.index') }}" class="{{ request()->routeIs('pengiriman.*') ? 'active' : '' }}">Ekspedisi</a>
        </nav>

        <div class="nav-auth">
            @auth
                <span class="nav-user-pill">
                    {{ auth()->user()->name }} (<strong>{{ auth()->user()->role }}</strong>)
                </span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-nav-auth">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-nav-auth">Login</a>
            @endauth
        </div>
    </header>

    <main class="container">
        @yield('content')
    </main>

    <footer>
        @hasSection('footer')
            @yield('footer')
        @else
            <p><strong>Nusacart — Aplikasi Toko Online Kelompok 6</strong></p>
            <p>Kelas SI4907 | Studi Kasus 06: E-Commerce</p>
        @endif
    </footer>
</body>
</html>
