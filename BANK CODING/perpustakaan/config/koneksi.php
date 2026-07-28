<?php
$koneksi = mysqli_connect("localhost","root","","perpustakaan");
session_start();
if (!$koneksi) {
    die("Koneksi gagal");
}
?>
