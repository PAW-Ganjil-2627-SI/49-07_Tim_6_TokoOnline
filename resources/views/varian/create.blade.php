@extends('layouts.app')

@section('title', 'Tambah Varian - Nusacart')
@section('subtitle', 'Tambah Varian Produk')

@section('content')
    <section class="card form-card">
        <h2>Tambah Varian Baru</h2>

        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('varian.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="produk_id">Pilih Produk</label>
                <select id="produk_id" name="produk_id" required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach($produk as $p)
                        <option value="{{ $p->id }}" {{ old('produk_id') == $p->id ? 'selected' : '' }}>{{ $p->nama_produk }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="warna">Warna</label>
                <input type="text" id="warna" name="warna" value="{{ old('warna') }}" placeholder="Contoh: Merah, Hitam" required>
            </div>

            <div class="form-group">
                <label for="ukuran">Ukuran</label>
                <input type="text" id="ukuran" name="ukuran" value="{{ old('ukuran') }}" placeholder="Contoh: S, M, L, XL" required>
            </div>

            <div class="form-group">
                <label for="stok">Stok</label>
                <input type="number" id="stok" name="stok" value="{{ old('stok') }}" placeholder="Contoh: 10" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Simpan Varian</button>
                <a href="{{ route('varian.index') }}" class="btn btn-outline">Kembali</a>
            </div>
        </form>
    </section>
@endsection
