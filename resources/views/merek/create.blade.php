@extends('layouts.app')

@section('title', 'Tambah Merek - Nusacart')
@section('subtitle', 'Tambah Master Merek')

@section('content')
    <section class="card form-card">
        <h2>Tambah Merek Baru</h2>
        <p class="subtitle" style="margin-bottom: 20px;">Masukkan nama merek yang akan digunakan pada daftar produk.</p>

        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('merek.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="nama_merek">Nama Merek</label>
                <input type="text" id="nama_merek" name="nama_merek" value="{{ old('nama_merek') }}" placeholder="Contoh: Erigo" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Simpan Merek</button>
                <a href="{{ route('merek.index') }}" class="btn btn-outline">Kembali</a>
            </div>
        </form>
    </section>
@endsection
