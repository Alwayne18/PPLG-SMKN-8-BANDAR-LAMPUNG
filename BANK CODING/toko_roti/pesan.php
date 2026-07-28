<?php
session_start();
include 'config.php';


if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_roti = $_POST['id_roti'];
    $jumlah = $_POST['jumlah'];


    $query = mysqli_query($koneksi, "SELECT * FROM roti WHERE id = '$id_roti'");
    $roti = mysqli_fetch_assoc($query);

    if ($roti) {
        $harga = $roti['harga'];
        $total = $harga * $jumlah;
        $tanggal = date("Y-m-d");

    
        $insert = mysqli_query($koneksi, "INSERT INTO laporan 
            (id_roti, jumlah, total_harga, tanggal)
            VALUES ('$id_roti', '$jumlah', '$total', '$tanggal')");

        if ($insert) {
            
            $stok_baru = $roti['stok'] - $jumlah;
            mysqli_query($koneksi, "UPDATE roti SET stok = '$stok_baru' WHERE id = '$id_roti'");

            echo "<script>
                    alert('Pesanan berhasil! Data otomatis masuk ke laporan.');
                    window.location='index.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Gagal menambahkan ke laporan!');
                    window.location='index.php';
                  </script>";
        }
    } else {
        echo "<script>
                alert('Roti tidak ditemukan!');
                window.location='index.php';
              </script>";
    }
}
?>
