@extends('layouts.app')

@section('title', 'Kelola Alamat - Nusacart')
@section('subtitle', 'Kelola Alamat Pengiriman (CRUD)')

@section('content')
    @if (session('pesan'))
        <div class="alert-success">{{ session('pesan') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
            <strong>Periksa kembali input Anda:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="card">
        <h2>{{ $alamatEdit ? 'Edit Alamat' : 'Tambah Alamat Baru' }}</h2>
        <form method="POST" action="{{ $alamatEdit ? route('alamat.update', $alamatEdit->id) : route('alamat.store') }}">
            @csrf
            @if ($alamatEdit)
                @method('PUT')
            @endif

            <div class="form-group">
                <label for="nama">Nama Penerima</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $alamatEdit->nama ?? '') }}" required>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat Lengkap</label>
                <textarea id="alamat" name="alamat" required>{{ old('alamat', $alamatEdit->alamat ?? '') }}</textarea>
            </div>

            <div class="form-group">
                <label for="telepon">No. Telepon/HP</label>
                <input type="text" id="telepon" name="telepon" value="{{ old('telepon', $alamatEdit->telepon ?? '') }}" required>
            </div>

            <div class="form-actions">
                @if ($alamatEdit)
                    <button type="submit" class="btn">Update Alamat</button>
                    <a href="{{ route('alamat.index') }}" class="btn btn-outline">Batal</a>
                @else
                    <button type="submit" class="btn">Simpan Alamat</button>
                @endif
            </div>
        </form>
    </section>

    <section class="card">
        <div class="toolbar">
            <h2>Daftar Alamat Tersimpan</h2>
            <a href="{{ route('profil.index') }}" class="btn btn-navy btn-sm">&larr; Kembali ke Profil</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Penerima</th>
                        <th>Alamat</th>
                        <th>No. Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarAlamat as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $item->nama }}</strong></td>
                            <td>{{ $item->alamat }}</td>
                            <td>{{ $item->telepon }}</td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('alamat.index', ['edit' => $item->id]) }}" class="btn btn-sm">Edit</a>
                                    <form action="{{ route('alamat.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus alamat ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center;">Belum ada alamat tersimpan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

@section('footer')
    <p><strong>Identitas Mahasiswa</strong></p>
    <p>NIM: 102022500051 | Kelas: SI4907</p>
    <p>Modul: Pelanggan &amp; Alamat (CRUD)</p>
@endsection
