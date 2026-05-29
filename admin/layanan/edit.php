<?php
session_start();
include "../../config/koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location: ../../login.php");
    exit;
}

$id = $_GET['id'];
$data = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM layanan WHERE id='$id'"));

function upload($name){
    if(empty($_FILES[$name]['name'])) return null;

    $tmp = $_FILES[$name]['tmp_name'];
    $ext = strtolower(pathinfo($_FILES[$name]['name'], PATHINFO_EXTENSION));

    if(!in_array($ext, ['jpg','jpeg','png'])){
        die("Format harus JPG/JPEG/PNG");
    }

    if($_FILES[$name]['size'] > 2000000){
        die("Max ukuran 2MB");
    }

    $file = time()."_".rand(1000,9999).".".$ext;
    move_uploaded_file($tmp, "../../img/".$file);

    return $file;
}

if(isset($_POST['update'])){
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];

    $gambar = upload('gambar');

    if($gambar){
        mysqli_query($conn,"UPDATE layanan SET
            judul='$judul',
            deskripsi='$deskripsi',
            harga='$harga',
            gambar='$gambar'
            WHERE id='$id'");
    } else {
        mysqli_query($conn,"UPDATE layanan SET
            judul='$judul',
            deskripsi='$deskripsi',
            harga='$harga'
            WHERE id='$id'");
    }

    echo "<script>alert('Berhasil diupdate');window.location='index.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Layanan</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../css/tambah-layanan.css">

</head>
<body>

<div class="tl-wrap">

    <div class="tl-card">

        <h2>Edit Layanan</h2>

        <form method="POST" enctype="multipart/form-data">

            <label>Judul</label>
            <input type="text" name="judul" value="<?= $data['judul'] ?>" required>

            <label>Deskripsi</label>
            <textarea name="deskripsi" required><?= $data['deskripsi'] ?></textarea>

            <label>Harga</label>
            <input type="number" name="harga" value="<?= $data['harga'] ?>" required>

            <label>Gambar Saat Ini</label>
            <img src="../../img/<?= $data['gambar'] ?>" class="tl-img">

            <label>Ganti Gambar</label>
            <input type="file" name="gambar" onchange="preview(event)">

            <img id="preview" class="tl-img" style="display:none;">

            <button name="update">Update</button>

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