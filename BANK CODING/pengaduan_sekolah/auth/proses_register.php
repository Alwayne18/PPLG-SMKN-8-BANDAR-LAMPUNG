<?php
include "../config/koneksi.php";

$nama     = $_POST['nama'];
$username = $_POST['username'];
$password = $_POST['password'];

// cek username
$cek = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username'");
if (mysqli_num_rows($cek) > 0) {
    echo "Username sudah digunakan!";
    exit;
}

// simpan siswa
mysqli_query($koneksi, "
INSERT INTO user (nama, username, password, role)
VALUES ('$nama','$username','$password','siswa')
");

echo "Registrasi berhasil! <a href='login.php'>Login</a>";
