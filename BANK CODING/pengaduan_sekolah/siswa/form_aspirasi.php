<?php
session_start();
include "../config/koneksi.php";
if ($_SESSION['role'] != 'siswa') {
    header("location:../auth/login.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Form Aspirasi</title>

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

select, textarea{
    width:100%;
    margin-top:8px;
    margin-bottom:20px;
    padding:12px;
    border-radius:12px;
    border:1px solid #ddd;
    outline:none;
}

textarea{
    resize:none;
    height:120px;
}

button{
    background:#ff7aa2;
    color:#fff;
    border:none;
    padding:12px 22px;
    border-radius:25px;
    cursor:pointer;
}

button:hover{
    background:#ff5c8a;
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
    <h2 class="title"> <img src="../assets/icons/form.svg" class="icon"> Form Aspirasi</h2>

    <form action="../proses/simpan_aspirasi.php" method="post">
        <label>Kategori</label>
        <select name="kategori" required>
            <option value="">-- Pilih Kategori --</option>
            <option>Ruang Kelas</option>
            <option>Laboratorium</option>
            <option>Toilet</option>
            <option>Fasilitas Lain</option>
        </select>

        <label>Aspirasi</label>
        <textarea name="isi" placeholder="Tuliskan aspirasi kamu..." required></textarea>

        <button type="submit">Kirim Aspirasi</button>
    </form>
</div>

</body>
</html>
