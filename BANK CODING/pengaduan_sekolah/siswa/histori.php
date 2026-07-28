<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("location:../auth/login.php");
    exit;
}

$id = $_SESSION['id_user'];

$data = mysqli_query($koneksi,"
SELECT aspirasi.*, feedback.tanggapan 
FROM aspirasi
LEFT JOIN feedback ON aspirasi.id_aspirasi = feedback.id_aspirasi
WHERE aspirasi.id_user='$id'
ORDER BY aspirasi.tanggal DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Histori Aspirasi</title>

<style>
body{
    background:#f6f8fb;
    font-family:'Segoe UI', sans-serif;
}

.container{
    max-width:1100px;
    margin:60px auto;
    background:#fff;
    padding:30px;
    border-radius:18px;
    box-shadow:0 15px 30px rgba(0,0,0,0.08);
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.header h3{
    color:#2b7cff;
}

.back{
    text-decoration:none;
    font-size:14px;
    color:#2b7cff;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#e8f0ff;
    padding:14px;
    text-align:left;
    font-size:14px;
}

td{
    padding:14px;
    font-size:14px;
    color:#444;
    vertical-align:top;
}

tr:nth-child(even){
    background:#f9fbff;
}

/* STATUS BADGE */
.status{
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:500;
    display:inline-block;
}

.baru{
    background:#e0f2fe;
    color:#0284c7;
}

.diproses{
    background:#fef9c3;
    color:#ca8a04;
}

.selesai{
    background:#dcfce7;
    color:#16a34a;
}

/* FEEDBACK */
.feedback{
    font-size:13px;
    color:#555;
    line-height:1.5;
}
.empty{
    color:#999;
    font-style:italic;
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

<div class="container">

    <div class="header">
        <h3 class="title"> <img src="../assets/icons/data.svg" class="icon">Histori Aspirasi</h3>
        <a href="dashboard.php" class="back">← Kembali</a>
    </div>

    <table>
        <tr>
            <th>Kategori</th>
            <th>Aspirasi</th>
            <th>Status</th>
            <th>Umpan Balik</th>
        </tr>

        <?php while($d = mysqli_fetch_array($data)) { ?>
        <tr>
            <td><?= $d['kategori']; ?></td>
            <td><?= nl2br($d['isi']); ?></td>
            <td>
                <span class="status <?= $d['status']; ?>">
                    <?= ucfirst($d['status']); ?>
                </span>
            </td>
            <td class="feedback">
                <?= $d['tanggapan'] ? nl2br($d['tanggapan']) : '<span class="empty">Belum ada umpan balik</span>'; ?>
            </td>
        </tr>
        <?php } ?>
    </table>

</div>

</body>
</html>
