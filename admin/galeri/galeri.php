<?php include "config/koneksi.php"; ?>

<h2>Galeri Sanggar</h2>

<?php
$data = mysqli_query($conn,"SELECT * FROM galeris ORDER BY id DESC");

while($d=mysqli_fetch_array($data)){
?>
<div style="display:inline-block; margin:10px;">
    <img src="img/<?= $d['gambar'] ?>" width="200"><br>
    <center><?= $d['judul'] ?></center>
</div>
<?php } ?>