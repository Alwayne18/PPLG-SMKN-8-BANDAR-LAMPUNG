<?php
session_start();
include "config.php";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin - SMK Midterra</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&family=Roboto&display=swap" rel="stylesheet">
    <style>
        * {margin:0; padding:0; box-sizing:border-box;}
        body {
            font-family: 'Roboto', sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: radial-gradient(circle at top, #1a1a40, #0d0d1a);
            background-attachment: fixed;
            color: #e0e0ff;
            position: relative;
        }
        /* Watermark logo */
        body::before {
            content: "";
            position: fixed;
            top: 50%;
            left: 50%;
            width: 350px;
            height: 350px;
            background: url('logo.png') no-repeat center center;
            background-size: contain;
            opacity: 0.07;
            transform: translate(-50%, -50%);
            pointer-events: none;
        }
        .login-box {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 15px;
            padding: 35px 30px;
            width: 350px;
            text-align: center;
            backdrop-filter: blur(10px);
            box-shadow: 0 0 25px rgba(0, 195, 255, 0.3);
        }
        .login-box h2 {
            font-family: 'Orbitron', sans-serif;
            margin-bottom: 20px;
            font-size: 1.5rem;
            color: #80dfff;
            text-shadow: 0 0 8px #00c3ff;
        }
        .login-box label {
            display: block;
            text-align: left;
            margin: 10px 0 5px;
            font-size: 14px;
            color: #cce6ff;
        }
        .login-box input {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: none;
            outline: none;
            margin-bottom: 15px;
            background: rgba(0,0,0,0.4);
            color: #fff;
            font-size: 14px;
        }
        .login-box input:focus {
            box-shadow: 0 0 10px #00c3ff;
        }
        .login-box button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: linear-gradient(135deg, #00c3ff, #0099ff);
            color: #fff;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 0 10px #00c3ff;
        }
        .login-box button:hover {
            background: linear-gradient(135deg, #0099ff, #0077cc);
            box-shadow: 0 0 18px #00e6ff;
        }
        .error {
            color: #ff6666;
            margin-bottom: 10px;
            font-size: 14px;
        }
        footer {
            position: absolute;
            bottom: 10px;
            width: 100%;
            text-align: center;
            font-size: 12px;
            color: #888;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Login Admin</h2>
    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="POST" action="">
        <label>Username:</label>
        <input type="text" name="username" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <button type="submit" name="login">Login</button>
    </form>
</div>

<footer>
    &copy; <?php echo date("Y"); ?> SMK Midterra | Star
</footer>

</body>
</html>
