<?php
// Ubah data koneksi sesuai server InfinityFree kamu.
// Contoh nilai InfinityFree:
// host: sql***.epizy.com
// username: epiz_12345678
// password: password_kamu
// database: epiz_12345678_nama_db

$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "sanggar_mawarane";

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
