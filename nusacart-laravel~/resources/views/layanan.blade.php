
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Ekspedisi - nusacart</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header>
        <div class="logo">nusacart</div>
        <nav>
            <a href="/">Data Ekspedisi</a>
            <a href="{{ route('pengiriman.create') }}">Tambah Ekspedisi</a>
        </nav>
    </header>

    <main class="container">
        <section class="hero form-card">
            <h1>Tambah Ekspedisi</h1>
            <p>Masukkan data kurir, layanan pengiriman, dan zonasi.</p>
        </section>

        <section class="card form-card">
            @if (session('pesan'))
                <p>{{ session('pesan') }}</p>
            @endif

            @if ($errors->any())
                <p>Data belum valid. Periksa kembali input lu.</p>
            @endif

            <form method="POST" action="{{ route('pengiriman.store') }}">
                @csrf

                <div class="form-group">
                    <label for="kurir">Nama Kurir</label>
                    <input type="text" id="kurir" name="kurir"
                        placeholder="Contoh: JNE" value="{{ old('kurir') }}" required>
                </div>

                <div class="form-group">
                    <label for="layanan">Jenis Layanan</label>
                    <select id="layanan" name="layanan" required>
                        <option value="">-- Pilih layanan --</option>
                        <option value="reguler" {{ old('layanan') == 'reguler' ? 'selected' : '' }}>Reguler</option>
                        <option value="express" {{ old('layanan') == 'express' ? 'selected' : '' }}>Express</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="zona">Zonasi Pengiriman</label>
                    <select id="zona" name="zona" required>
                        <option value="">-- Pilih zona --</option>
                        <option value="jabodetabek">Jabodetabek</option>
                        <option value="jawa-barat">Jawa Barat</option>
                        <option value="jawa-tengah">Jawa Tengah</option>
                        <option value="jawa-timur">Jawa Timur</option>
                        <option value="nasional">Nasional</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="">-- Pilih status --</option>
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>

                <button class="btn" type="submit">Simpan Data</button>
                <a class="btn" href="/">Kembali</a>
            </form>
        </section>
    </main>

    <footer>
        <p>Nama: Teuku Musyaffa Athallah Saddam</p>
        <p>NIM: 1020200500252 | Kelas: SI4907</p>
        <p>Modul: C — Modul Ekspedisi Kirim</p>
    </footer>
</body>
</html>
