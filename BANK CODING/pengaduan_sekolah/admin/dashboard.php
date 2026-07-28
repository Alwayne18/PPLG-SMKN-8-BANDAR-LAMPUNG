<?php
session_start();
if ($_SESSION['role'] != 'admin') {
    header("location:../auth/login.php");
}
include "../config/koneksi.php";

$data = mysqli_query($koneksi,"
SELECT aspirasi.*, user.nama
FROM aspirasi
JOIN user ON aspirasi.id_user = user.id_user
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>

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

h2{
    margin-bottom:20px;
    color:#2b7cff;
}

table{
    width:100%;
    border-collapse:collapse;
}

th, td{
    padding:14px;
    font-size:14px;
    text-align:left;
}

th{
    background:#e8f0ff;
}

tr:nth-child(even){
    background:#f9fbff;
}

a{
    padding:8px 14px;
    background:#ff7aa2;
    color:#fff;
    border-radius:20px;
    text-decoration:none;
    font-size:13px;
}

a:hover{
    background:#ff5c8a;
}
</style>
</head>

<body>

<div class="container">
    <h2>📋 Dashboard Admin</h2>

    <table>
        <tr>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Aspirasi</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php while($d = mysqli_fetch_array($data)) { ?>
        <tr>
            <td><?= $d['nama'] ?></td>
            <td><?= $d['kategori'] ?></td>
            <td><?= $d['isi'] ?></td>
            <td><?= $d['status'] ?></td>
            <td>
                <a href="feedback.php?id=<?= $d['id_aspirasi'] ?>">Feedback</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
