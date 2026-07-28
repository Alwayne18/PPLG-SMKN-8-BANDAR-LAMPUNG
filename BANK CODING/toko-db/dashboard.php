<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav>
        <h2>Dashboard Toko</h2>
        <a href="data_barang.php">Data Barang</a>
        <a href="laporan.php">Laporan</a>
        <a href="logout.php">Logout</a>
    </nav>
    <main>
        <h3>Selamat datang di Dashboard!</h3>
    </main>
</body>
</html>
