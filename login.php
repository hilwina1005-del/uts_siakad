<?php
session_start();

require 'Database.php';

$db = new Database();
$pdo = $db->connect();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("
        SELECT * FROM users
        WHERE username = ?
        AND password = ?
    ");

    $stmt->execute([
        $username,
        $password
    ]);

    $user = $stmt->fetch();

    if ($user) {

        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        header("Location: index.php");
        exit;

    } else {

        echo "Username atau password salah!";

    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Login Sistem Dosen</h2>

<form method="POST">

    Username:
    <br>
    <input type="text" name="username" required>

    <br><br>

    Password:
    <br>
    <input type="password" name="password" required>

    <br><br>

    <button type="submit">
        Login
    </button>

</form>

</body>
</html>