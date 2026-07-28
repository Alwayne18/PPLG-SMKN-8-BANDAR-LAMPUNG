<html>
<head>
    <title>Aplikasi CRUD dengan PHP</title>
</head>
<body>
    <h1>Tambah Data Mahasiswa</h1>
    <form method="post" action="proses_simpan.php" enctype="multipart/form-data">
        <table cellpadding="8">
            <tr>
                <td>NPM</td>
                <td align="center" valign="top">:</td>
                <td><input type="text" name="npm"></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td align="center" valign="top">:</td>
                <td><input type="text" name="nama"></td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td align="center" valign="top">:</td>
                <td>
                    <input type="radio" name="jenis_kelamin" value="Laki-laki"> Laki-laki
                    <input type="radio" name="jenis_kelamin" value="Perempuan"> Perempuan
                </td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td align="center" valign="top">:</td>
                <td><textarea name="alamat"></textarea></td>
            </tr>
            <tr>
                <td>Foto</td>
                <td align="center" valign="top">:</td>
                <td><input type="file" name="foto"></td>
            </tr>
        </table>
        <hr>
        <input type="submit" value="Simpan">
        <a href="#"><input type="button" value="Batal"></a>
    </form>
</body>
</html>
