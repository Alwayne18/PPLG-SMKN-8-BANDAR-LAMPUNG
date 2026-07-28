<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Data Buku</h2>
<a href="tambah.php" class="button">Tambah Buku</a>

<table>
    <tr>
        <th>Kode Buku</th>
        <th>Judul</th>
        <th>Penulis</th>
        <th>Tahun Terbit</th>
        <th>Foto Buku</th>
        <th>Aksi</th>
    </tr>

    <?php
    include "koneksi.php";
    $query = "SELECT * FROM buku";
    $result = mysqli_query($connect, $query);

    while ($data = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>".$data['kode_buku']."</td>";
        echo "<td>".$data['judul']."</td>";
        echo "<td>".$data['penulis']."</td>";
        echo "<td>".$data['tahun_terbit']."</td>";
        echo "<td><img src='images/".$data['foto_buku']."' width='100' /></td>";
        echo "<td>
                <a href='edit.php?kode_buku=".$data['kode_buku']."' class='button'>Edit</a>
                <a href='hapus.php?kode_buku=".$data['kode_buku']."' class='button-delete' onclick='return confirm(\"Yakin ingin menghapus data?\");'>Hapus</a>
             </td>";
        echo "</tr>";
    }
    ?>
</table>

</body>
</html>
