<?php include "config/koneksi.php"; ?>

<h2>Kegiatan Sanggar</h2>

<?php
$data = mysqli_query($conn,"SELECT * FROM kegiatans ORDER BY id DESC");

while($d=mysqli_fetch_array($data)){
?>
<div style="margin-bottom:20px;">
    <h3><?= $d['judul'] ?></h3>
    <p><?= $d['tanggal'] ?></p>
    <img src="img/<?= $d['gambar'] ?>" width="300"><br>
    <p><?= $d['deskripsi'] ?></p>
</div>
<?php } ?>