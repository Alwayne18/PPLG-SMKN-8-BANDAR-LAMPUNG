<?php
include 'koneksi.php';
$transaksi = mysqli_query($conn, "
SELECT t.id, b.nama_barang, t.jumlah, t.tanggal 
FROM transaksi t 
JOIN barang b ON t.id_barang = b.id
");
?>
<h2>Laporan Transaksi</h2>
<table border="1" cellpadding="8">
<tr><th>ID</th><th>Barang</th><th>Jumlah</th><th>Tanggal</th></tr>
<?php while ($t = mysqli_fetch_assoc($transaksi)): ?>
<tr>
<td><?= $t['id'] ?></td>
<td><?= $t['nama_barang'] ?></td>
<td><?= $t['jumlah'] ?></td>
<td><?= $t['tanggal'] ?></td>
</tr>
<?php endwhile; ?>
</table>
