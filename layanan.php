<?php
include "config/koneksi.php";

// ambil background dari database (kalau ada)
$q = mysqli_query($conn, "SELECT * FROM pengaturan LIMIT 1");
$data = mysqli_fetch_assoc($q);

// ambil data layanan
$layanan = mysqli_query($conn, "SELECT * FROM layanan");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Layanan</title>

<link rel="stylesheet" href="css/navbar.css">
<link rel="stylesheet" href="css/hero.css">
<link rel="stylesheet" href="css/layanan.css">

</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">MAWA RANE</div>

    <div class="menu">
        <a href="index.php">Beranda</a>
        <a href="profil.php">Profil</a>
        <a href="kegiatan.php">Kegiatan</a>
        <a href="galeri.php">Galeri</a>
        <a href="layanan.php">Layanan</a>
        <a href="login.php" class="login-btn">Login</a>
    </div>
</div>

<!-- HERO -->
<div class="hero" style="background-image:url('img/<?= $data['bg_layanan'] ?? 'default.jpg' ?>')">
    <h1>Layanan</h1>
</div>

<!-- CONTENT -->
<div class="container">
    <div class="wrapper">

        <?php while($row = mysqli_fetch_assoc($layanan)) { ?>

        <div class="card">
            <img src="img/<?= $row['gambar'] ?>" alt="">

            <div class="card-body">
                <h3><?= $row['judul'] ?></h3>
                <p><?= $row['deskripsi'] ?></p>
                <div class="harga">Rp <?= $row['harga'] ?></div>
            </div>
        </div>

        <?php } ?>

    </div>
</div>

</body>
</html>