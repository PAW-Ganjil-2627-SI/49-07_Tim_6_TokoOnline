<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ekspedisi Kirim - nusacart</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<header>
  <div class="logo">nusacart</div>
  <nav>
  <a href="{{ url('/') }}">Data Ekspedisi</a>
  <a href="{{ route('pengiriman.create') }}">Tambah Ekspedisi</a>
</nav>
</header>

<main class="container">
  <section class="hero">
    <h1>Master Ekspedisi Kirim</h1>
    <p>Kelola kurir, jenis layanan, dan zonasi pengiriman toko.</p>

    <div class="info-grid">
      <div class="info">
        <strong>4</strong>
        Kurir Aktif
      </div>
      <div class="info">
        <strong>2</strong>
        Jenis Layanan
      </div>
      <div class="info">
        <strong>5</strong>
        Zona Pengiriman
      </div>
    </div>
  </section>

  <div class="toolbar">
    <h2>Daftar Ekspedisi</h2>
    <a class="btn" href="{{ route('pengiriman.create') }}">
  + Tambah Ekspedisi
</a>
  </div>

  <section class="card">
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
      <td>{{ $item->kurir }}</td>
      <td>{{ ucfirst($item->layanan) }}</td>
      <td>{{ ucwords(str_replace('-', ' ', $item->zona)) }}</td>
      <td>
        <span class="badge">
          {{ ucfirst($item->status) }}
        </span>
      </td>
      <td>
        <div class="action-buttons">
            <a
      
            href="{{ route('pengiriman.edit', $item->id) }}"
      
            class="btn-edit"
    
            >Edit</a>

    
            <form
    
            action="{{ route('pengiriman.destroy', $item->id) }}"
    
            method="POST"
    
            onsubmit="return confirm('Yakin ingin menghapus data ini?')"
    
            >
    
            @csrf
    
            @method('DELETE')

    
            <button type="submit" class="btn-delete">
    
            Hapus
            </button>
            </form>
        </div>
        </td>
    

    </tr>
  @empty
    <tr>
      <td colspan="6">Belum ada data ekspedisi.</td>
    </tr>
  @endforelse
</tbody>


    </table>
  </section>
</main>

<footer>
  <p><strong>Tugas 1 PAW - Pengembangan Aplikasi Web</strong></p>
  <p>Nama: Teuku Musyaffa Athallah Saddam</p>
  <p>NIM: 1020200500252 | Kelas: SI4907 | Studi Kasus 06: E-Commerce</p>
  <p>Modul: C — Modul Ekspedisi Kirim</p>
</footer>

</body>
</html>
