<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $photo_update = "";

    if (!empty($_FILES["photo"]["name"])) {
        $target_dir = "uploads/";
        $photo_name = basename($_FILES["photo"]["name"]);
        $target_file = $target_dir . time() . "_" . $photo_name;

        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
            $photo_update = ", photo='$target_file'";
        }
    }

    $sql = "UPDATE users SET name='$name', email='$email' $photo_update WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        header('Location: index.php');
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$id = $_GET['id'];
$sql = "SELECT * FROM users WHERE id=$id";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengguna</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        form {
            background-color: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.3);
            width: 300px;
        }

        label, input, button {
            display: block;
            width: 100%;
            margin-bottom: 10px;
        }

        input {
            padding: 8px;
            border: none;
            border-radius: 4px;
        }

        button {
            background-color: #00d4ff;
            color: #000;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #ffffff;
            color: #00d4ff;
        }

        img {
            margin: 10px 0;
            border-radius: 8px;
            box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.5);
            width: 100px;
        }

        a {
            color: #00d4ff;
            text-decoration: none;
            margin-top: 10px;
            display: inline-block;
        }
    </style>
</head>
<body>
    <h1>Edit Pengguna</h1>
    <form action="" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $user['id'] ?>">
        
        <label for="name">Nama:</label>
        <input type="text" name="name" id="name" value="<?= $user['name'] ?>" required>
        
        <label for="email">Email:</label>
        <input type="email" name="email" id="email" value="<?= $user['email'] ?>" required>
        
        <label for="photo">Foto (Opsional):</label>
        <?php if (!empty($user['photo'])): ?>
            <img src="<?= $user['photo'] ?>" alt="Foto">
        <?php endif; ?>
        <input type="file" name="photo" id="photo">
        
        <button type="submit">Update</button>
    </form>
    <a href="index.php">Kembali</a>
</body>
</html>
