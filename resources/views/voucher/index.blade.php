<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NusaCart - Master Voucher & Promo</title>
    <link rel="stylesheet" href="{{ asset('css/voucher.css') }}">
</head>
<body>

    <header>
        <h1>NusaCart</h1>

        <nav>
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('voucher.index') }}" class="active">Daftar Voucher</a>
            <a href="{{ route('voucher.create') }}">Tambah Voucher</a>
            <a href="{{ route('produk.index') }}">Produk</a>
            <a href="{{ route('pengiriman.index') }}">Ekspedisi</a>
        </nav>
    </header>

    <div class="container">
        <div class="card">
            <h2>Daftar Master Voucher &amp; Promo</h2>

            <p style="margin-bottom: 20px; color: #596273;">
                Kelola seluruh kode promo dan kriteria belanja pengguna NusaCart.
            </p>

            @if (session('pesan'))
                <div style="background:#e8f5e9;color:#1b5e20;padding:12px 16px;border-radius:8px;margin-bottom:18px;font-weight:bold;">
                    {{ session('pesan') }}
                </div>
            @endif

            <a href="{{ route('voucher.create') }}" class="btn">
                + Tambah Voucher Baru
            </a>

            <div style="overflow-x: auto; margin-top: 20px;">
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
                                <td data-label="No">{{ $loop->iteration }}</td>
                                <td data-label="Kode Voucher">
                                    <strong>{{ $row->kode_voucher }}</strong>
                                </td>
                                <td data-label="Jenis Diskon">
                                    <span class="badge {{ $row->jenis_diskon === 'persen' ? 'badge-persen' : 'badge-nominal' }}">
                                        {{ ucfirst($row->jenis_diskon) }}
                                    </span>
                                </td>
                                <td data-label="Nilai Diskon">
                                    {{ $row->jenis_diskon === 'persen' ? $row->nilai_diskon . '%' : 'Rp ' . number_format((float) $row->nilai_diskon, 0, ',', '.') }}
                                </td>
                                <td data-label="Syarat Min. Belanja">
                                    Rp {{ number_format((float) $row->syarat_min_belanja, 0, ',', '.') }}
                                </td>
                                <td data-label="Aksi">
                                    <a href="{{ route('voucher.edit', $row->id) }}" class="btn">Edit</a>
                                    <form action="{{ route('voucher.destroy', $row->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus voucher ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn">Hapus</button>
                                    </form>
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
        </div>
    </div>

    <footer>
        <p><strong>Identitas Mahasiswa</strong></p>
        <p>Nama: Rahmadina Najwa Hasibuan | NIM: 102022500366</p>
        <p>Kelas: SI4907 | Kelompok: 6</p>
        <p>Modul: Individu D - Modul Voucher &amp; Promo</p>
    </footer>

</body>
</html>
