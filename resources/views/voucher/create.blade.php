@extends('layouts.app')

@section('title', 'Tambah Voucher - Nusacart')
@section('subtitle', 'Form Input Voucher Baru')

@section('content')
    <section class="card form-card">
        <h2>Form Input Voucher Baru</h2>
        <p class="subtitle" style="margin-bottom: 20px;">Tambahkan kode promo beserta ketentuan minimal belanja.</p>

        @if ($errors->any())
            <div class="alert-error">
                <ul>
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

            <div class="form-actions">
                <button type="submit" class="btn">Simpan Voucher</button>
                <a href="{{ route('voucher.index') }}" class="btn btn-navy">Batal</a>
            </div>
        </form>
    </section>
@endsection

@section('footer')
    <p><strong>Identitas Mahasiswa</strong></p>
    <p>Nama: Rahmadina Najwa Hasibuan | NIM: 102022500366</p>
    <p>Kelas: SI4907 | Kelompok: 6</p>
    <p>Modul: Individu D - Modul Voucher &amp; Promo</p>
@endsection
