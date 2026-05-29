<form method="POST" enctype="multipart/form-data">

<input type="text" name="judul" value="<?= $d['judul'] ?>" required><br><br>

<textarea name="deskripsi" required><?= $d['deskripsi'] ?></textarea><br><br>

<p>Gambar lama:</p>
<img src="../../img/<?= $d['gambar'] ?>" width="150"><br><br>

<input type="file" name="gambar"><br><br>

<button name="update">Update</button>

</form>