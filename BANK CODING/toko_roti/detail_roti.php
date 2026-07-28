<?php
include 'config.php';
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM roti WHERE id='$id'");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= $data['nama_roti']; ?> - Detail Roti</title>
    <style>
        body {
            font-family: Arial;
            background: #fffbe6;
            margin: 0;
            padding: 0;
        }

        .detail-container {
            width: 60%;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        img {
            border-radius: 10px;
            width: 200px;
        }

        button {
            background: #ffcc00;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            margin-top: 15px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #ffdb4d;
        }

        a {
            text-decoration: none;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="detail-container">
        <h2><?= $data['nama_roti']; ?></h2>
        <img src="uploads/<?= $data['gambar']; ?>">
        <p><b>Harga:</b> Rp <?= number_format($data['harga']); ?></p>
        <p><b>Deskripsi:</b> <?= $data['deskripsi']; ?></p>

        <form action="pesan.php" method="POST">
            <input type="hidden" name="id_roti" value="<?= $data['id']; ?>">
            <label>Jumlah:</label>
            <input type="number" name="jumlah" min="1" required><br><br>
            <button type="submit">Pesan Sekarang</button>
        </form>

        <br>
        <a href="index.php">← Kembali ke Daftar Roti</a>
    </div>
</body>
</html>
