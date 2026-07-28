<?php
include "config.php";
include "auth.php";


error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_POST['simpan'])) {
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $isi   = mysqli_real_escape_string($koneksi, $_POST['isi']);
    $tanggal = date("Y-m-d H:i:s");

    
    $foto = "";
    if (!empty($_FILES['foto']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $foto = time() . "_" . basename($_FILES["foto"]["name"]);
        $target_file = $target_dir . $foto;

        if (!move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
            echo "Upload foto gagal!";
            exit;
        }
    }

    
    $query = "INSERT INTO posts (judul, isi, foto, tanggal) 
              VALUES ('$judul', '$isi', '$foto', '$tanggal')";
    if (mysqli_query($koneksi, $query)) {
        header("Location: dashboard.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
} else {
    echo "Form tidak valid!";
}
