<?php
include "../config/koneksi.php";

if (isset($_POST['login'])) {
    $u = $_POST['username'];
    $p = $_POST['password'];

    $q = mysqli_query($koneksi,"SELECT * FROM users WHERE username='$u'");
    $d = mysqli_fetch_assoc($q);

    if ($d && password_verify($p, $d['password'])) {
        $_SESSION['id'] = $d['id'];
        $_SESSION['role'] = $d['role'];

        header("Location: ../index.php");
    } else {
        echo "Login gagal";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<style>
body{
    background:#f6eadd;
    font-family:Arial;
}
.box{
    width:350px;
    background:white;
    padding:30px;
    margin:100px auto;
    border-radius:15px;
}
input,button{
    width:100%;
    padding:10px;
    margin:10px 0;
}
button{
    background:#6b5b95;
    color:white;
    border:none;
}
</style>
</head>
<body>
<div class="box">
<h2>Login</h2>
<form method="post">
<input name="username" placeholder="Username">
<input name="password" type="password" placeholder="Password">
<button name="login">Login</button>
</form>
</div>
</body>
</html>
