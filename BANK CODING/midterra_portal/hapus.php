<?php
include "auth.php"; 
include "config.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    
    $query = mysqli_query($koneksi, "SELECT foto FROM posts WHERE id_post=$id");
    $data = mysqli_fetch_assoc($query);

    
    if ($data && $data['foto']) {
        $filePath = "uploads/" . $data['foto'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    
    mysqli_query($koneksi, "DELETE FROM posts WHERE id_post=$id");

    header("Location: dashboard.php");
    exit;
}
?>
