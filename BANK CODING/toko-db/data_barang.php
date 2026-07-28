<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

$barang = mysqli_query($conn, "SELECT * FROM barang");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Barang</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="tambah_barang.php">Tambah Barang</a>
    <a href="laporan.php">Laporan</a>
    <a href="logout.php">Logout</a>
</nav>
<main>
    <h2>Data Barang</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th><th>Nama Barang</th><th>Harga</th><th>Stok</th><th>Aksi</th>
        </tr>
        <?php while ($b = mysqli_fetch_assoc($barang)): ?>
        <tr>
            <td><?= $b['id'] ?></td>
            <td><?= $b['nama_barang'] ?></td>
            <td><?= $b['harga'] ?></td>
            <td><?= $b['stok'] ?></td>
            <td>
                <a href="edit_barang.php?id=<?= $b['id'] ?>">Edit</a> | 
                <a href="hapus_barang.php?id=<?= $b['id'] ?>" onclick="return confirm('Yakin?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</main>
</body>
</html>
