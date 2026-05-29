<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/dashboard.css">

</head>
<body>

<div class="container">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>MAWA RANE</h2>

        <a href="index.php">🏠 Dashboard</a>
        <a href="kegiatan/index.php">📋 Kegiatan</a>
        <a href="galeri/index.php">🖼️ Galeri</a>
        <a href="layanan/index.php">💼 Layanan</a>
        <a href="setting.php">🎨 Background</a>

        <a href="logout.php" class="logout">🚪 Logout</a>
    </div>

    <!-- MAIN -->
    <div class="main">

        <h1>Dashboard Admin</h1>
        <p>Selamat datang di panel admin</p>

        <div class="cards">

            <!-- KEGIATAN -->
            <div class="card">
                <h3>Kegiatan</h3>
                <p>Kelola data kegiatan</p>
                <a href="kegiatan/index.php">Masuk</a>
            </div>

            <!-- GALERI -->
            <div class="card">
                <h3>Galeri</h3>
                <p>Kelola gambar galeri</p>
                <a href="galeri/index.php">Masuk</a>
            </div>

            <!-- LAYANAN -->
            <div class="card">
                <h3>Layanan</h3>
                <p>Kelola layanan</p>
                <a href="layanan/index.php">Masuk</a>
            </div>

            <!-- BACKGROUND (SUDAH DIPISAH) -->
            <div class="card">
                <h3>Background</h3>
                <p>Atur background semua halaman</p>
                <a href="setting.php">Masuk</a>
            </div>

        </div>

    </div>

</div>

</body>
</html>