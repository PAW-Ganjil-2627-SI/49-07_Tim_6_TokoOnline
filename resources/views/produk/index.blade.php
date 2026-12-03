@extends('layouts.app')

@section('title', 'Data Produk - Nusacart')
@section('subtitle', 'Master Data Produk')

@section('content')
    <section class="card">
        <div class="toolbar">
            <div>
                <h2>Daftar Produk NUSACART</h2>
                <p class="subtitle">Kelola produk, merek, harga, dimensi, dan berat.</p>
            </div>
            <div class="toolbar-actions">
                <a href="{{ route('produk.create') }}" class="btn">+ Tambah Produk Baru</a>
                <a href="{{ route('merek.index') }}" class="btn btn-navy btn-sm">Kelola Merek</a>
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
                        <th>Nama Produk</th>
                        <th>Merek</th>
                        <th>Harga</th>
                        <th>Dimensi (P x L x T)</th>
                        <th>Berat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produk as $key => $item)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td><strong>{{ $item->nama_produk }}</strong></td>
                            <td><span class="badge badge-navy">{{ $item->merek }}</span></td>
                            <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td>{{ $item->panjang_cm }} x {{ $item->lebar_cm }} x {{ $item->tinggi_cm }} cm</td>
                            <td>{{ $item->berat_gram }} gram</td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('produk.edit', $item->id) }}" class="btn btn-sm">Edit</a>
                                    <form action="{{ route('produk.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center;">Belum ada data produk.</td>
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
