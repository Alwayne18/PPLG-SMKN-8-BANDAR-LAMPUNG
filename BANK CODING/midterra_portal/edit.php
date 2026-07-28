<?php
include "auth.php";
include "config.php";

$id = $_GET['id'];
$result = mysqli_query($koneksi, "SELECT * FROM posts WHERE id_post=$id");
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Postingan - Admin Midterra</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&family=Roboto&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: radial-gradient(circle at top, #1a1a40, #0d0d1a);
            color: #e0e0ff;
            margin: 0;
            padding: 0;
        }
        header {
            background: linear-gradient(135deg, #4b0082, #0d47a1);
            color: white;
            text-align: center;
            padding: 20px;
            font-family: 'Orbitron', sans-serif;
            letter-spacing: 2px;
            box-shadow: 0 0 15px rgba(0,0,0,0.6);
        }
        .container {
            width: 60%;
            margin: 40px auto;
            background: rgba(255,255,255,0.05);
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.4);
        }
        h2 {
            font-family: 'Orbitron', sans-serif;
            text-align: center;
            margin-bottom: 20px;
            color: #80dfff;
        }
        label {
            font-weight: bold;
            display: block;
            margin: 10px 0 5px;
        }
        input[type="text"], textarea, input[type="file"] {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: none;
            margin-bottom: 15px;
            background: rgba(255,255,255,0.1);
            color: white;
        }
        button {
            background: #00c3ff;
            border: none;
            padding: 12px 20px;
            border-radius: 25px;
            color: white;
            font-weight: bold;
            font-family: 'Orbitron', sans-serif;
            cursor: pointer;
            box-shadow: 0 0 10px #00c3ff, 0 0 10px inset #0099ff;
            transition: 0.3s;
        }
        button:hover {
            background: #0099ff;
            box-shadow: 0 0 15px #00e6ff;
        }
        .back {
            display: inline-block;
            margin-top: 20px;
            color: #00e6ff;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>
<header>
    <h1>Dashboard Admin Midterra</h1>
</header>

<div class="container">
    <h2>Edit Postingan</h2>
    <form action="update.php" method="POST" enctype="multipart/form-data">
        
        <input type="hidden" name="id_post" value="<?php echo $data['id_post']; ?>">

        <label>Judul</label>
        <input type="text" name="judul" value="<?php echo $data['judul']; ?>" required>

        <label>Isi</label>
        <textarea name="isi" rows="6" required><?php echo $data['isi']; ?></textarea>

        <label>Foto</label>
        <?php if ($data['foto']) { ?>
            <img src="uploads/<?php echo $data['foto']; ?>" width="200" style="border-radius:8px; margin-bottom:10px;"><br>
        <?php } ?>
        <input type="file" name="foto">

    
        <button type="submit" name="update">Update</button>
    </form>
    <a class="back" href="dashboard.php">← Kembali</a>
</div>
</body>
</html>
