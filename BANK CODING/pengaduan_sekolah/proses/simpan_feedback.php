<?php
include "../config/koneksi.php";

$id = $_POST['id'];
$tanggapan = $_POST['tanggapan'];
$tgl = date('Y-m-d');

mysqli_query($koneksi,"
INSERT INTO feedback (id_aspirasi,tanggapan,tanggal_feedback)
VALUES ('$id','$tanggapan','$tgl')
");

mysqli_query($koneksi,"
UPDATE aspirasi SET status='selesai' WHERE id_aspirasi='$id'
");

echo "Feedback tersimpan";
?>
