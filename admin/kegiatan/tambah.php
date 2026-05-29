<?php
session_start();
include "../../config/koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location: ../../login.php");
    exit;
}

if(isset($_POST['simpan'])){

    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $tanggal = $_POST['tanggal'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    move_uploaded_file($tmp, "../../img/".$gambar);

    mysqli_query($conn,"INSERT INTO kegiatans VALUES(NULL,'$judul','$deskripsi','$tanggal','$gambar')");

    echo "<script>alert('Data berhasil ditambahkan'); window.location='index.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Tambah Kegiatan</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../css/kegiatan.css">

</head>
<body>

<div class="form-container">

    <h2>➕ Tambah Kegiatan</h2>

    <form method="POST" enctype="multipart/form-data">

        <input type="text" name="judul" placeholder="Judul Kegiatan" required>

        <textarea name="deskripsi" placeholder="Deskripsi" required></textarea>

        <input type="date" name="tanggal" required>

        <input type="file" name="gambar" required>

        <button name="simpan">Simpan</button>

    </form>

</div>

</body>
</html>