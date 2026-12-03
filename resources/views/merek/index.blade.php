@extends('layouts.app')

@section('title', 'Data Merek - Nusacart')
@section('subtitle', 'Master Data Merek Produk')

@section('content')
    <section class="card">
        <div class="toolbar">
            <div>
                <h2>Daftar Merek NUSACART</h2>
                <p class="subtitle">Kelola master merek produk toko online.</p>
            </div>
            <div class="toolbar-actions">
                <a href="{{ route('merek.create') }}" class="btn">+ Tambah Merek</a>
                <a href="{{ route('produk.index') }}" class="btn btn-navy btn-sm">Kelola Produk</a>
                <a href="{{ route('varian.index') }}" class="btn btn-outline btn-sm">Kelola Varian</a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Merek</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($merek as $key => $item)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td><strong>{{ $item->nama_merek }}</strong></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('merek.edit', $item->id) }}" class="btn btn-sm">Edit</a>
                                    <form action="{{ route('merek.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align: center;">Belum ada data merek.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

@section('footer')
    <p><strong>Identitas Mahasiswa</strong></p>
    <p>NIM: 102022500097 | Kelas: SI4907</p>
    <p>Modul: Merek, Produk &amp; Varian</p>
@endsection
