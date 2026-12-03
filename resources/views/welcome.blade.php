<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nusacart - Tim 6 Toko Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">Nusacart — Tim 6</a>
        <div class="navbar-nav ms-auto gap-2">
            <a class="nav-link active" href="{{ route('home') }}">Beranda</a>
            <a class="nav-link" href="{{ route('profil.index') }}">Profil Pelanggan</a>
            <a class="nav-link" href="{{ route('alamat.index') }}">Kelola Alamat</a>
            <a class="nav-link" href="{{ route('modul.index') }}">Modul RBAC</a>
            <a class="nav-link" href="{{ route('pengiriman.index') }}">Ekspedisi Kirim</a>
            <a class="nav-link" href="{{ url('/api/users') }}" target="_blank">API Users</a>
            <a class="nav-link" href="{{ url('/api/merek') }}" target="_blank">API Merek</a>
        </div>
    </nav>

    <div class="container py-5">
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="p-4 bg-white rounded-3 shadow-sm mb-4 border-start border-4 border-warning">
            <h1 class="h3 fw-bold mb-2">Portal Aplikasi Toko Online Nusacart (Tim 6)</h1>
            <p class="text-muted mb-0">Navigasi terpusat untuk seluruh modul yang terintegrasi di branch <code>main</code>.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-3">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">Profil &amp; Alamat Pelanggan</h5>
                        <p class="card-text text-muted small flex-grow-1">
                            Halaman profil akun pelanggan dan CRUD alamat pengiriman (Tambah, Edit, Hapus).
                        </p>
                        <div class="d-grid gap-2">
                            <a href="{{ route('profil.index') }}" class="btn btn-warning btn-sm fw-bold">Profil Pelanggan</a>
                            <a href="{{ route('alamat.index') }}" class="btn btn-outline-dark btn-sm">Kelola Alamat</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">Modul RBAC &amp; Users</h5>
                        <p class="card-text text-muted small flex-grow-1">
                            Pengelolaan akses berbasis peran (Admin &amp; Staff) pada halaman modul pembelajaran serta REST API <code>/api/users</code>.
                        </p>
                        <div class="d-grid gap-2">
                            <a href="{{ route('login.admin') }}" class="btn btn-dark btn-sm">Masuk sebagai Admin</a>
                            <a href="{{ route('login.staff') }}" class="btn btn-outline-primary btn-sm">Masuk sebagai Staff</a>
                            <a href="{{ url('/api/users') }}" target="_blank" class="btn btn-outline-secondary btn-sm">GET /api/users</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">Modul Ekspedisi Kirim</h5>
                        <p class="card-text text-muted small flex-grow-1">
                            CRUD data kurir, jenis layanan (Reguler/Express), zonasi pengiriman, dan status aktif/nonaktif.
                        </p>
                        <div class="d-grid gap-2">
                            <a href="{{ route('pengiriman.index') }}" class="btn btn-primary btn-sm">Buka Daftar Ekspedisi</a>
                            <a href="{{ route('pengiriman.create') }}" class="btn btn-outline-primary btn-sm">+ Tambah Ekspedisi</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">Modul Merek (REST API)</h5>
                        <p class="card-text text-muted small flex-grow-1">
                            Endpoint REST API CRUD master data merek produk pada <code>/api/merek</code>.
                        </p>
                        <div class="d-grid gap-2">
                            <a href="{{ url('/api/merek') }}" target="_blank" class="btn btn-success btn-sm">GET /api/merek</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
