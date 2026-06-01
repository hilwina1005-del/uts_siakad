<?php

require 'Database.php';

$db = new Database();
$pdo = $db->connect();
$currentRole = 'operator';

if ($currentRole != 'admin') {
    die("Akses ditolak");
}

$id = $_GET['id'];

$stmt = $pdo->prepare("
    UPDATE dosen
    SET deleted_at = NOW()
    WHERE id = ?
");

$stmt->execute([$id]);

header("Location: index.php");
exit;