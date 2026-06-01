<?php

require 'Database.php';

$db = new Database();
$pdo = $db->connect();

$id = $_GET['id'];

$stmt = $pdo->prepare("
    UPDATE dosen 
    SET deleted_at = NULL 
    WHERE id = ?
");

$stmt->execute([$id]);

header("Location: trash.php");
exit;