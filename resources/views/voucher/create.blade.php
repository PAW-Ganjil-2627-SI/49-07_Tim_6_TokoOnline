<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nusacart - Form Tambah Voucher</title>
    <link rel="stylesheet" href="{{ asset('css/voucher.css') }}">
</head>
<body>

    <header>
        <h1>Nusacart</h1>
        <nav>
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('voucher.index') }}">Daftar Voucher</a>
            <a href="{{ route('voucher.create') }}" class="active">Tambah Voucher</a>
        </nav>
    </header>

    <div class="container">
        <div class="card">
            <h2>Form Input Voucher Baru</h2>

            @if ($errors->any())
                <div style="background:#fff1f0;color:#a12622;padding:12px 16px;border-radius:8px;margin-bottom:16px;">
                    <ul style="margin-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('voucher.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="kode_voucher">Kode Voucher</label>
                    <input type="text" id="kode_voucher" name="kode_voucher" placeholder="Masukkan kode voucher" value="{{ old('kode_voucher') }}" required>
                </div>

                <div class="form-group">
                    <label for="jenis_diskon">Jenis Diskon</label>
                    <select id="jenis_diskon" name="jenis_diskon" required>
                        <option value="">-- Pilih Jenis Diskon --</option>
                        <option value="persen" {{ old('jenis_diskon') === 'persen' ? 'selected' : '' }}>Persen (%)</option>
                        <option value="nominal" {{ old('jenis_diskon') === 'nominal' ? 'selected' : '' }}>Nominal (Rp)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="nilai_diskon">Nilai Diskon</label>
                    <input type="number" step="any" id="nilai_diskon" name="nilai_diskon" placeholder="Contoh: 10 atau 50000" value="{{ old('nilai_diskon') }}" required>
                </div>

                <div class="form-group">
                    <label for="syarat_min_belanja">Syarat Minimal Belanja (Rp)</label>
                    <input type="number" step="any" id="syarat_min_belanja" name="syarat_min_belanja" placeholder="Contoh: 100000" value="{{ old('syarat_min_belanja') }}" required>
                </div>

                <button type="submit" class="btn">Simpan Voucher</button>
                <a href="{{ route('voucher.index') }}" class="btn" style="background-color: #101d3d; color: white; margin-left: 8px;">Batal</a>
            </form>
        </div>
    </div>

    <footer>
        <p><strong>Identitas Mahasiswa</strong></p>
        <p>Nama: Rahmadina Najwa Hasibuan | NIM: 102022500366</p>
        <p>Kelas: SI4907 | Kelompok: 6</p>
        <p>Modul: Individu D - Modul Voucher &amp; Promo</p>
    </footer>

</body>
</html>
