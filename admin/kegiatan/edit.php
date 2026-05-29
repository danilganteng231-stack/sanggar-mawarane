<?php
session_start();
include "../../config/koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location: ../../login.php");
    exit;
}

$id = $_GET['id'] ?? 0;
$data = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM kegiatans WHERE id='$id'"));

function upload($name){
    if(empty($_FILES[$name]['name'])) return null;

    $tmp = $_FILES[$name]['tmp_name'];
    $ext = strtolower(pathinfo($_FILES[$name]['name'], PATHINFO_EXTENSION));

    if(!in_array($ext, ['jpg','jpeg','png'])){
        die("Format harus JPG/JPEG/PNG");
    }

    $file = time()."_".rand(1000,9999).".".$ext;
    move_uploaded_file($tmp, "../../img/".$file);
    return $file;
}

if(isset($_POST['update'])){
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];

    $gambar = upload('gambar');

    if($gambar){
        mysqli_query($conn,"UPDATE kegiatans SET
            judul='$judul',
            deskripsi='$deskripsi',
            gambar='$gambar'
            WHERE id='$id'");
    }else{
        mysqli_query($conn,"UPDATE kegiatans SET
            judul='$judul',
            deskripsi='$deskripsi'
            WHERE id='$id'");
    }

    echo "<script>alert('Berhasil diupdate');window.location='index.php';</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Kegiatan</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../css/edit-kegiatan.css">

</head>
<body>

<div class="ek-wrap">

    <div class="ek-card">

        <!-- HEADER -->
        <div class="ek-header">
            <h2>Edit Kegiatan</h2>
            <p>Kelola konten dengan tampilan profesional</p>
        </div>

        <!-- GRID -->
        <div class="ek-grid">

            <!-- LEFT (FORM) -->
            <form method="POST" enctype="multipart/form-data" class="ek-form">

                <div class="ek-group">
                    <label>Judul</label>
                    <input type="text" name="judul" value="<?= $data['judul'] ?>" required>
                </div>

                <div class="ek-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" required><?= $data['deskripsi'] ?></textarea>
                </div>

                <div class="ek-group">
                    <label>Upload Gambar Baru</label>
                    <input type="file" name="gambar" onchange="preview(event)">
                </div>

                <button class="ek-btn" name="update">Simpan Perubahan</button>

            </form>

            <!-- RIGHT (PREVIEW) -->
            <div class="ek-preview-box">

                <h3>Preview</h3>

                <img src="../../img/<?= $data['gambar'] ?>" class="ek-img" id="imgLama">

                <img id="previewBaru" class="ek-img ek-hidden">

                <div class="ek-info">
                    <p><b>Tips:</b></p>
                    <small>
                        Gunakan gambar resolusi bagus<br>
                        Format: JPG / PNG<br>
                        Tampilan akan otomatis menyesuaikan
                    </small>
                </div>

            </div>

        </div>

    </div>

</div>

<script>
function preview(e){
    let img = document.getElementById('previewBaru');
    img.src = URL.createObjectURL(e.target.files[0]);
    img.classList.remove('ek-hidden');
}
</script>

</body>
</html>