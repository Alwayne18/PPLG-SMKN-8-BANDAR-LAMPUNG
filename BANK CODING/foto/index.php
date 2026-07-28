 <html>
<head>
    <title>Web Aplikasi CRUD Data</title>
</head>
<body>
    <h2><strong align="center">BIODATA MAHASISWA</strong></h2>
    <strong><a align="center" href="form_simpan.php">Tambah Data</a></strong><br><br>

    <table width="80%" border="1" cellpadding="0" cellspacing="0" align="center">
        <tr>
            <td width="112" height="29" align="center" valign="middle" bgcolor="#00FFFF">NPM</td>
            <td width="176" align="center" valign="middle" bgcolor="#00FFFF">NAMA</td>
            <td width="256" align="center" valign="middle" bgcolor="#00FFFF">JENIS KELAMIN</td>
            <td width="225" align="center" valign="middle" bgcolor="#00FFFF">ALAMAT</td>
            <td width="153" align="center" valign="middle" bgcolor="#00FFFF">FOTO</td>
            <td width="134" align="center" valign="middle" bgcolor="#00FFFF" colspan="2">ACTION</td>
        </tr>
        <?php
        // Load file koneksi.php
        include "koneksi.php";

        $query = "SELECT * FROM mahasiswa"; // Query untuk menampilkan semua data siswa
        $sql = mysqli_query($connect, $query); // Eksekusi/Jalankan query dari variabel $query

        while ($data = mysqli_fetch_array($sql)) { // Ambil semua data dari hasil eksekusi $sql
            echo "<tr>";
            echo "<td>".$data['npm']."</td>";
            echo "<td>".$data['nama']."</td>";
            echo "<td>".$data['jenis_kelamin']."</td>";
            echo "<td>".$data['alamat']."</td>";
            echo "<td><img src='images/".$data['foto']."' width='100' height='100'></td>";
            echo "<td><a href='form_ubah.php?npm=".$data['npm']."'>Ubah</a></td>";
            echo "<td><a href='proses_hapus.php?npm=".$data['npm']."'>Hapus</a></td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>
