<?php
include "config.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Informasi SMK Midterra</title>

    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&family=Roboto&display=swap" rel="stylesheet">
    <style>
        * {margin: 0; padding: 0; box-sizing: border-box;}
        body {
            font-family: 'Roboto', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: radial-gradient(circle at top, #1a1a40, #0d0d1a);
            color: #e0e0ff;
            background-attachment: fixed;
            position: relative;
        }
    
        body::before {
            content: "";
            position: fixed;
            top: 50%;
            left: 50%;
            width: 400px;
            height: 400px;
            background: url('logo.png') no-repeat center center;
            background-size: contain;
            opacity: 0.08;
            transform: translate(-50%, -50%);
            z-index: 0;
            pointer-events: none;
        }

        header {
            background: linear-gradient(135deg, #4b0082, #0d47a1);
            color: white;
            padding: 25px;
            text-align: center;
            position: relative;
            box-shadow: 0 0 15px rgba(0,0,0,0.6);
            z-index: 2;
        }
        header h1 {
            margin: 0;
            font-family: 'Orbitron', sans-serif;
            font-size: 2rem;
            letter-spacing: 2px;
        }
        header p {
            margin: 8px 0 0;
            font-size: 14px;
            opacity: 0.85;
        }

        /* Tombol kiri */
        .nav-left-buttons {
            position: absolute;
            top: 20px;
            left: 20px;
        }

        .nav-left-buttons a {
            background: #ff6b6b;
            color: #fff;
            padding: 8px 14px;
            border-radius: 20px;
            text-decoration: none;
            margin-right: 10px;
            font-size: 14px;
            font-weight: bold;
            box-shadow: 0 0 8px #ff6b6b, 0 0 12px #ff3b3b inset;
            transition: 0.3s;
        }

        .nav-left-buttons a:hover {
            background: #ff3b3b;
            box-shadow: 0 0 15px #ff6b6b;
        }

        /* Tombol kanan */
        .nav-buttons {
            position: absolute;
            top: 20px;
            right: 20px;
        }
        .nav-buttons a {
            background: #00c3ff;
            color: #fff;
            padding: 8px 14px;
            border-radius: 20px;
            text-decoration: none;
            margin-left: 10px;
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
            width: 85%;
            margin: 30px auto;
            flex: 1;
            z-index: 2;
            position: relative;
        }
        .post {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 25px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.4);
            backdrop-filter: blur(6px);
        }
        .post h2 {
            font-family: 'Orbitron', sans-serif;
            color: #80dfff;
            margin-bottom: 5px;
        }
        .post small {
            color: #bbb;
        }
        .post img {
            margin: 15px 0;
            max-width: 100%;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.2);
        }
        .post p {
            line-height: 1.6;
            color: #ddd;
        }
        a.readmore {
            display: inline-block;
            margin-top: 10px;
            text-decoration: none;
            color: #00e6ff;
            font-weight: bold;
            text-shadow: 0 0 5px #00c3ff;
            transition: 0.3s;
        }
        a.readmore:hover {
            color: #80dfff;
        }
        footer {
            text-align: center;
            background: #0d0d1a;
            color: #aaa;
            padding: 15px;
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,0.1);
            font-size: 14px;
            z-index: 2;
            position: relative;
        }
    </style>
</head>
<body>

<header>
    <h1>Portal Informasi SMK Midterra</h1>
    <p>Pusat Pendidikan Antar Dimensi</p>

    
    <div class="nav-left-buttons">
        <a href="tentang.php">Tentang Sekolah</a>
        <a href="jurusan.php">Jurusan</a>
    </div>

    
    <div class="nav-buttons">
        <a href="dashboard.php">Dashboard</a>
        <a href="login.php">Login</a>
    </div>
</header>

<div class="container">
    <?php
    $result = mysqli_query($koneksi, "SELECT * FROM posts ORDER BY tanggal DESC");
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<div class='post'>";
        echo "<h2>".$row['judul']."</h2>";
        echo "<small>".$row['tanggal']."</small><br>";
        
        if (!empty($row['foto'])) {
            echo "<img src='uploads/".$row['foto']."' alt='".$row['judul']."'>";
        }

        echo "<p>".substr($row['isi'], 0, 200)."...</p>";
        echo "<a class='readmore' href='detail.php?id=".$row['id_post']."'>Baca Selengkapnya</a>";
        echo "</div>";
    }
    ?>
</div>

<footer>
    <p>&copy; <?php echo date("Y"); ?> SMK Midterra | Star</p>
</footer>

</body>
</html>
