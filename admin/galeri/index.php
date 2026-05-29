<?php
session_start();
include "../../config/koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location: ../../login.php");
    exit;
}

$data = mysqli_query($conn,"SELECT * FROM galeris ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Galeri Admin</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../css/galeri-admin.css">

</head>
<body>

<!-- HEADER -->
<div class="ga-header">
    <h2>📷 Galeri</h2>
    <a href="tambah.php" class="btn">+ Tambah Gambar</a>
</div>

<!-- CONTENT -->
<div class="ga-grid">

    <?php if(mysqli_num_rows($data)==0){ ?>
        <p>Belum ada data...</p>
    <?php } ?>

    <?php while($d=mysqli_fetch_array($data)){ ?>
    <div class="ga-card">

        <img src="../../img/<?= $d['gambar'] ?>">

        <div class="ga-body">
            <h4><?= $d['judul'] ?></h4>

            <a href="hapus.php?id=<?= $d['id'] ?>" 
               onclick="return confirm('Hapus data?')" 
               class="hapus">Hapus</a>
        </div>

    </div>
    <?php } ?>

</div>

</body>
</html>