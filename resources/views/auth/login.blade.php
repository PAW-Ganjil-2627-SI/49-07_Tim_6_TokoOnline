@extends('layouts.app')

@section('title', 'Login - Nusacart')
@section('subtitle', 'Autentikasi Pengguna & RBAC')

@section('content')
    <section class="card form-card">
        <h2>Masuk ke Nusacart</h2>
        <p class="subtitle" style="margin-bottom: 20px;">
            Silakan login menggunakan email dan password akun Anda.
        </p>

        @if (session('pesan'))
            <div class="alert-success">{{ session('pesan') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                <strong>Login gagal:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @auth
            <div class="alert-success">
                Anda saat ini sudah login sebagai <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->role }}).
            </div>
            <div class="form-actions">
                <a href="{{ route('home') }}" class="btn">Ke Beranda</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger">Logout</button>
                </form>
            </div>
        @else
            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Contoh: admin@gmail.com" required autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn">Login</button>
                    <a href="{{ route('home') }}" class="btn btn-outline">Kembali ke Beranda</a>
                </div>
            </form>

            <div class="demo-box">
                <p>
                    <strong>Akun Demo Cepat</strong> — Admin: <code>admin@gmail.com</code> / Staff: <code>staff@gmail.com</code> (Password: <code>password123</code>)
                </p>
                <div class="action-buttons">
                    <a href="{{ route('login.admin') }}" class="btn btn-navy btn-sm">Login sebagai Admin</a>
                    <a href="{{ route('login.staff') }}" class="btn btn-outline btn-sm">Login sebagai Staff</a>
                </div>
            </div>
        @endauth
    </section>
@endsection
