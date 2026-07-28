<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login | Pengaduan Sekolah</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    background:#f6f8fb;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

/* CARD */
.card{
    background:#ffffff;
    width:360px;
    padding:35px;
    border-radius:18px;
    box-shadow:0 15px 30px rgba(0,0,0,0.08);
}

/* TITLE */
.card h2{
    text-align:center;
    margin-bottom:10px;
    color:#2b7cff;
}

.card p{
    text-align:center;
    font-size:14px;
    color:#666;
    margin-bottom:25px;
}

/* FORM */
input{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border-radius:12px;
    border:1px solid #ddd;
    outline:none;
    font-size:14px;
}

input:focus{
    border-color:#2b7cff;
}

/* BUTTON */
button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:25px;
    background:#2b7cff;
    color:#fff;
    font-size:14px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#1f5fd1;
}

/* LINK */
.link{
    text-align:center;
    margin-top:15px;
    font-size:14px;
}

.link a{
    color:#2b7cff;
    text-decoration:none;
}
</style>
</head>

<body>

<div class="card">
    <h2>Login</h2>
    <p>Aplikasi Pengaduan Sarana Sekolah</p>

    <form action="proses_login.php" method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Masuk</button>
    </form>

    <div class="link">
        Belum punya akun? <a href="register.php">Register</a>
    </div>
</div>

</body>
</html>
