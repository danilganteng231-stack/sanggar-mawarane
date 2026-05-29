<?php
include "config/koneksi.php";

// ambil background
$s = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pengaturan WHERE id=1"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profil - Sanggar Mawa Rane</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/navbar.css">
<link rel="stylesheet" href="css/profil.css">

<style>
/* FIX HEADER */
.header{
    height:50vh;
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
url('img/<?= $s['bg_profil'] ?>');
background-size:cover;
background-position:center;
">
    <h1>Profil Sanggar</h1>
</div>

<!-- TENTANG -->
<div class="section">
    <div class="grid">

        <div class="text">
            <h2>Tentang Sanggar</h2>
            <p>
                Sanggar Mawa Rane adalah tempat pelestarian seni dan budaya,
                khususnya tenun ikat dan budaya lokal daerah.
                Kami berkomitmen menjaga warisan budaya agar tetap hidup.
            </p>
        </div>

        <div>
            <img src="img/profil.jpg">
        </div>

    </div>

    <!-- VISI MISI -->
    <div class="cards">

        <div class="card">
            <h3>Visi</h3>
            <p>Menjadi pusat pelestarian budaya dan seni tradisional.</p>
        </div>

        <div class="card">
            <h3>Misi</h3>
            <p>
                - Melestarikan budaya lokal<br>
                - Mengedukasi generasi muda<br>
                - Mengembangkan karya seni
            </p>
        </div>

    </div>
</div>

<!-- KETUA -->
<div class="section ketua">

    <h2>Ketua Sanggar</h2>

    <div class="ketua-card">
        <img src="img/ketua.jpg">
        <h3>Nama Ketua</h3>
    </div>

</div>

</body>
</html>