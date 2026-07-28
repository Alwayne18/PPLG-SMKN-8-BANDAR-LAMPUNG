<?php
session_start();
include "../config/koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($koneksi,"
SELECT * FROM user 
WHERE username='$username' AND password='$password'
");

$data = mysqli_fetch_array($query);
$cek  = mysqli_num_rows($query);

if ($cek > 0) {
    $_SESSION['id_user'] = $data['id_user'];
    $_SESSION['nama']    = $data['nama'];
    $_SESSION['role']    = $data['role'];

    if ($data['role'] == 'admin') {
        header("location:../admin/dashboard.php");
    } else {
        header("location:../siswa/dashboard.php");
    }
} else {
    echo "Login gagal!";
}
