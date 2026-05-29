<?php
session_start();
include "../../config/koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location: ../../login.php");
    exit;
}

$data = mysqli_query($conn,"SELECT * FROM kegiatans ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Kegiatan Admin</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../css/kegiatan-admin.css">

</head>
<body>

<!-- HEADER -->
<div class="kg-header">
    <h2>📋 Data Kegiatan</h2>
    <a href="tambah.php" class="btn">+ Tambah Data</a>
</div>

<!-- GRID -->
<div class="kg-grid">

<?php while($d=mysqli_fetch_array($data)){ ?>
    
    <div class="kg-card">

        <img src="../../img/<?= $d['gambar'] ?>">

        <div class="kg-body">
            <h3><?= $d['judul'] ?></h3>

            <p><?= $d['deskripsi'] ?></p>

            <small><?= $d['tanggal'] ?></small>

            <div class="aksi">
                <a href="edit.php?id=<?= $d['id'] ?>">Edit</a>
                <a href="hapus.php?id=<?= $d['id'] ?>" 
                   onclick="return confirm('Hapus data?')" 
                   class="hapus">Hapus</a>
            </div>
        </div>

    </div>

<?php } ?>

</div>

</body>
</html>