<?php
include "../config/koneksi.php";
if($_SESSION['role']!='admin'){
    header("Location: ../index.php");
}
?>
<h2>Dashboard Admin</h2>
<a href="buku.php">Kelola Buku</a> |
<a href="laporan.php">Laporan</a>
