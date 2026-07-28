<?php
include "auth.php";
include "config.php";

if (isset($_POST['update'])) {
    $id = intval($_POST['id_post']);
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $isi   = mysqli_real_escape_string($koneksi, $_POST['isi']);

    
    $q = mysqli_query($koneksi, "SELECT foto FROM posts WHERE id_post=$id");
    $old = mysqli_fetch_assoc($q);
    $fotoLama = $old['foto'];

    $fotoBaru = $fotoLama;

    
    if (!empty($_FILES['foto']['name'])) {
        $fotoName = time() . "_" . basename($_FILES['foto']['name']);
        $target = "uploads/" . $fotoName;

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $target)) {
            $fotoBaru = $fotoName;
            
            if (!empty($fotoLama) && file_exists("uploads/" . $fotoLama)) {
                unlink("uploads/" . $fotoLama);
            }
        }
    }

    $sql = "UPDATE posts SET judul='$judul', isi='$isi', foto='$fotoBaru' WHERE id_post=$id";
    if (mysqli_query($koneksi, $sql)) {
        header("Location: dashboard.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
} else {
    header("Location: dashboard.php");
    exit;
}
