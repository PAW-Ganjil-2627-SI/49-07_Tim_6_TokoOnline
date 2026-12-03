@extends('layouts.app')

@section('title', 'Login - Nusacart')
@section('subtitle', 'Autentikasi RBAC Admin & Staff')

@section('content')
    <section class="card form-card" style="text-align: center;">
        <h2>Masuk ke Modul Pembelajaran</h2>
        <p class="subtitle" style="margin-bottom: 24px;">
            Silakan login terlebih dahulu menggunakan akun demo RBAC di bawah ini.
        </p>

        <div class="module-actions">
            <a href="{{ route('login.admin') }}" class="btn btn-navy">Login sebagai Admin</a>
            <a href="{{ route('login.staff') }}" class="btn">Login sebagai Staff</a>
            <a href="{{ route('home') }}" class="btn btn-outline">Kembali ke Beranda</a>
        </div>
    </section>
@endsection
