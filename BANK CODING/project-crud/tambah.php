<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku</title>
</head>
<body>

<h2>Tambah Buku</h2>
<form method="post" enctype="multipart/form-data">
    Judul: <input type="text" name="judul" required><br>
    Penulis: <input type="text" name="penulis" required><br>
    Tahun Terbit: <input type="date" name="tahun_terbit" required><br>
    Foto Buku: <input type="file" name="foto_buku" required><br>
    <input type="submit" name="submit" value="Simpan">
</form>

<?php
if (isset($_POST['submit'])) {
    include "koneksi.php";

    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $foto_buku = $_FILES['foto_buku']['name'];
    $tmp_name = $_FILES['foto_buku']['tmp_name'];

    move_uploaded_file($tmp_name, to: "images/".$foto_buku);

    $query = "INSERT INTO buku (judul, penulis, tahun_terbit, foto_buku) VALUES ('$judul', '$penulis', '$tahun_terbit', '$foto_buku')";
    mysqli_query($connect, $query);

    header("location: index.php");
}
?>

</body>
</html>
