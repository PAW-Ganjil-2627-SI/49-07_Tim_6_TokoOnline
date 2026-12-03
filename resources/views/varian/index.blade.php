@extends('layouts.app')

@section('title', 'Data Varian - Nusacart')
@section('subtitle', 'Master Data Varian Produk')

@section('content')
    <section class="card">
        <div class="toolbar">
            <div>
                <h2>Daftar Varian NUSACART</h2>
                <p class="subtitle">Kelola varian warna, ukuran, dan stok produk.</p>
            </div>
            <div class="toolbar-actions">
                <a href="{{ route('varian.create') }}" class="btn">+ Tambah Varian</a>
                <a href="{{ route('merek.index') }}" class="btn btn-navy btn-sm">Kelola Merek</a>
                <a href="{{ route('produk.index') }}" class="btn btn-outline btn-sm">Kelola Produk</a>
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
                        <th>ID Produk</th>
                        <th>Warna</th>
                        <th>Ukuran</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($varian as $key => $item)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td><span class="badge badge-navy">#{{ $item->produk_id }}</span></td>
                            <td>{{ $item->warna }}</td>
                            <td><span class="badge badge-gold">{{ $item->ukuran }}</span></td>
                            <td>{{ $item->stok }}</td>
                            <td>
                                <div class="action-buttons">
                                    <form action="{{ route('varian.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin hapus varian ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center;">Belum ada data varian.</td>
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
