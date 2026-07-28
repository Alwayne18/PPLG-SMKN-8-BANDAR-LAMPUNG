<?php
include "koneksi.php";
$kode_buku = $_GET['kode_buku'];

// Hapus file foto
$query = "SELECT foto_buku FROM buku WHERE kode_buku='$kode_buku'";
$result = mysqli_query($connect, $query);
$data = mysqli_fetch_assoc($result);

if (is_file("images/".$data['foto_buku'])) {
    unlink("images/".$data['foto_buku']);
}

// Hapus data
$query = "DELETE FROM buku WHERE kode_buku='$kode_buku'";
mysqli_query($connect, $query);

header("location: index.php");
?>
