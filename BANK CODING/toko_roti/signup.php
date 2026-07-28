<?php
include 'config.php';

if (isset($_POST['signup'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', 'user')";
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Akun berhasil dibuat! Silakan login.'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Gagal membuat akun!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sign Up - Toko Roti</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Daftar Akun Baru</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <button type="submit" name="signup">Daftar</button>
        </form>
        <p>Sudah punya akun? <a href="login.php">Login</a></p>
    </div>
</body>
</html>
