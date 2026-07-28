<?php
include "auth.php";
include "config.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - SMK Midterra</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&family=Roboto&display=swap" rel="stylesheet">
    <style>
        * {margin:0; padding:0; box-sizing:border-box;}
        body {
            font-family: 'Roboto', sans-serif;
            background: radial-gradient(circle at top, #1a1a40, #0d0d1a);
            color: #e0e0ff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        header {
            background: linear-gradient(135deg, #4b0082, #0d47a1);
            color: white;
            padding: 20px;
            text-align: center;
            font-family: 'Orbitron', sans-serif;
            box-shadow: 0 0 15px rgba(0,0,0,0.6);
        }
        header h1 {
            font-size: 1.8rem;
            margin-bottom: 5px;
        }
        .nav-buttons {
            margin-top: 10px;
        }
        .nav-buttons a {
            background: #00c3ff;
            color: #fff;
            padding: 8px 14px;
            border-radius: 20px;
            text-decoration: none;
            margin: 0 5px;
            font-size: 14px;
            font-weight: bold;
            box-shadow: 0 0 8px #00c3ff, 0 0 12px #0099ff inset;
            transition: 0.3s;
        }
        .nav-buttons a:hover {
            background: #0099ff;
            box-shadow: 0 0 15px #00e6ff;
        }
        .container {
            flex: 1;
            width: 85%;
            margin: 25px auto;
        }
        .welcome {
            margin-bottom: 20px;
            text-align: center;
            font-size: 1.2rem;
            color: #80dfff;
            text-shadow: 0 0 5px #00c3ff;
        }
        .post {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 15px 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.5);
            backdrop-filter: blur(6px);
        }
        .post h3 {
            margin-bottom: 5px;
            font-family: 'Orbitron', sans-serif;
            color: #80dfff;
        }
        .post p {
            color: #ddd;
            margin: 10px 0;
        }
        .post img {
            margin: 10px 0;
            max-width: 200px;
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.2);
        }
        .post a {
            color: #00e6ff;
            font-weight: bold;
            margin-right: 10px;
            text-decoration: none;
        }
        .post a:hover {
            color: #80dfff;
        }
        footer {
            text-align: center;
            background: #0d0d1a;
            color: #aaa;
            padding: 10px;
            margin-top: auto;
            font-size: 13px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
    </style>
</head>
<body>

<header>
    <h1>Dashboard Admin - SMK Midterra</h1>
    <div class="nav-buttons">
        <a href="tambah.php">Tambah Postingan</a>
        <a href="index.php">Lihat Portal</a>
        <a href="logout.php">Logout</a>
    </div>
</header>

<div class="container">
    <p class="welcome">Selamat datang, <?php echo $_SESSION['username']; ?>!</p>
    <h2>Daftar Postingan</h2>
    <hr style="margin:10px 0; border-color:rgba(255,255,255,0.2);">
    <a href="detail.php?id=<?php echo $row['id']; ?>" class="btn-detail">Baca Selengkapnya</a>


    <?php
    $result = mysqli_query($koneksi, "SELECT * FROM posts ORDER BY tanggal DESC");
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<div class='post'>";
        echo "<h3>".$row['judul']."</h3>";
        echo "<small>".$row['tanggal']."</small>";
        if ($row['foto']) {
            echo "<br><img src='uploads/".$row['foto']."' alt='".$row['judul']."'>";
        }
        echo "<p>".substr($row['isi'],0,250)."...</p>";
        echo "<a href='edit.php?id=".$row['id_post']."'>Edit</a>";
        echo "<a href='hapus.php?id=".$row['id_post']."'>Hapus</a>";
        echo "</div>";
    }
    ?>
</div>

<footer>
    &copy; <?php echo date("Y"); ?> SMK Midterra | Star
</footer>

</body>
</html>
