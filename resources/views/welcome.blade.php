<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nusacart - Modul Claudia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">Nusacart — Claudia</a>
        <div class="navbar-nav ms-auto gap-2">
            <a class="nav-link active" href="{{ route('home') }}">Beranda</a>
            <a class="nav-link" href="{{ route('profil.index') }}">Profil Pelanggan</a>
            <a class="nav-link" href="{{ route('alamat.index') }}">Kelola Alamat</a>
            <a class="nav-link" href="{{ route('modul.index') }}">Modul RBAC</a>
            <a class="nav-link" href="{{ url('/api/users') }}" target="_blank">API Users</a>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Profil &amp; Alamat Pelanggan</h5>
                        <p class="card-text text-muted small">Halaman profil pelanggan dan CRUD alamat pengiriman.</p>
                        <a href="{{ route('profil.index') }}" class="btn btn-warning btn-sm fw-bold">Profil Pelanggan</a>
                        <a href="{{ route('alamat.index') }}" class="btn btn-outline-dark btn-sm">Kelola Alamat</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Modul RBAC &amp; Users API</h5>
                        <p class="card-text text-muted small">Autentikasi Admin/Staff dan REST API <code>/api/users</code>.</p>
                        <a href="{{ route('login.admin') }}" class="btn btn-dark btn-sm">Login Admin</a>
                        <a href="{{ route('login.staff') }}" class="btn btn-outline-primary btn-sm">Login Staff</a>
                        <a href="{{ url('/api/users') }}" target="_blank" class="btn btn-outline-secondary btn-sm">GET /api/users</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
