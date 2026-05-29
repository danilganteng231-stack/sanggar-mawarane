<?php 
require_once "config/koneksi.php";

/* PAKAI VAR KONEKSI YANG BENAR */
if (!isset($conn)) {
    die("Koneksi tidak terbaca!");
}

/* QUERY */
$query = mysqli_query($conn, "SELECT * FROM galeris ORDER BY id DESC");
if (!$query) {
    die("Query error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Galeri</title>

<link rel="stylesheet" href="css/navbar.css">

<style>
*{box-sizing:border-box;margin:0;padding:0}
body{background:#f1f5f9;font-family:'Poppins',sans-serif}

.galeri-grid{
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(250px,1fr));
    grid-auto-rows: 1fr;
    gap:20px;
    padding:20px;
}

.galeri-card{
    display:flex;
    flex-direction:column;
    min-height:360px;
    background:#fff;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.galeri-card img{
    width:100%;
    height:200px;
    object-fit:cover;
    display:block;
}

.galeri-text{
    flex:1;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
    padding:16px;
    text-align:center;
    min-height:120px;
}

.galeri-text h3{
    margin-bottom:12px;
    font-size:18px;
    line-height:1.4;
}

.galeri-text p{
    color:#475569;
    font-size:14px;
    line-height:1.6;
    flex:1 1 auto;
    min-height:calc(1.6em * 3);
}
</style>

</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <h2>MAWA RANE</h2>
    <div class="menu">
        <a href="index.php">Beranda</a>
        <a href="profil.php">Profil</a>
        <a href="kegiatan.php">Kegiatan</a>
        <a href="galeri.php">Galeri</a>
        <a href="layanan.php">Layanan</a>
        <a href="login.php" class="btn-login">Login</a>
    </div>
</div>

<!-- HERO -->
<div class="hero" style="background-image:url('img/bg.jpg');">
    <h1>Galeri</h1>
</div>

<!-- GALERI -->
<div class="container">

<?php if(mysqli_num_rows($query) > 0): ?>

<div class="galeri-grid">

<?php while($data = mysqli_fetch_assoc($query)): ?>

<?php
/* 🔥 AMBIL NAMA GAMBAR (support 2 kemungkinan kolom) */
$foto = '';

if (!empty($data['foto'])) {
    $foto = $data['foto'];
} elseif (!empty($data['gambar'])) {
    $foto = $data['gambar'];
}

/* 🔥 CEK PATH (uploads & img) */
$path1 = "uploads/" . $foto;
$path2 = "img/" . $foto;

if (!empty($foto) && file_exists($path1)) {
    $final = $path1;
} elseif (!empty($foto) && file_exists($path2)) {
    $final = $path2;
} else {
    $final = "img/default.jpg"; // fallback
}
?>

<div class="galeri-card">
    <img src="<?= $final ?>" alt="gambar">

    <div class="galeri-text">
        <h3><?= htmlspecialchars($data['judul']) ?></h3>
    </div>
</div>

<?php endwhile; ?>

</div>

<?php else: ?>
<p style="text-align:center;">Belum ada data galeri</p>
<?php endif; ?>

</div>

</body>
</html>