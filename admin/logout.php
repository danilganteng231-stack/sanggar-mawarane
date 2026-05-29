<?php
session_start();
session_destroy();

// arahkan ke halaman WEB (bukan login admin)
header("Location: ../index.php");
exit;
?>