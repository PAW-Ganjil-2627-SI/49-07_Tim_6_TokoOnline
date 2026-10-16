
<?php
$conn = new mysqli("localhost", "root", "", "db_pengiriman");

if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

$kurir = $layanan = $zona = $status = "";
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") { //
    $kurir = trim($_POST["kurir"] ?? "");
    $layanan = $_POST["layanan"] ?? "";
    $zona = $_POST["zona"] ?? "";
    $status = $_POST["status"] ?? "";

    if (
        $kurir === "" || //
        !in_array($layanan, ["reguler", "express"], true) ||
        !in_array($zona, [
            "jabodetabek",
            "jawa-barat",
            "jawa-tengah",
            "jawa-timur",
            "nasional"
        ], true) ||
        !in_array($status, ["aktif", "nonaktif"], true)
    ) {
        $pesan = "Semua data wajib diisi dengan benar.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO pengiriman
            (kurir, layanan, zona, status)
            VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssss",
            $kurir,
            $layanan,
            $zona,
            $status
        );

        if ($stmt->execute()) {
            $pesan = "Data ekspedisi berhasil disimpan!";
            $kurir = $layanan = $zona = $status = "";
        } else {
            $pesan = "Gagal menyimpan data: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Ekspedisi - nusacart</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="logo">nusacart</div>
    <nav>
        <a href="index.html">Data Ekspedisi</a>
        <a href="layanan.php">Tambah Ekspedisi</a>
    </nav>
</header>

<main class="container">
    <section class="hero form-card">
        <h1>Tambah Ekspedisi</h1>
        <p>Masukkan data kurir, layanan pengiriman, dan zonasi.</p>
    </section>

    <section class="card form-card">

        <?php if ($pesan !== ""): ?>
            <p><?= htmlspecialchars($pesan) ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="kurir">Nama Kurir</label>
                <input
                    type="text"
                    id="kurir"
                    name="kurir"
                    placeholder="Contoh: JNE"
                    value="<?= htmlspecialchars($kurir) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="layanan">Jenis Layanan</label>
                <select id="layanan" name="layanan" required>
                    <option value="">-- Pilih layanan --</option>
                    <option value="reguler"
                        <?= $layanan === "reguler" ? "selected" : "" ?>>
                        Reguler
                    </option>
                    <option value="express"
                        <?= $layanan === "express" ? "selected" : "" ?>>
                        Express
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label for="zona">Zonasi Pengiriman</label>
                <select id="zona" name="zona" required>
                    <option value="">-- Pilih zona --</option>
                    <option value="jabodetabek"
                        <?= $zona === "jabodetabek" ? "selected" : "" ?>>
                        Jabodetabek
                    </option>
                    <option value="jawa-barat"
                        <?= $zona === "jawa-barat" ? "selected" : "" ?>>
                        Jawa Barat
                    </option>
                    <option value="jawa-tengah"
                        <?= $zona === "jawa-tengah" ? "selected" : "" ?>>
                        Jawa Tengah
                    </option>
                    <option value="jawa-timur"
                        <?= $zona === "jawa-timur" ? "selected" : "" ?>>
                        Jawa Timur
                    </option>
                    <option value="nasional"
                        <?= $zona === "nasional" ? "selected" : "" ?>>
                        Nasional
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status" required>
                    <option value="">-- Pilih status --</option>
                    <option value="aktif"
                        <?= $status === "aktif" ? "selected" : "" ?>>
                        Aktif
                    </option>
                    <option value="nonaktif"
                        <?= $status === "nonaktif" ? "selected" : "" ?>>
                        Nonaktif
                    </option>
                </select>
            </div>

            <button class="btn" type="submit">Simpan Data</button>
            <a class="btn" href="index.html">Kembali</a>
        </form>
    </section>
</main>

<footer>
    <p>Nama: Teuku Musyaffa Athallah Saddam</p>
    <p>NIM: 1020200500252 | Kelas: SI4907 | Kelompok: Belum diisi</p>
    <p>Modul: C — Modul Ekspedisi Kirim</p>
</footer>

</body>
</html>
<?php
$conn->close();
?>
