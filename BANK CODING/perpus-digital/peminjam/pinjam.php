<?php
session_start();
include "../config/koneksi.php";

$iduser = $_SESSION['id'];
$idbuku = $_GET['id'];

mysqli_query($koneksi, "INSERT INTO peminjaman
(UserID, BukuID, TanggalPeminjaman, StatusPeminjaman)
VALUES ('$iduser','$idbuku',NOW(),'Dipinjam')");

header("Location: dashboard.php");
