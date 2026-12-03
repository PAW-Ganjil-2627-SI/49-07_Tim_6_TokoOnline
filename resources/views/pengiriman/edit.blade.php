@extends('layouts.app')

@section('title', 'Edit Ekspedisi - Nusacart')
@section('subtitle', 'Edit Data Ekspedisi Kirim')

@section('content')
    <section class="card form-card">
        <h2>Edit Ekspedisi</h2>
        <p class="subtitle" style="margin-bottom: 20px;">Perbarui informasi kurir, layanan, zona pengiriman, dan status kurir.</p>

        @if ($errors->any())
            <div class="alert-error">
                <strong>Data belum berhasil disimpan.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('pengiriman.update', $pengiriman->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="kurir">Nama Kurir</label>
                <input
                    type="text"
                    id="kurir"
                    name="kurir"
                    value="{{ old('kurir', $pengiriman->kurir) }}"
                    placeholder="Masukkan nama kurir"
                    required
                >
            </div>

            <div class="form-group">
                <label for="layanan">Layanan</label>
                <select id="layanan" name="layanan" required>
                    <option value="reguler" {{ old('layanan', $pengiriman->layanan) == 'reguler' ? 'selected' : '' }}>Reguler</option>
                    <option value="express" {{ old('layanan', $pengiriman->layanan) == 'express' ? 'selected' : '' }}>Express</option>
                </select>
            </div>

            <div class="form-group">
                <label for="zona">Zona Pengiriman</label>
                <select id="zona" name="zona" required>
                    @foreach ([
                        'jabodetabek' => 'Jabodetabek',
                        'jawa-barat' => 'Jawa Barat',
                        'jawa-tengah' => 'Jawa Tengah',
                        'jawa-timur' => 'Jawa Timur',
                        'nasional' => 'Nasional'
                    ] as $value => $label)
                        <option value="{{ $value }}" {{ old('zona', $pengiriman->zona) == $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status" required>
                    <option value="aktif" {{ old('status', $pengiriman->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ old('status', $pengiriman->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Simpan Perubahan</button>
                <a href="{{ route('pengiriman.index') }}" class="btn btn-navy">Batal</a>
            </div>
        </form>
    </section>
@endsection

@section('footer')
    <p><strong>Tugas PAW - Pengembangan Aplikasi Web</strong></p>
    <p>Nama: Teuku Musyaffa Athallah Saddam</p>
    <p>NIM: 1020200500252 | Kelas: SI4907 | Studi Kasus 06: E-Commerce</p>
    <p>Modul: C — Modul Ekspedisi Kirim</p>
@endsection
