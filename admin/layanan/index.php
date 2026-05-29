<?php
session_start();
include "../../config/koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location: ../../login.php");
    exit;
}

$data = mysqli_query($conn,"SELECT * FROM layanan ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Layanan Admin</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../css/layanan-admin.css">

</head>
<body>

<!-- HEADER -->
<div class="la-header">
    <h2>💼 Layanan</h2>
    <a href="tambah.php" class="btn">+ Tambah Layanan</a>
</div>

<!-- GRID -->
<div class="la-grid">

    <?php if(mysqli_num_rows($data)==0){ ?>
        <p>Belum ada data layanan...</p>
    <?php } ?>

    <?php while($d=mysqli_fetch_array($data)){ ?>
    <div class="la-card">

        <img src="../../img/<?= $d['gambar'] ?>">

        <div class="la-body">
            <h3><?= $d['judul'] ?></h3>

            <p><?= $d['deskripsi'] ?></p>

            <div class="harga">
                Rp <?= number_format($d['harga']) ?>
            </div>

            <div class="aksi">
                <a href="edit.php?id=<?= $d['id'] ?>">Edit</a>
                <a href="hapus.php?id=<?= $d['id'] ?>" onclick="return confirm('Hapus data?')" class="hapus">Hapus</a>
            </div>
        </div>

    </div>
    <?php } ?>

</div>

</body>
</html>