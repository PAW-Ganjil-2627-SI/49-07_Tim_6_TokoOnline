<?php
include 'koneksi.php'; //

// Ambil data user ID 1 (sampel)
$user_id = 1;
$query = "SELECT * FROM users WHERE id = $user_id"; //
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html> 
<html lang="id"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Nusacart - Profil Pelanggan</title> 
    <link rel="stylesheet" href="style.css"> 
</head> 

<body> 
    <header> 
        <h1>Nusacart</h1> 
        <p>Profil Pelanggan</p> 
    </header> 
    
    <main class="container"> 
        <section class="profile"> 
            <h2>Akun Pembeli</h2> 
            <p><strong>Username:</strong> <?= htmlspecialchars($user['username']); ?></p> 
            <p><strong>Email:</strong> <?= htmlspecialchars($user['email']); ?></p> 
            <p><strong>Status Akun:</strong> <?= htmlspecialchars($user['status_akun']); ?></p> 
        </section> 
        
        <section class="profile"> 
            <h2>Profil Pengguna</h2> 
            <p><strong>Nama:</strong> <?= htmlspecialchars($user['nama_lengkap']); ?></p> 
            <p><strong>No. HP:</strong> <?= htmlspecialchars($user['no_hp']); ?></p> 
            <p><strong>Kelas:</strong> <?= htmlspecialchars($user['kelas']); ?></p> 
            
            <a href="alamat.php" class="button">Lihat Alamat Pengiriman</a> 
        </section> 
    </main> 

    <footer> 
        <br><br>
        <p>Nama: <?= htmlspecialchars($user['nama_lengkap']); ?></p> 
        <p>NIM: 102022500051</p> 
        <p>Kelas: <?= htmlspecialchars($user['kelas']); ?></p> 
        <p>Modul: Pelanggan & Alamat</p> 
    </footer> 
</body> 
</html>