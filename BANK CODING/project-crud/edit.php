<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
</head>
<body>

<h2>Edit Buku</h2>

<?php
include "koneksi.php";
$kode_buku = $_GET['kode_buku'];
$query = "SELECT * FROM buku WHERE kode_buku='$kode_buku'";
$result = mysqli_query($connect, $query);
$data = mysqli_fetch_assoc($result);
?>

<form method="post" enctype="multipart/form-data">
    Judul: <input type="text" name="judul" value="<?= $data['judul'] ?>" required><br>
    Penulis: <input type="text" name="penulis" value="<?= $data['penulis'] ?>" required><br>
    Tahun Terbit: <input type="date" name="tahun_terbit" value="<?= $data['tahun_terbit'] ?>" required><br>
    Foto Buku: <input type="file" name="foto_buku"><br>
    <input type="submit" name="submit" value="Update">
</form>

<?php
if (isset($_POST['submit'])) {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $foto_buku = $data['foto_buku'];

    if ($_FILES['foto_buku']['name']) {
        unlink("images/".$foto_buku);
        $foto_buku = $_FILES['foto_buku']['name'];
        $tmp_name = $_FILES['foto_buku']['tmp_name'];
        move_uploaded_file($tmp_name, "images/".$foto_buku);
    }

    $query = "UPDATE buku SET judul='$judul', penulis='$penulis', tahun_terbit='$tahun_terbit', foto_buku='$foto_buku' WHERE kode_buku='$kode_buku'";
    mysqli_query($connect, $query);

    header("location: index.php");
}
?>

</body>
</html>
