<?php
session_start();
include 'config.php';
if ($_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_roti'];
    $harga = str_replace(['.', ','], '', $_POST['harga']); // ← pastikan harga disimpan sebagai angka
    $stok = $_POST['stok'];
    $gambar = $_FILES['gambar']['name'];

    $tmp = $_FILES['gambar']['tmp_name'];
    $path = "uploads/" . $gambar;
    move_uploaded_file($tmp, $path);

    $query = "INSERT INTO roti (nama_roti, harga, stok, gambar) VALUES ('$nama', '$harga', '$stok', '$gambar')";
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Roti berhasil ditambahkan!'); window.location='dashboard.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan roti!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Roti</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Tambah Data Roti</h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="nama_roti" placeholder="Nama Roti" required><br>
            <input type="text" name="harga" placeholder="Harga (contoh: 15.000)" required><br>
            <input type="number" name="stok" placeholder="Stok" required><br>
            <input type="file" name="gambar" required><br>
            <button type="submit" name="simpan">Simpan</button>
        </form>
        <br>
        <a href="dashboard.php">← Kembali</a>
    </div>
</body>
</html>
