@extends('layouts.app')

@section('title', 'Edit Voucher - Nusacart')
@section('subtitle', 'Ubah Data Voucher & Promo')

@section('content')
    <section class="card form-card">
        <h2>Edit Voucher</h2>

        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('voucher.update', $voucher->id) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="kode_voucher">Kode Voucher</label>
                <input type="text" id="kode_voucher" name="kode_voucher" value="{{ old('kode_voucher', $voucher->kode_voucher) }}" required>
            </div>

            <div class="form-group">
                <label for="jenis_diskon">Jenis Diskon</label>
                <select id="jenis_diskon" name="jenis_diskon" required>
                    <option value="persen" {{ old('jenis_diskon', $voucher->jenis_diskon) === 'persen' ? 'selected' : '' }}>Persen (%)</option>
                    <option value="nominal" {{ old('jenis_diskon', $voucher->jenis_diskon) === 'nominal' ? 'selected' : '' }}>Nominal (Rp)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="nilai_diskon">Nilai Diskon</label>
                <input type="number" step="any" id="nilai_diskon" name="nilai_diskon" value="{{ old('nilai_diskon', $voucher->nilai_diskon) }}" required>
            </div>

            <div class="form-group">
                <label for="syarat_min_belanja">Syarat Minimal Belanja</label>
                <input type="number" step="any" id="syarat_min_belanja" name="syarat_min_belanja" value="{{ old('syarat_min_belanja', $voucher->syarat_min_belanja) }}" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Simpan Perubahan</button>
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
