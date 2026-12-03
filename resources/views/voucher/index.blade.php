@extends('layouts.app')

@section('title', 'Master Voucher & Promo - Nusacart')
@section('subtitle', 'Master Voucher & Promo')

@section('content')
    <section class="card">
        <div class="toolbar">
            <div>
                <h2>Daftar Master Voucher &amp; Promo</h2>
                <p class="subtitle">Kelola seluruh kode promo dan kriteria belanja pengguna NusaCart.</p>
            </div>
            <a href="{{ route('voucher.create') }}" class="btn">+ Tambah Voucher Baru</a>
        </div>

        @if (session('pesan'))
            <div class="alert-success">{{ session('pesan') }}</div>
        @endif

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Voucher</th>
                        <th>Jenis Diskon</th>
                        <th>Nilai Diskon</th>
                        <th>Syarat Min. Belanja</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($vouchers as $row)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $row->kode_voucher }}</strong></td>
                            <td>
                                <span class="badge {{ $row->jenis_diskon === 'persen' ? 'badge-gold' : 'badge-blue' }}">
                                    {{ ucfirst($row->jenis_diskon) }}
                                </span>
                            </td>
                            <td>
                                {{ $row->jenis_diskon === 'persen' ? $row->nilai_diskon . '%' : 'Rp ' . number_format((float) $row->nilai_diskon, 0, ',', '.') }}
                            </td>
                            <td>
                                Rp {{ number_format((float) $row->syarat_min_belanja, 0, ',', '.') }}
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('voucher.edit', $row->id) }}" class="btn btn-sm">Edit</a>
                                    <form action="{{ route('voucher.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus voucher ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center;">
                                Belum ada data voucher. Silakan tambahkan voucher baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

@section('footer')
    <p><strong>Identitas Mahasiswa</strong></p>
    <p>Nama: Rahmadina Najwa Hasibuan | NIM: 102022500366</p>
    <p>Kelas: SI4907 | Kelompok: 6</p>
    <p>Modul: Individu D - Modul Voucher &amp; Promo</p>
@endsection
