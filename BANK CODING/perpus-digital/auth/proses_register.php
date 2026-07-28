<?php
include "../config/koneksi.php";

$nama = $_POST['nama'];
$username = $_POST['username'];
$email = $_POST['email'];
$password = md5($_POST['password']);
$role = $_POST['role'];

mysqli_query($koneksi, "INSERT INTO user 
(NamaLengkap, Username, Email, Password, Role)
VALUES ('$nama','$username','$email','$password','$role')");

header("Location: login.php");
