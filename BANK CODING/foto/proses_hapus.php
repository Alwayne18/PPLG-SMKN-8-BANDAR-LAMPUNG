<?php
// Load file koneksi.php
include "koneksi.php";

// Ambil data NPM yang dikirim oleh index.php melalui URL
$npm = $_GET['npm'];

// Query untuk menampilkan data mahasiswa berdasarkan NPM yang dikirim
$query = "SELECT * FROM mahasiswa WHERE npm='".$npm."'";
$sql = mysqli_query($connect, $query); // Eksekusi/Jalankan query dari variabel $query

// Cek apakah query berhasil dieksekusi
if (!$sql) {
    die("Query gagal: " . mysqli_error($connect));
}

$data = mysqli_fetch_array($sql); // Ambil data dari hasil eksekusi $sql

// Cek apakah file fotonya ada di folder images
if (is_file("images/".$data['foto'])) { // Jika foto ada
    unlink("images/".$data['foto']); // Hapus foto yang telah diupload dari folder images
}

// Query untuk menghapus data mahasiswa berdasarkan NPM yang dikirim
$query2 = "DELETE FROM mahasiswa WHERE npm='".$npm."'";
$sql2 = mysqli_query($connect, $query2); // Eksekusi/Jalankan query dari variabel $query2

if ($sql2) { // Cek jika proses hapus dari database sukses atau tidak
    // Jika Sukses, Lakukan :
    header("location: index.php"); // Redirect ke halaman index.php
} else {
    // Jika Gagal, Lakukan :
    echo "Data gagal dihapus. <a href='index.php'>Kembali</a>";
}
?>
