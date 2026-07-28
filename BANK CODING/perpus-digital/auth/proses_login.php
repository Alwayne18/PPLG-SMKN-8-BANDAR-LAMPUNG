<?php
session_start();
include "../config/koneksi.php";

$username = $_POST['username'];
$password = md5($_POST['password']);

$query = mysqli_query($koneksi, "SELECT * FROM user WHERE Username= 'username' AND Password='$password'");
$data = mysqli_fetch_assoc($query);

if ($data){
    $_SESSION['id'] = $data['UserID'];
    $_SESSION['role'] = $data['Role'];

    if($data['Role'] == 'admin'){
        header("Location: ../admin/dashboard.php");
    } elseif($data['Role'] == 'petugas'){
        header("Location: ../petugas/dashboard.php");
    } else {
        header("location: ../peminjam/dashboard.php");
    }
} else{
    echo "Login Gagal";
}