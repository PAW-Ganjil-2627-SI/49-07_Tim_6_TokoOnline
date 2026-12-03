@extends('layouts.app')

@section('title', 'Profil Pelanggan - Nusacart')
@section('subtitle', 'Profil Pelanggan & Akun Pembeli')

@section('content')
    <section class="card">
        <h2>Akun Pembeli</h2>
        <div class="profile-row"><strong>Username:</strong> {{ $user->username ?? $user->name ?? '-' }}</div>
        <div class="profile-row"><strong>Email:</strong> {{ $user->email ?? '-' }}</div>
        <div class="profile-row"><strong>Status Akun:</strong> <span class="badge badge-green">{{ $user->status_akun ?? 'Aktif' }}</span></div>
    </section>

    <section class="card">
        <h2>Profil Pengguna</h2>
        <div class="profile-row"><strong>Nama:</strong> {{ $user->nama_lengkap ?? $user->name ?? '-' }}</div>
        <div class="profile-row"><strong>No. HP:</strong> {{ $user->no_hp ?? '-' }}</div>
        <div class="profile-row"><strong>Kelas:</strong> {{ $user->kelas ?? 'SI4907' }}</div>

        <div style="margin-top: 18px;">
            <a href="{{ route('alamat.index') }}" class="btn">Lihat Alamat Pengiriman</a>
        </div>
    </section>
@endsection

@section('footer')
    <p><strong>Identitas Mahasiswa</strong></p>
    <p>Nama: {{ $user->nama_lengkap ?? 'Claudia Azzahra' }} | NIM: 102022500051</p>
    <p>Kelas: {{ $user->kelas ?? 'SI4907' }} | Modul: Pelanggan &amp; Alamat</p>
@endsection
