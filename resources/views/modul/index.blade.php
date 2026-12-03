@extends('layouts.app')

@section('title', 'Dashboard Modul RBAC - Nusacart')
@section('subtitle', 'Nusacart LMS — RBAC Admin & Staff')

@section('content')
    <div class="user-bar">
        <div>
            Login sebagai: <strong>{{ auth()->user()->name }}</strong>
            <span class="badge badge-gold">{{ auth()->user()->role }}</span>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-navy btn-sm">Logout</button>
        </form>
    </div>

    <section class="card">
        <div class="toolbar">
            <div>
                <h2>Daftar Modul Pembelajaran</h2>
                <p class="subtitle">Hak akses tombol Hapus hanya aktif untuk role <strong>admin</strong>.</p>
            </div>
            <a href="#" class="btn">+ Tambah Modul</a>
        </div>

        @if (session('pesan'))
            <div class="alert-success">{{ session('pesan') }}</div>
        @endif

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Modul</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Modul Pemrograman Laravel &amp; RBAC</td>
                        <td>
                            <div class="action-buttons">
                                <a href="#" class="btn btn-sm">Edit</a>

                                @if(auth()->user()->role === 'admin')
                                    <form action="{{ route('modul.destroy', 1) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
@endsection
