<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("location:../auth/login.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Siswa</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: 'Segoe UI', sans-serif;
}

body{
    background:#f6f8fb;
    color:#333;
}

/* NAVBAR */
.navbar{
    width:100%;
    height:70px;
    background:#fff;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 60px;
    box-shadow:0 2px 15px rgba(0,0,0,0.05);
}

.logo{
    font-size:20px;
    font-weight:600;
    color:#2b7cff;
}

.navbar ul{
    list-style:none;
    display:flex;
    gap:30px;
}

.navbar ul li a{
    text-decoration:none;
    color:#555;
    font-size:14px;
    padding:8px 14px;
    border-radius:20px;
    transition:0.3s;
}

.navbar ul li a:hover,
.navbar ul li a.active{
    background:#e8f0ff;
    color:#2b7cff;
}

.logout{
    color:#ff5c5c !important;
}

/* HERO */
.hero{
    max-width:1200px;
    margin:60px auto;
    padding:0 40px;
    display:grid;
    grid-template-columns:1fr 1fr;
    align-items:center;
    gap:40px;
}

/* TEXT */
.hero-text h1{
    font-size:32px;
    margin-bottom:15px;
}

.hero-text h1 span{
    color:#2b7cff;
}

.hero-text p{
    color:#666;
    line-height:1.7;
    margin-bottom:25px;
}

.hero-text .btn{
    display:inline-block;
    padding:12px 24px;
    border-radius:25px;
    background:#ff7aa2;
    color:#fff;
    text-decoration:none;
    font-size:14px;
    transition:0.3s;
}

.hero-text .btn:hover{
    background:#ff5c8a;
}

/* IMAGE */
.hero-img img{
    width:100%;
    max-width:480px;
}

/* CARD MENU */
.menu{
    max-width:1200px;
    margin:40px auto;
    padding:0 40px;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
}

.card{
    background:#fff;
    padding:25px;
    border-radius:16px;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-5px);
}

.card h3{
    margin-bottom:10px;
}

.card p{
    font-size:14px;
    color:#666;
    margin-bottom:15px;
}

.card a{
    text-decoration:none;
    color:#2b7cff;
    font-size:14px;
    font-weight:500;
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

<!-- NAVBAR -->
<nav class="navbar">
    <div class="logo">PengaduanSekolah</div>
    <ul>
        <li><a href="dashboard.php" class="active">Home</a></li>
        <li><a href="form_aspirasi.php">Aspirasi</a></li>
        <li><a href="histori.php">Histori</a></li>
        <li><a href="../auth/logout.php" class="logout">Logout</a></li>
    </ul>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="hero-text">
        <h1>Selamat Datang, <span><?= $_SESSION['nama']; ?></span></h1>
        <p>
            Sampaikan aspirasi dan masukan terkait sarana dan prasarana sekolah
            dengan mudah, cepat, dan transparan.
        </p>
        <a href="form_aspirasi.php" class="btn">Kirim Aspirasi</a>
    </div>

    <div class="hero-img">
        <!-- GANTI DENGAN GAMBAR FREEPIK -->
        <img src="../assets/illustration.png" alt="Ilustrasi Dashboard">
    </div>
</section>

<!-- MENU CARD -->
<section class="menu">
    <div class="card">
        <h3 class="title"> <img src="../assets/icons/list.svg" class="icon"> Input Aspirasi</h3>
        <p>Kirimkan keluhan atau saran terkait fasilitas sekolah.</p>
        <a href="form_aspirasi.php">Mulai →</a>
    </div>

    <div class="card">
        <h3 class="title"> <img src="../assets/icons/data.svg" class="icon"> Histori Aspirasi</h3>
        <p>Lihat status dan umpan balik dari aspirasi yang kamu kirim.</p>
        <a href="histori.php">Lihat →</a>
    </div>
</section>

</body>
</html>
