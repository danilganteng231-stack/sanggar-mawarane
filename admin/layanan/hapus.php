<?php
include "../../config/koneksi.php";

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM layanan WHERE id='$id'");

header("location:index.php");
?>