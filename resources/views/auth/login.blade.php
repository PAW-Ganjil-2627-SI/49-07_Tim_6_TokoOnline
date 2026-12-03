<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Nusacart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">Nusacart</a>
        <div class="navbar-nav ms-auto gap-3">
            <a class="nav-link text-white" href="{{ route('home') }}">Beranda</a>
            <a class="nav-link text-white" href="{{ route('profil.index') }}">Profil Pelanggan</a>
            <a class="nav-link text-white" href="{{ route('alamat.index') }}">Kelola Alamat</a>
            <a class="nav-link text-white" href="{{ route('pengiriman.index') }}">Ekspedisi Kirim</a>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4 text-center">
                        <h3 class="mb-2">Masuk ke Modul Pembelajaran</h3>
                        <p class="text-muted mb-4">Silakan login terlebih dahulu menggunakan akun demo RBAC di bawah ini.</p>
                        <div class="d-grid gap-2">
                            <a href="{{ route('login.admin') }}" class="btn btn-dark">Login sebagai Admin</a>
                            <a href="{{ route('login.staff') }}" class="btn btn-outline-primary">Login sebagai Staff</a>
                            <a href="{{ route('home') }}" class="btn btn-link text-secondary mt-2">Kembali ke Beranda</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
