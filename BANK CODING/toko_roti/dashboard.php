<?php
session_start();
include 'config.php';
if ($_SESSION['role'] != 'admin') {
    header("Location: index.php");
}

$roti = mysqli_query($koneksi, "SELECT * FROM roti");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <h1>Dashboard Admin</h1>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="laporan.php">Laporan Penjualan</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <h2>Data Roti</h2>
        <a href="tambah_roti.php">+ Tambah Roti</a>
        <table border="1">
            <tr>
                <th>No</th>
                <th>Nama Roti</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
            <?php $no=1; while($data = mysqli_fetch_assoc($roti)): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $data['nama_roti']; ?></td>
                <td><?= $data['harga']; ?></td>
                <td><?= $data['stok']; ?></td>
                <td>
                    <a href="edit_roti.php?id=<?= $data['id']; ?>">Edit</a> |
                    <a href="hapus_roti.php?id=<?= $data['id']; ?>">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>
