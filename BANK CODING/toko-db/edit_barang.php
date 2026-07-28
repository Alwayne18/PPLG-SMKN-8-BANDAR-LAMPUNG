<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM barang WHERE id=$id"));

if (isset($_POST['update'])) {
    $nama = $_POST['nama_barang'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    mysqli_query($conn, "UPDATE barang SET nama_barang='$nama', harga='$harga', stok='$stok' WHERE id=$id");
    header("Location: data_barang.php");
}
?>
<form method="POST">
    <h2>Edit Barang</h2>
    <input type="text" name="nama_barang" value="<?= $data['nama_barang'] ?>" required><br>
    <input type="number" name="harga" value="<?= $data['harga'] ?>" required><br>
    <input type="number" name="stok" value="<?= $data['stok'] ?>" required><br>
    <button type="submit" name="update">Simpan</button>
</form>
