@extends('layouts.app')

@section('title', 'Ekspedisi Kirim - Nusacart')
@section('subtitle', 'Master Ekspedisi Kirim')

@section('content')
    <section class="hero">
        <h1>Master Ekspedisi Kirim</h1>
        <p>Kelola kurir, jenis layanan, dan zonasi pengiriman toko.</p>

        <div class="info-grid">
            <div class="info-box">
                <strong>{{ $pengiriman->where('status', 'aktif')->count() }}</strong>
                <span>Kurir Aktif</span>
            </div>
            <div class="info-box">
                <strong>2</strong>
                <span>Jenis Layanan</span>
            </div>
            <div class="info-box">
                <strong>5</strong>
                <span>Zona Pengiriman</span>
            </div>
        </div>
    </section>

    @if (session('pesan'))
        <div class="alert-success">{{ session('pesan') }}</div>
    @endif

    <section class="card">
        <div class="toolbar">
            <h2>Daftar Ekspedisi</h2>
            <a class="btn" href="{{ route('pengiriman.create') }}">+ Tambah Ekspedisi</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kurir</th>
                        <th>Layanan</th>
                        <th>Zonasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengiriman as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $item->kurir }}</strong></td>
                            <td>{{ ucfirst($item->layanan) }}</td>
                            <td>{{ ucwords(str_replace('-', ' ', $item->zona)) }}</td>
                            <td>
                                <span class="badge {{ $item->status === 'aktif' ? 'badge-green' : 'badge-navy' }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('pengiriman.edit', $item->id) }}" class="btn btn-sm">Edit</a>
                                    <form
                                        action="{{ route('pengiriman.destroy', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center;">Belum ada data ekspedisi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

@section('footer')
    <p><strong>Tugas PAW - Pengembangan Aplikasi Web</strong></p>
    <p>Nama: Teuku Musyaffa Athallah Saddam</p>
    <p>NIM: 1020200500252 | Kelas: SI4907 | Studi Kasus 06: E-Commerce</p>
    <p>Modul: C — Modul Ekspedisi Kirim</p>
@endsection
