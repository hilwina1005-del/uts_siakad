<?php

require 'Database.php';

$db = new Database();
$pdo = $db->connect();

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="data_dosen.csv"');

$output = fopen('php://output', 'w');

fputcsv($output, [
    'Nama',
    'NIDN',
    'Email',
    'Prodi',
    'Status'
]);

$stmt = $pdo->query("
    SELECT *
    FROM dosen
    WHERE deleted_at IS NULL
");

while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

    fputcsv($output, [
        $row['nama'],
        $row['nidn'],
        $row['email'],
        $row['prodi'],
        $row['status_dosen']
    ]);

}

fclose($output);
exit;