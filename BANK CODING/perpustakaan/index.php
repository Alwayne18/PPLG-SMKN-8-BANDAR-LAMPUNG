<?php
include "config/koneksi.php";
if(!isset($_SESSION['id'])){
    header("Location: auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Perpustakaan</title>
<style>
body{
background:#f6eadd;
font-family:Arial;
}
.header{
background:white;
padding:20px;
border-radius:15px;
margin:20px;
}
.buku{
display:flex;
gap:20px;
}
.card{
background:white;
padding:15px;
border-radius:15px;
width:180px;
}
img{width:100%;border-radius:10px;}
</style>
</head>
<body>
<div class="header">
<h2>📚 Perpustakaan Digital</h2>
<a href="auth/logout.php">Logout</a>
</div>

<div class="buku">
<?php
$q=mysqli_query($koneksi,"SELECT * FROM buku");
while($b=mysqli_fetch_assoc($q)){
?>
<div class="card">
<img src="uploads/buku/<?= $b['cover'] ?>">
<h4><?= $b['judul'] ?></h4>
<p><?= $b['penulis'] ?></p>
</div>
<?php } ?>
</div>
</body>
</html>
