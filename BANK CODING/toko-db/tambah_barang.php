<?php
include 'koneksi.php';
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama_barang'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    mysqli_query($conn, "INSERT INTO barang (nama_barang, harga, stok) VALUES ('$nama', '$harga', '$stok')");
    header("Location: data_barang.php");
}
?>
<form method="POST">
    <h2>Tambah Barang</h2>
    <input type="text" name="nama_barang" placeholder="Nama Barang" required><br>
    <input type="number" name="harga" placeholder="Harga" required><br>
    <input type="number" name="stok" placeholder="Stok" required><br>
    <button type="submit" name="tambah">Tambah</button>
</form>
