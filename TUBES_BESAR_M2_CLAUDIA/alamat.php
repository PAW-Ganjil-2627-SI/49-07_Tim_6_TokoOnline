<?php
include 'koneksi.php';

// Variable untuk menampung data yang sedang diedit
$edit_mode = false;
$id_edit = '';
$nama_edit = '';
$alamat_edit = '';
$telepon_edit = '';

// --- 1. CREATE: Proses Tambah Alamat Baru ---
if (isset($_POST['submit'])) {
    $nama    = mysqli_real_escape_string($conn, $_POST['nama']);
    $alamat  = mysqli_real_escape_string($conn, $_POST['alamat']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);

    $query = "INSERT INTO tb_alamat (nama, alamat, telepon) VALUES ('$nama', '$alamat', '$telepon')";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Alamat berhasil ditambahkan!'); window.location='alamat.php';</script>";
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($conn);
    }
}

// --- 2. DELETE: Proses Hapus Data Alamat ---
if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    $query_hapus = "DELETE FROM tb_alamat WHERE id = '$id_hapus'";
    if (mysqli_query($conn, $query_hapus)) {
        echo "<script>alert('Alamat berhasil dihapus!'); window.location='alamat.php';</script>";
    } else {
        echo "Gagal menghapus data: " . mysqli_error($conn);
    }
}

// --- 3. READ FOR EDIT: Ambil Data Alamat yang Ingin Diubah ---
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $id_edit = $_GET['edit'];
    $query_edit = mysqli_query($conn, "SELECT * FROM tb_alamat WHERE id = '$id_edit'");
    if ($row = mysqli_fetch_assoc($query_edit)) {
        $nama_edit    = $row['nama'];
        $alamat_edit  = $row['alamat'];
        $telepon_edit = $row['telepon'];
    }
}

// --- 4. UPDATE: Proses Simpan Perubahan Alamat ---
if (isset($_POST['update'])) {
    $id      = $_POST['id'];
    $nama    = mysqli_real_escape_string($conn, $_POST['nama']);
    $alamat  = mysqli_real_escape_string($conn, $_POST['alamat']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);

    $query_update = "UPDATE tb_alamat SET nama='$nama', alamat='$alamat', telepon='$telepon' WHERE id='$id'";
    if (mysqli_query($conn, $query_update)) {
        echo "<script>alert('Alamat berhasil diperbarui!'); window.location='alamat.php';</script>";
    } else {
        echo "Gagal memperbarui data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nusacart - Kelola Alamat (CRUD)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Nusacart</h1>
        <p>Kelola Alamat Pengiriman (CRUD)</p>
    </header>

    <main class="container">
        <!-- Form Tambah / Edit Alamat -->
        <section class="profile">
            <h2><?= $edit_mode ? 'Edit Alamat' : 'Tambah Alamat Baru'; ?></h2>
            <form method="POST" action="alamat.php">
                <?php if ($edit_mode): ?>
                    <input type="hidden" name="id" value="<?= $id_edit; ?>">
                <?php endif; ?>

                <p>
                    <label>Nama Penerima:</label><br>
                    <input type="text" name="nama" value="<?= htmlspecialchars($nama_edit); ?>" required style="width: 100%; padding: 8px; margin-top: 5px;">
                </p>
                <p>
                    <label>Alamat Lengkap:</label><br>
                    <textarea name="alamat" required style="width: 100%; padding: 8px; margin-top: 5px;"><?= htmlspecialchars($alamat_edit); ?></textarea>
                </p>
                <p>
                    <label>No. Telepon/HP:</label><br>
                    <input type="text" name="telepon" value="<?= htmlspecialchars($telepon_edit); ?>" required style="width: 100%; padding: 8px; margin-top: 5px;">
                </p>
                <p>
                    <?php if ($edit_mode): ?>
                        <button type="submit" name="update" class="button">Update Alamat</button>
                        <a href="alamat.php" class="button" style="background-color: #6c757d; text-decoration: none;">Batal</a>
                    <?php else: ?>
                        <button type="submit" name="submit" class="button">Simpan Alamat</button>
                    <?php endif; ?>
                </p>
            </form>
        </section>

        <!-- Tabel Menampilkan & Mengelola Daftar Alamat -->
        <section class="profile">
            <h2>Daftar Alamat Tersimpan</h2>
            <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; text-align: left; border-collapse: collapse;">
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
                <?php
                $no = 1;
                $data = mysqli_query($conn, "SELECT * FROM tb_alamat ORDER BY id DESC");
                if ($data && mysqli_num_rows($data) > 0) {
                    while ($d = mysqli_fetch_array($data)) {
                ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($d['nama']); ?></td>
                            <td><?= htmlspecialchars($d['alamat']); ?></td>
                            <td><?= htmlspecialchars($d['telepon']); ?></td>
                            <td>
                                <a href="alamat.php?edit=<?= $d['id']; ?>" style="color: blue; font-weight: bold; margin-right: 10px;">Edit</a>
                                <a href="alamat.php?hapus=<?= $d['id']; ?>" onclick="return confirm('Yakin ingin menghapus alamat ini?')" style="color: red; font-weight: bold;">Hapus</a>
                            </td>
                        </tr>
                <?php 
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align: center;'>Belum ada alamat tersimpan.</td></tr>";
                }
                ?>
                </tbody>
            </table>
            <br>
            <a href="index.php" class="button">← Kembali ke Profil</a>
        </section>
    </main>

    <footer>
        <br><br>
        <p>NIM: 102022500051</p>
        <p>Modul: Pelanggan & Alamat (CRUD)</p>
    </footer>
</body>
</html>