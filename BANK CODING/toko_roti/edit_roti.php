<?php
session_start();
include 'config.php';
if ($_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM roti WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $nama = $_POST['nama_roti'];
    $harga = $_POST['harga'];
    $stok_input = $_POST['stok'];
    $tambah_stok = $_POST['tambah_stok']; 
    $gambar_lama = $data['gambar'];

    
    $stok_baru = $stok_input + $tambah_stok;

    
    if ($_FILES['gambar']['name'] != '') {
        $gambar = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];
        move_uploaded_file($tmp, "uploads/" . $gambar);
    } else {
        $gambar = $gambar_lama;
    }

    
    $update = "UPDATE roti 
               SET nama_roti='$nama', harga='$harga', stok='$stok_baru', gambar='$gambar' 
               WHERE id='$id'";

    if (mysqli_query($koneksi, $update)) {
        echo "<script>
                alert('Data roti berhasil diupdate! Stok baru: $stok_baru');
                window.location='dashboard.php';
              </script>";
    } else {
        echo "<script>alert('Gagal update data!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Roti</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Edit Data Roti</h2>
        <form method="POST" enctype="multipart/form-data">
            <label>Nama Roti:</label><br>
            <input type="text" name="nama_roti" value="<?= $data['nama_roti']; ?>" required><br>

            <label>Harga:</label><br>
            <input type="number" name="harga" value="<?= $data['harga']; ?>" required><br>

            <label>Stok Sekarang:</label><br>
            <input type="number" name="stok" value="<?= $data['stok']; ?>" readonly><br>

            <label>Tambah Stok (+):</label><br>
            <input type="number" name="tambah_stok" value="0" min="0"><br><br>

            <p>Gambar saat ini:</p>
            <img src="uploads/<?= $data['gambar']; ?>" width="120"><br><br>

            <label>Ubah Gambar (opsional):</label><br>
            <input type="file" name="gambar"><br><br>

            <button type="submit" name="update">Update</button>
        </form>
        <br>
        <a href="dashboard.php">← Kembali</a>
    </div>
</body>
</html>
