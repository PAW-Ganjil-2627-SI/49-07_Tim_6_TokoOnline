@extends('layouts.app')

@section('title', 'Tambah Ekspedisi - Nusacart')
@section('subtitle', 'Tambah Data Ekspedisi Kirim')

@section('content')
    <section class="card form-card">
        <h2>Tambah Ekspedisi</h2>
        <p class="subtitle" style="margin-bottom: 20px;">Masukkan data kurir, layanan pengiriman, dan zonasi.</p>

        @if (session('pesan'))
            <div class="alert-success">{{ session('pesan') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                <strong>Data belum valid. Periksa kembali input Anda.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('pengiriman.store') }}">
            @csrf

            <div class="form-group">
                <label for="kurir">Nama Kurir</label>
                <input type="text" id="kurir" name="kurir" placeholder="Contoh: JNE" value="{{ old('kurir') }}" required>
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
                    <option value="jabodetabek" {{ old('zona') == 'jabodetabek' ? 'selected' : '' }}>Jabodetabek</option>
                    <option value="jawa-barat" {{ old('zona') == 'jawa-barat' ? 'selected' : '' }}>Jawa Barat</option>
                    <option value="jawa-tengah" {{ old('zona') == 'jawa-tengah' ? 'selected' : '' }}>Jawa Tengah</option>
                    <option value="jawa-timur" {{ old('zona') == 'jawa-timur' ? 'selected' : '' }}>Jawa Timur</option>
                    <option value="nasional" {{ old('zona') == 'nasional' ? 'selected' : '' }}>Nasional</option>
                </select>
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status" required>
                    <option value="">-- Pilih status --</option>
                    <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="form-actions">
                <button class="btn" type="submit">Simpan Data</button>
                <a class="btn btn-navy" href="{{ route('pengiriman.index') }}">Kembali</a>
            </div>
        </form>
    </section>
@endsection

@section('footer')
    <p><strong>Tugas PAW - Pengembangan Aplikasi Web</strong></p>
    <p>Nama: Teuku Musyaffa Athallah Saddam | NIM: 1020200500252 | Kelas: SI4907</p>
    <p>Modul: C — Modul Ekspedisi Kirim</p>
@endsection
