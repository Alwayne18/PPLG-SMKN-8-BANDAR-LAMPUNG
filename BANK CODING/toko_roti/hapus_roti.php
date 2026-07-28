<?php
session_start();
include 'config.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('ID tidak ditemukan!'); window.location='dashboard.php';</script>";
    exit;
}

$id = intval($_GET['id']);


$query = mysqli_query($koneksi, "SELECT * FROM roti WHERE id='$id'");
$data = mysqli_fetch_assoc($query);


if ($data && !empty($data['gambar']) && file_exists('uploads/' . $data['gambar'])) {
    unlink('uploads/' . $data['gambar']);
}


mysqli_query($koneksi, "DELETE FROM laporan WHERE id_roti='$id'");


$delete = mysqli_query($koneksi, "DELETE FROM roti WHERE id='$id'");

if ($delete) {
    echo "<script>alert('Data roti berhasil dihapus!'); window.location='dashboard.php';</script>";
} else {
    
    $error = mysqli_error($koneksi);
    echo "<script>alert('Gagal menghapus data! Error: $error'); window.location='dashboard.php';</script>";
}
?>
