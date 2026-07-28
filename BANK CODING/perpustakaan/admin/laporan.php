<?php
include "../config/koneksi.php";
$q=mysqli_query($koneksi,"
SELECT users.nama,buku.judul,peminjaman.tanggal_pinjam,peminjaman.status
FROM peminjaman
JOIN users ON peminjaman.id_user=users.id
JOIN buku ON peminjaman.id_buku=buku.id
");
?>
<h2>Laporan Peminjaman</h2>
<table border="1">
<tr><th>User</th><th>Buku</th><th>Tanggal</th><th>Status</th></tr>
<?php while($d=mysqli_fetch_assoc($q)){ ?>
<tr>
<td><?= $d['nama'] ?></td>
<td><?= $d['judul'] ?></td>
<td><?= $d['tanggal_pinjam'] ?></td>
<td><?= $d['status'] ?></td>
</tr>
<?php } ?>
</table>
