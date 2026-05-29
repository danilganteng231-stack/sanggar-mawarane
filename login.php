<?php
session_start();
include "config/koneksi.php";

if(isset($_POST['login'])){
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $q = mysqli_query($conn, "SELECT * FROM admin WHERE username='$user' AND password='$pass'");

    if(mysqli_num_rows($q) > 0){
        $_SESSION['login'] = true;
        header("Location: admin/index.php");
        exit;
    } else {
        $error = "Username / Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Admin</title>

<!-- PATH BENAR -->
<link rel="stylesheet" href="admin/css/login.css">

<!-- Biar CSS gak ke-cache -->
<meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
</head>
<body>

<div class="login-box">
    <h2>Admin Login</h2>

    <?php if(isset($error)){ ?>
        <div class="error"><?= $error ?></div>
    <?php } ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login">Masuk</button>
    </form>
</div>

</body>
</html>