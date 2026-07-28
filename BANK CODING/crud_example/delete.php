<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "SELECT photo FROM users WHERE id=$id";
    $result = $conn->query($sql);
    $user = $result->fetch_assoc();

    if (!empty($user['photo']) && file_exists($user['photo'])) {
        unlink($user['photo']); // Hapus file foto
    }

    $sql = "DELETE FROM users WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        header('Location: index.php');
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
