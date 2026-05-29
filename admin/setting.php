<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location: ../login.php");
    exit;
}

// ambil data
$data = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pengaturan WHERE id=1"));

// function upload
function upload($name){
    if(empty($_FILES[$name]['name'])){
        return null;
    }

    $tmp = $_FILES[$name]['tmp_name'];
    $ext = strtolower(pathinfo($_FILES[$name]['name'], PATHINFO_EXTENSION));

    if(!in_array($ext, ['jpg','jpeg','png'])){
        die("Format harus JPG/JPEG/PNG");
    }

    $file = time() . "_" . rand(1000,9999) . "." . $ext;

    move_uploaded_file($tmp, "../img/".$file);

    return $file;
}

// simpan
if(isset($_POST['simpan'])){

    $b1 = upload('bg1') ?: $data['bg_beranda'];
    $b2 = upload('bg2') ?: $data['bg_profil'];
    $b3 = upload('bg3') ?: $data['bg_kegiatan'];
    $b4 = upload('bg4') ?: $data['bg_galeri'];
    $b5 = upload('bg5') ?: $data['bg_layanan'];

    mysqli_query($conn,"UPDATE pengaturan SET
        bg_beranda='$b1',
        bg_profil='$b2',
        bg_kegiatan='$b3',
        bg_galeri='$b4',
        bg_layanan='$b5'
        WHERE id=1");

    echo "<script>alert('Berhasil disimpan');window.location='setting.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Setting Background</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/setting.css">

</head>
<body>

<div class="main">

<h2>🎨 Setting Background</h2>

<form method="POST" enctype="multipart/form-data">

<p>Beranda</p>
<img src="../img/<?= $data['bg_beranda'] ?>" onerror="this.style.display='none'">
<input type="file" name="bg1">

<p>Profil</p>
<img src="../img/<?= $data['bg_profil'] ?>" onerror="this.style.display='none'">
<input type="file" name="bg2">

<p>Kegiatan</p>
<img src="../img/<?= $data['bg_kegiatan'] ?>" onerror="this.style.display='none'">
<input type="file" name="bg3">

<p>Galeri</p>
<img src="../img/<?= $data['bg_galeri'] ?>" onerror="this.style.display='none'">
<input type="file" name="bg4">

<p>Layanan</p>
<img src="../img/<?= $data['bg_layanan'] ?>" onerror="this.style.display='none'">
<input type="file" name="bg5">

<button name="simpan">Simpan Background</button>

</form>

</div>

</body>
</html>