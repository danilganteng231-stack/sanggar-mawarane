<?php
session_start();
include "config/koneksi.php";

// kalau sudah login → langsung ke dashboard
if(isset($_SESSION['login'])){
    header("Location: admin/index.php");
    exit;
}

if(isset($_POST['login'])){

    $user = $_POST['username'];
    $pass = $_POST['password'];

    $data = mysqli_query($conn,"SELECT * FROM admin WHERE username='$user' AND password='$pass'");
    $cek = mysqli_num_rows($data);

    if($cek > 0){
        $_SESSION['login'] = true;

        // pakai JS biar tidak gagal
        echo "<script>
            window.location.href='admin/index.php';
        </script>";
        exit;
    } else {
        $error = "Username / Password salah";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
</head>
<body>

<h2>Login Admin</h2>

<form method="POST">
    <input type="text" name="username" placeholder="Username" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button name="login">Login</button>
</form>

<?php
if(isset($error)){
    echo "<p style='color:red;'>$error</p>";
}
?>

</body>
</html>