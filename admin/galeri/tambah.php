<?php
session_start();
include "../../config/koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location: ../../login.php");
    exit;
}

function upload($name){
    if(empty($_FILES[$name]['name'])) return null;

    $tmp = $_FILES[$name]['tmp_name'];
    $ext = strtolower(pathinfo($_FILES[$name]['name'], PATHINFO_EXTENSION));

    if(!in_array($ext, ['jpg','jpeg','png'])){
        die("Format harus JPG/JPEG/PNG");
    }

    if($_FILES[$name]['size'] > 2000000){
        die("Max 2MB");
    }

    $file = time()."_".rand(1000,9999).".".$ext;
    move_uploaded_file($tmp, "../../img/".$file);

    return $file;
}

if(isset($_POST['simpan'])){
    $judul = $_POST['judul'];
    $gambar = upload('gambar');

    mysqli_query($conn,"INSERT INTO galeris(judul,gambar) VALUES('$judul','$gambar')");

    echo "<script>alert('Berhasil ditambahkan');window.location='index.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Galeri</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../css/tambah-galeri.css">

</head>
<body>

<div class="tg-wrap">

    <div class="tg-card">

        <h2>Tambah Galeri</h2>

        <form method="POST" enctype="multipart/form-data">

            <label>Judul</label>
            <input type="text" name="judul" placeholder="Masukkan judul..." required>

            <label>Gambar</label>
            <input type="file" name="gambar" required onchange="preview(event)">

            <img id="preview" class="tg-img" style="display:none;">

            <button name="simpan">Simpan</button>

        </form>

    </div>

</div>

<script>
function preview(e){
    let img = document.getElementById('preview');
    img.src = URL.createObjectURL(e.target.files[0]);
    img.style.display = "block";
}
</script>

</body>
</html>