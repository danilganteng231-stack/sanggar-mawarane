<?php
include "config/koneksi.php";

// ambil background
$s = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pengaturan WHERE id=1"));

// ambil data kegiatan
$data = mysqli_query($conn,"SELECT * FROM kegiatans ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kegiatan</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/navbar.css">
<link rel="stylesheet" href="css/kegiatan.css">

<style>
/* FIX HEADER */
.header{
    height:40vh;
    display:flex;
    justify-content:center;
    align-items:center;
    color:white;
}
</style>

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

<!-- HEADER DINAMIS -->
<div class="header" style="
background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
url('img/<?= $s['bg_kegiatan'] ?>');
background-size:cover;
background-position:center;
">
    <h1>Kegiatan</h1>
</div>

<!-- CONTENT -->
<div class="container">

    <div class="grid">

        <?php while($d=mysqli_fetch_array($data)){ ?>
        <div class="card">

            <img src="img/<?= $d['gambar'] ?>">

            <div class="info">
                <h3><?= $d['judul'] ?></h3>
                <p><?= $d['deskripsi'] ?></p>
                <small><?= $d['tanggal'] ?></small>
            </div>

        </div>
        <?php } ?>

    </div>

</div>

</body>
</html>