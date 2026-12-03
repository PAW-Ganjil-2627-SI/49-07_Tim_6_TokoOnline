@extends('layouts.app')

@section('title', 'Edit Produk - Nusacart')
@section('subtitle', 'Ubah Data Produk')

@section('content')
    <section class="card form-card">
        <h2>Edit Produk</h2>

        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('produk.update', $produk->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nama_produk">Nama Produk</label>
                <input type="text" id="nama_produk" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}" required>
            </div>

            <div class="form-group">
                <label for="merek_id">Pilih Merek</label>
                <select id="merek_id" name="merek_id" required>
                    <option value="">-- Pilih Merek --</option>
                    @foreach($merek as $m)
                        <option value="{{ $m->id }}" {{ old('merek_id', $produk->merek_id) == $m->id ? 'selected' : '' }}>
                            {{ $m->nama_merek }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="harga">Harga (Rp)</label>
                <input type="number" id="harga" name="harga" value="{{ old('harga', $produk->harga) }}" required>
            </div>

            <div class="form-group">
                <label for="berat_gram">Berat (Gram)</label>
                <input type="number" id="berat_gram" name="berat_gram" value="{{ old('berat_gram', $produk->berat_gram) }}" required>
            </div>

            <div class="form-group">
                <label for="panjang_cm">Panjang (cm)</label>
                <input type="number" id="panjang_cm" name="panjang_cm" value="{{ old('panjang_cm', $produk->panjang_cm) }}" required>
            </div>

            <div class="form-group">
                <label for="lebar_cm">Lebar (cm)</label>
                <input type="number" id="lebar_cm" name="lebar_cm" value="{{ old('lebar_cm', $produk->lebar_cm) }}" required>
            </div>

            <div class="form-group">
                <label for="tinggi_cm">Tinggi (cm)</label>
                <input type="number" id="tinggi_cm" name="tinggi_cm" value="{{ old('tinggi_cm', $produk->tinggi_cm) }}" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Update Produk</button>
                <a href="{{ route('produk.index') }}" class="btn btn-outline">Kembali</a>
            </div>
        </form>
    </section>
@endsection
