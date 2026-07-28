<?php
session_start();
include 'config.php';

$query = mysqli_query($koneksi, "SELECT * FROM roti");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Toko Roti Kang Keju</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fffbe6;
            margin: 0;
            padding: 0;
        }

        nav {
            background: #ffcc00;
            color: #333;
            padding: 10px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 15px;
        }

        nav ul li a {
            color: #333;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            width: 80%;
            margin: 40px auto;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .roti-list {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }

        .roti-card {
            width: 200px;
            background: white;
            border-radius: 10px;
            padding: 15px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .roti-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }

        .roti-card img {
            border-radius: 10px;
        }

        .roti-card a {
            text-decoration: none;
            color: inherit;
        }

        .roti-card button {
            background: #ffcc00;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            margin-top: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .roti-card button:hover {
            background: #ffdb4d;
        }
    </style>
</head>
<body>
    <nav>
        <h1>Toko Roti Kang Keju</h1>
        <ul>
            <?php if (isset($_SESSION['username'])): ?>
                <li>Halo, <?= $_SESSION['username']; ?></li>
                <li><a href="logout.php">Logout</a></li>
                <?php if ($_SESSION['role'] == 'admin'): ?>
                    <li><a href="dashboard.php">Dashboard</a></li>
                <?php endif; ?>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="signup.php">Daftar</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <div class="container">
        <h2>🍞 Daftar Roti</h2>
        <div class="roti-list">
            <?php while ($data = mysqli_fetch_assoc($query)): ?>
                <div class="roti-card">
                    <a href="detail_roti.php?id=<?= $data['id']; ?>">
                        <img src="uploads/<?= $data['gambar']; ?>" width="150">
                        <h3><?= $data['nama_roti']; ?></h3>
                        <p>Rp <?= number_format($data['harga'], 0, ',', '.'); ?></p>
                        <button>Lihat Detail</button>
                    </a>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>
