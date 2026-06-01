<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'Database.php';

$db = new Database();
$pdo = $db->connect();

$stmt = $pdo->query("
    SELECT * FROM dosen
    WHERE deleted_at IS NOT NULL
");

$data = $stmt->fetchAll();

?>

<h2>Data Sampah</h2>

<a href="index.php">Kembali</a>

<br><br>

<table border="1" cellpadding="10">

<tr>
    <th>Nama</th>
    <th>NIDN</th>
    <th>Aksi</th>
</tr>

<?php foreach($data as $row): ?>

<tr>

<td>
<?= htmlspecialchars($row['nama']) ?>
</td>

<td>
<?= htmlspecialchars($row['nidn']) ?>
</td>

<td>
<a href="restore.php?id=<?= $row['id'] ?>">
Pulihkan
</a>
</td>

</tr>

<?php endforeach; ?>

</table>