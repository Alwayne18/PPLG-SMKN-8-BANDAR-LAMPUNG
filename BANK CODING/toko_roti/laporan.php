<?php
session_start();
include 'config.php';
if ($_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

$laporan = mysqli_query($koneksi, "
SELECT laporan.*, roti.nama_roti 
FROM laporan JOIN roti ON laporan.id_roti = roti.id
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan</title>
    <link rel="stylesheet" href="style.css">
    <style>
        
        .no-print {
            margin: 15px 0;
        }
        @media print {
            .no-print {
                display: none;
            }
            nav {
                display: none;
            }
            table {
                width: 100%;
                border-collapse: collapse;
            }
            th, td {
                border: 1px solid #333;
                padding: 8px;
            }
            th {
                background-color: #eee;
            }
        }
    </style>
</head>
<body>
    <nav>
        <h1>Laporan Penjualan</h1>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="no-print">
            <button onclick="window.print()">🖨️ Cetak Laporan</button>
        </div>

        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>No</th>
                <th>Nama Roti</th>
                <th>Jumlah</th>
                <th>Total Harga</th>
                <th>Tanggal</th>
            </tr>
            <?php $no=1; while($data = mysqli_fetch_assoc($laporan)): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $data['nama_roti']; ?></td>
                <td><?= $data['jumlah']; ?></td>
                <td>Rp <?= number_format($data['total_harga'], 0, ',', '.'); ?>,-</td>
                <td><?= $data['tanggal']; ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>
