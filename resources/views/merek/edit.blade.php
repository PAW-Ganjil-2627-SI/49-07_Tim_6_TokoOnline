@extends('layouts.app')

@section('title', 'Edit Merek - Nusacart')
@section('subtitle', 'Ubah Data Merek')

@section('content')
    <section class="card form-card">
        <h2>Edit Merek</h2>

        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('merek.update', $merek->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nama_merek">Nama Merek</label>
                <input type="text" id="nama_merek" name="nama_merek" value="{{ old('nama_merek', $merek->nama_merek) }}" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Update Merek</button>
                <a href="{{ route('merek.index') }}" class="btn btn-outline">Kembali</a>
            </div>
        </form>
    </section>
@endsection
