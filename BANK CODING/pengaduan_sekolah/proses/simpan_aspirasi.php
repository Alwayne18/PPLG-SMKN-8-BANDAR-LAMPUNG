<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['id_user'])) {
    header("location:../auth/login.php");
    exit;
}

$id_user  = $_SESSION['id_user'];
$kategori = $_POST['kategori'];
$isi      = $_POST['isi'];
$tanggal  = date('Y-m-d');

mysqli_query($koneksi, "
INSERT INTO aspirasi (id_user, kategori, isi, tanggal, status)
VALUES ('$id_user', '$kategori', '$isi', '$tanggal', 'baru')
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Aspirasi Terkirim</title>

<style>
body{
    background:#f6f8fb;
    font-family:'Segoe UI', sans-serif;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.card{
    background:#fff;
    padding:40px;
    border-radius:18px;
    box-shadow:0 15px 30px rgba(0,0,0,0.08);
    text-align:center;
    width:420px;
}

h2{
    color:#2b7cff;
    margin-bottom:10px;
}

p{
    color:#555;
    margin-bottom:25px;
    font-size:14px;
}

.btn{
    display:inline-block;
    padding:12px 24px;
    border-radius:25px;
    background:#2b7cff;
    color:#fff;
    text-decoration:none;
    font-size:14px;
    transition:0.3s;
}

.btn:hover{
    background:#1f5fd1;
}

.title{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:10px;
    color:#2b7cff;
}

.icon{
    width:22px;
    height:22px;
}

</style>
</head>

<body>

<div class="card">
    <h2 class="title"> <img src="../assets/icons/centang.svg" class="icon"> Aspirasi Berhasil Dikirim</h2>
    <p>Terima kasih telah menyampaikan aspirasi Anda.</p>

    <a href="../siswa/dashboard.php" class="btn">Kembali ke Dashboard</a>
</div>

</body>
</html>
