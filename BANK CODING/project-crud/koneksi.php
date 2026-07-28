<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "toko_buku";

$connect = mysqli_connect($host, $user, $password, $dbname);

if (!$connect) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
