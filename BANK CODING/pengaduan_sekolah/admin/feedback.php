<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location:../auth/login.php");
    exit;
}

$id = $_GET['id'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Umpan Balik Aspirasi</title>

<style>
body{
    background:#f6f8fb;
    font-family:'Segoe UI', sans-serif;
}

.container{
    max-width:600px;
    margin:80px auto;
    background:#fff;
    padding:35px;
    border-radius:18px;
    box-shadow:0 15px 30px rgba(0,0,0,0.08);
}

h2{
    margin-bottom:20px;
    color:#2b7cff;
}

label{
    font-size:14px;
    color:#555;
}

textarea{
    width:100%;
    height:140px;
    padding:12px;
    margin-top:10px;
    border-radius:12px;
    border:1px solid #ddd;
    resize:none;
    font-family:'Segoe UI', sans-serif;
}

button{
    margin-top:20px;
    padding:12px 22px;
    border:none;
    border-radius:25px;
    background:#2b7cff;
    color:#fff;
    font-size:14px;
    cursor:pointer;
}

button:hover{
    background:#1f5fd1;
}

.back{
    display:inline-block;
    margin-top:15px;
    text-decoration:none;
    font-size:14px;
    color:#666;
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
    <h2 class="title"> <img src="../assets/icons/chat.svg" class="icon"> Umpan Balik Aspirasi</h2>

    <form action="../proses/simpan_feedback.php" method="post">
        <input type="hidden" name="id" value="<?= $id ?>">

        <label>Tanggapan</label>
        <textarea name="tanggapan" placeholder="Tuliskan tanggapan admin..." required></textarea>

        <button type="submit">Kirim Feedback</button>
    </form>

    <a href="dashboard.php" class="back">← Kembali ke Dashboard</a>
</div>

</body>
</html>
