<?php
include "../config/koneksi.php";

$judul = $_POST['judul'];
$penulis = $_POST['penulis'];
$penerbit = $_POST['penerbit'];
$tahun = $_POST['tahun'];

$foto = $_FILES['foto']['name'];
$tmp = $_FILES['foto']['tmp_name'];

move_uploaded_file($tmp, "../assets/img/buku/".$foto);

mysqli_query($koneksi, "INSERT INTO buku 
(Judul, Penulis, Penerbit, TahunTerbit, Foto)
VALUES ('$judul','$penulis','$penerbit','$tahun','$foto')");

header("Location: buku.php");
