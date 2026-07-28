<?php
include 'db.php';

$sql = "SELECT * FROM users";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD PHP - MySQL</title>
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

        h1 {
            margin-bottom: 20px;
            font-size: 2.5rem;
            color: #00d4ff;
            text-shadow: 2px 2px 4px #000000;
        }

        table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
            background-color: rgba(255, 255, 255, 0.1);
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.3);
            border-radius: 8px;
            overflow: hidden;
        }

        table thead {
            background-color: #00d4ff;
            color: #000000;
        }

        table th, table td {
            padding: 15px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        table tbody tr:nth-child(odd) {
            background-color: rgba(255, 255, 255, 0.05);
        }

        table tbody tr:nth-child(even) {
            background-color: rgba(0, 0, 0, 0.1);
        }

        img {
            width: 100px;
            border-radius: 8px;
            box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.5);
        }

        a {
            color: #00d4ff;
            text-decoration: none;
            padding: 5px 10px;
            border: 1px solid #00d4ff;
            border-radius: 4px;
            transition: background-color 0.3s, color 0.3s;
        }

        a:hover {
            background-color: #00d4ff;
            color: #000000;
        }

        .add-user {
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #00d4ff;
            color: #000000;
            border-radius: 5px;
            text-shadow: none;
        }

        .add-user:hover {
            background-color: #ffffff;
            color: #00d4ff;
        }
    </style>
</head>
<body>
    <h1>Daftar Pengguna</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['name'] ?></td>
                    <td><?= $row['email'] ?></td>
                    <td>
                        <?php if (!empty($row['photo'])): ?>
                            <img src="<?= $row['photo'] ?>" alt="Foto">
                        <?php else: ?>
                            Tidak ada foto
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="edit.php?id=<?= $row['id'] ?>">Edit</a>
                        <a href="delete.php?id=<?= $row['id'] ?>">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <a href="create.php" class="add-user">Tambah Pengguna</a>
</body>
</html>

<?php $conn->close(); ?>
