<?php
// Load file koneksi.php
include "koneksi.php";

// Ambil data yang dikirim oleh form_ubah.php melalui URL
$npm = $_GET['npm'];

// Ambil Data yang dikirim dari Form
$nama = $_POST['nama'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$alamat = $_POST['alamat'];

// Cek apakah user ingin mengubah fotonya atau tidak
if(isset($_POST['ubah_foto'])){ // Jika user mencentang checkbox yang ada di form ubah, lakukan :
    // Ambil data foto yang dipilih dari form
    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];
    
    // Rename nama fotonya dengan menambahkan tanggal dan jam upload
    $fotobaru = date('dmYHis').$foto;
    
    // Set path folder tempat menyimpan fotonya
    $path = "images/".$fotobaru;

    // Proses upload
    if(move_uploaded_file($tmp, $path)){ // Cek apakah gambar berhasil diupload atau tidak
        // Query untuk menampilkan data mahasiswa berdasarkan NPM yang dikirim
        $query = "SELECT * FROM mahasiswa WHERE npm='".$npm."'";
        $sql = mysqli_query($connect, $query); // Eksekusi/Jalankan query dari variabel $query
        $data = mysqli_fetch_array($sql); // Ambil data dari hasil eksekusi $sql

        // Cek apakah file fotonya ada di folder images
        if(is_file("images/".$data['foto'])) // Jika foto ada
            unlink("images/".$data['foto']); // Hapus foto sebelumnya yang ada di folder images
        
        // Proses ubah data ke Database
        $query = "UPDATE mahasiswa SET nama='".$nama."', jenis_kelamin='".$jenis_kelamin."', alamat='".$alamat."', foto='".$fotobaru."' WHERE npm='".$npm."'";
        $sql = mysqli_query($connect, $query); // Eksekusi/ Jalankan query dari variabel $query

        if($sql){ // Cek jika proses simpan ke database sukses atau tidak
            // Jika Sukses, Lakukan :
            header("location: index.php"); // Redirect ke halaman index.php
        }else{
            // Jika Gagal, Lakukan :
            echo "Maaf, Terjadi kesalahan saat mencoba untuk menyimpan data ke database.";
            echo "<br><a href='form_ubah.php?npm=".$npm."'>Kembali Ke Form</a>";
        }
    }else{
        // Jika gambar gagal diupload, Lakukan :
        echo "Maaf, Gambar gagal untuk diupload.";
        echo "<br><a href='form_ubah.php?npm=".$npm."'>Kembali Ke Form</a>";
    }
}else{ // Jika user tidak mencentang checkbox yang ada di form ubah, lakukan :
    // Proses ubah data ke Database
    $query = "UPDATE mahasiswa SET nama='".$nama."', jenis_kelamin='".$jenis_kelamin."', alamat='".$alamat."' WHERE npm='".$npm."'";
    $sql = mysqli_query($connect, $query); // Eksekusi/ Jalankan query dari variabel $query

    if($sql){ // Cek jika proses simpan ke database sukses atau tidak
        // Jika Sukses, Lakukan :
        header("location: index.php"); // Redirect ke halaman index.php
    }else{
        // Jika Gagal, Lakukan :
        echo "Maaf, Terjadi kesalahan saat mencoba untuk menyimpan data ke database.";
        echo "<br><a href='form_ubah.php?npm=".$npm."'>Kembali Ke Form</a>";
    }
}
?>
