@extends('layouts.app')

@section('title', 'Nusacart - Portal Toko Online Tim 6')
@section('subtitle', 'Portal Terpadu — Kelompok 6 Toko Online')

@section('content')
    @if (session('pesan'))
        <div class="alert-success">{{ session('pesan') }}</div>
    @endif

    @if (session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    <section class="hero">
        <h1>Portal Aplikasi Toko Online Nusacart (Tim 6)</h1>
        <p>Navigasi terpusat untuk seluruh modul yang terintegrasi di branch <code>main</code> dengan tampilan seragam.</p>
    </section>

    <section class="module-grid">
        <div class="module-card">
            <div>
                <h3>Profil &amp; Alamat Pelanggan</h3>
                <p>Modul Claudia: halaman profil akun pelanggan serta pengelolaan alamat pengiriman (Tambah, Edit, Hapus).</p>
            </div>
            <div class="module-actions">
                <a href="{{ route('profil.index') }}" class="btn">Profil Pelanggan</a>
                <a href="{{ route('alamat.index') }}" class="btn btn-outline">Kelola Alamat</a>
            </div>
        </div>

        <div class="module-card">
            <div>
                <h3>Modul RBAC &amp; Users API</h3>
                <p>Modul Claudia: kontrol akses berbasis peran (Admin &amp; Staff) dan endpoint REST API <code>/api/users</code>.</p>
            </div>
            <div class="module-actions">
                <a href="{{ route('login.admin') }}" class="btn btn-navy">Masuk sebagai Admin</a>
                <a href="{{ route('login.staff') }}" class="btn btn-outline">Masuk sebagai Staff</a>
                <a href="{{ url('/api/users') }}" target="_blank" class="btn btn-outline">GET /api/users</a>
            </div>
        </div>

        <div class="module-card">
            <div>
                <h3>Merek, Produk &amp; Varian</h3>
                <p>Modul Rio: CRUD Merek, Produk, Varian serta endpoint REST API <code>/api/merek</code>.</p>
            </div>
            <div class="module-actions">
                <a href="{{ route('merek.index') }}" class="btn">Kelola Merek</a>
                <a href="{{ route('produk.index') }}" class="btn btn-navy">Kelola Produk</a>
                <a href="{{ route('varian.index') }}" class="btn btn-outline">Kelola Varian</a>
                <a href="{{ url('/api/merek') }}" target="_blank" class="btn btn-outline">GET /api/merek</a>
            </div>
        </div>

        <div class="module-card">
            <div>
                <h3>Modul Ekspedisi Kirim</h3>
                <p>Modul Teuku: CRUD data kurir, jenis layanan (Reguler/Express), zonasi pengiriman, dan status.</p>
            </div>
            <div class="module-actions">
                <a href="{{ route('pengiriman.index') }}" class="btn">Daftar Ekspedisi</a>
                <a href="{{ route('pengiriman.create') }}" class="btn btn-outline">+ Tambah Ekspedisi</a>
            </div>
        </div>

        <div class="module-card">
            <div>
                <h3>Modul Voucher &amp; Promo</h3>
                <p>Modul Rahma: CRUD master kode voucher, jenis diskon (Persen/Nominal), dan syarat minimal belanja.</p>
            </div>
            <div class="module-actions">
                <a href="{{ route('voucher.index') }}" class="btn">Kelola Voucher &amp; Promo</a>
                <a href="{{ route('voucher.create') }}" class="btn btn-outline">+ Tambah Voucher Baru</a>
            </div>
        </div>
    </section>
@endsection
