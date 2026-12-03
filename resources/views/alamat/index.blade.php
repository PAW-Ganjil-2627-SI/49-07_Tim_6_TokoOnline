<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nusacart - Kelola Alamat (CRUD)</title>
    <link rel="stylesheet" href="{{ asset('css/pelanggan.css') }}">
</head>
<body>
    <header>
        <div>
            <h1>Nusacart</h1>
            <p>Kelola Alamat Pengiriman (CRUD)</p>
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
        @if (session('pesan'))
            <div class="alert-success">{{ session('pesan') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Tambah / Edit Alamat -->
        <section class="profile">
            <h2>{{ $alamatEdit ? 'Edit Alamat' : 'Tambah Alamat Baru' }}</h2>
            <form method="POST" action="{{ $alamatEdit ? route('alamat.update', $alamatEdit->id) : route('alamat.store') }}">
                @csrf
                @if ($alamatEdit)
                    @method('PUT')
                @endif

                <p>
                    <label for="nama">Nama Penerima:</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $alamatEdit->nama ?? '') }}" required>
                </p>
                <p>
                    <label for="alamat">Alamat Lengkap:</label>
                    <textarea id="alamat" name="alamat" required>{{ old('alamat', $alamatEdit->alamat ?? '') }}</textarea>
                </p>
                <p>
                    <label for="telepon">No. Telepon/HP:</label>
                    <input type="text" id="telepon" name="telepon" value="{{ old('telepon', $alamatEdit->telepon ?? '') }}" required>
                </p>
                <div>
                    @if ($alamatEdit)
                        <button type="submit" class="button">Update Alamat</button>
                        <a href="{{ route('alamat.index') }}" class="button button-secondary">Batal</a>
                    @else
                        <button type="submit" class="button">Simpan Alamat</button>
                    @endif
                </div>
            </form>
        </section>

        <!-- Tabel Menampilkan & Mengelola Daftar Alamat -->
        <section class="profile">
            <h2>Daftar Alamat Tersimpan</h2>
            <table class="alamat-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Penerima</th>
                        <th>Alamat</th>
                        <th>No. Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarAlamat as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->alamat }}</td>
                            <td>{{ $item->telepon }}</td>
                            <td>
                                <a href="{{ route('alamat.index', ['edit' => $item->id]) }}" class="btn-link-edit">Edit</a>
                                <form action="{{ route('alamat.destroy', $item->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus alamat ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-link-delete">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center;">Belum ada alamat tersimpan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <br>
            <a href="{{ route('profil.index') }}" class="button">&larr; Kembali ke Profil</a>
        </section>
    </main>

    <footer>
        <p>NIM: 102022500051</p>
        <p>Modul: Pelanggan &amp; Alamat (CRUD)</p>
    </footer>
</body>
</html>
