<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nusacart - Profil Pelanggan</title>
    <link rel="stylesheet" href="{{ asset('css/pelanggan.css') }}">
</head>
<body>
    <header>
        <div>
            <h1>Nusacart</h1>
            <p>Profil Pelanggan</p>
        </div>
        <nav class="top-nav">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('profil.index') }}">Profil Pelanggan</a>
            <a href="{{ route('alamat.index') }}">Kelola Alamat</a>
            <a href="{{ route('modul.index') }}">Modul RBAC</a>
            <a href="{{ route('produk.index') }}">Produk</a>
            <a href="{{ route('voucher.index') }}">Voucher</a>
            <a href="{{ route('pengiriman.index') }}">Ekspedisi Kirim</a>
        </nav>
    </header>

    <main class="container">
        <section class="profile">
            <h2>Akun Pembeli</h2>
            <p><strong>Username:</strong> {{ $user->username ?? $user->name ?? '-' }}</p>
            <p><strong>Email:</strong> {{ $user->email ?? '-' }}</p>
            <p><strong>Status Akun:</strong> {{ $user->status_akun ?? 'Aktif' }}</p>
        </section>

        <section class="profile">
            <h2>Profil Pengguna</h2>
            <p><strong>Nama:</strong> {{ $user->nama_lengkap ?? $user->name ?? '-' }}</p>
            <p><strong>No. HP:</strong> {{ $user->no_hp ?? '-' }}</p>
            <p><strong>Kelas:</strong> {{ $user->kelas ?? 'SI4907' }}</p>

            <a href="{{ route('alamat.index') }}" class="button">Lihat Alamat Pengiriman</a>
        </section>
    </main>

    <footer>
        <p>Nama: {{ $user->nama_lengkap ?? 'Claudia Azzahra' }}</p>
        <p>NIM: 102022500051</p>
        <p>Kelas: {{ $user->kelas ?? 'SI4907' }}</p>
        <p>Modul: Pelanggan &amp; Alamat</p>
    </footer>
</body>
</html>
