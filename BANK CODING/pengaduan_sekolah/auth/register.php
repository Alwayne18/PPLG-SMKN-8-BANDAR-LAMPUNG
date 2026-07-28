<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Registrasi Siswa</title>

<style>
body{
    background:#f6f8fb;
    font-family:'Segoe UI', sans-serif;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.card{
    background:#fff;
    padding:35px;
    width:360px;
    border-radius:18px;
    box-shadow:0 15px 30px rgba(0,0,0,0.08);
}

h2{
    text-align:center;
    margin-bottom:20px;
    color:#2b7cff;
}

input{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border-radius:12px;
    border:1px solid #ddd;
}

button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:25px;
    background:#2b7cff;
    color:#fff;
    cursor:pointer;
}

button:hover{
    background:#1f5fd1;
}

p{
    margin-top:15px;
    text-align:center;
    font-size:14px;
}
</style>
</head>

<body>

<div class="card">
    <h2>Registrasi Siswa</h2>

    <form action="proses_register.php" method="post">
        <input type="text" name="nama" placeholder="Nama Lengkap" required>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Register</button>
    </form>

    <p>Sudah punya akun? <a href="login.php">Login</a></p>
</div>

</body>
</html>
