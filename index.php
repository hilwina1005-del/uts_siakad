<?php

session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'Database.php';

$db = new Database();
$pdo = $db->connect();
$currentRole = $_SESSION['role'];
$search = $_GET['search'] ?? '';
$prodi = $_GET['prodi'] ?? '';
$status = $_GET['status'] ?? '';
$sort = $_GET['sort'] ?? '';

$perPage = 5;
$page = $_GET['page'] ?? 1;
$start = ($page - 1) * $perPage;

$sql = "SELECT * FROM dosen WHERE deleted_at IS NULL";

if ($search != '') {
    $sql .= " AND (nama LIKE '%$search%' OR nidn LIKE '%$search%')";
}

if ($prodi != '') {
    $sql .= " AND prodi = '$prodi'";
}

if ($status != '') {
    $sql .= " AND status_dosen = '$status'";
}

if ($sort == 'nama_asc') {
    $sql .= " ORDER BY nama ASC";
} elseif ($sort == 'nama_desc') {
    $sql .= " ORDER BY nama DESC";
} elseif ($sort == 'nidn_asc') {
    $sql .= " ORDER BY nidn ASC";
} elseif ($sort == 'nidn_desc') {
    $sql .= " ORDER BY nidn DESC";
}

$allData = $pdo->query($sql)->fetchAll();

$total = count($allData);

$aktif = $pdo->query("
    SELECT COUNT(*) 
    FROM dosen
    WHERE status_dosen='Aktif'
    AND deleted_at IS NULL
")->fetchColumn();

$nonaktif = $pdo->query("
    SELECT COUNT(*)
    FROM dosen
    WHERE status_dosen='Nonaktif'
    AND deleted_at IS NULL
")->fetchColumn();

$totalMK = $pdo->query("
    SELECT COUNT(*)
    FROM matakuliah
")->fetchColumn();

$data = array_slice(
    $allData,
    $start,
    $perPage
);
    
$totalPages = ceil($total / $perPage);
?>

<!DOCTYPE html>
<html>
  
<head>

<title>UTS Project SIAKAD</title>

<style>

body{
    font-family: Arial;
    margin: 40px;
}

table{
    border-collapse: collapse;
    width: 100%;
}

th{
    background: #4CAF50;
    color: white;
}

th, td{
    padding: 10px;
    border: 1px solid #ccc;
}

a{
    text-decoration: none;
}

button{
    padding: 5px 10px;
}

input{
    padding: 5px;
}

</style>

</head>

<body>

<h2>UTS Project SIAKAD</h2>

<p>
Login sebagai:
<?= htmlspecialchars($_SESSION['username']) ?>
(
<?= htmlspecialchars($_SESSION['role']) ?>
)
</p>

<a href="logout.php">
Logout
</a>

<p>
Total Dosen:
<?= $total ?>
</p>

<p>
Dosen Aktif:
<?= $aktif ?>
</p>

<p>
Dosen Nonaktif:
<?= $nonaktif ?>
</p>

<p>
Total Mata Kuliah:
<?= $totalMK ?>
</p>

<a href="trash.php">
Lihat Sampah
</a>

<br><br>
<form method="GET">

<input
type="text"
name="search"
placeholder="Cari nama atau NIDN"
>

<select name="prodi">
    <option value="">Semua Prodi</option>
    <option value="Informatika">Informatika</option>
    <option value="Sistem Informasi">Sistem Informasi</option>
</select>

<select name="status">
    <option value="">Semua Status</option>
    <option value="Aktif">Aktif</option>
    <option value="Nonaktif">Nonaktif</option>
</select>

<select name="sort">
    <option value="">Urutkan</option>
    <option value="nama_asc">Nama A-Z</option>
    <option value="nama_desc">Nama Z-A</option>
    <option value="nidn_asc">NIDN Kecil-Besar</option>
    <option value="nidn_desc">NIDN Besar-Kecil</option>
</select>

<button type="submit">
Filter
</button>

</form>

<br>
<a href="create.php">
Tambah Data
</a>
<br><br>

<a href="export.php">
Export CSV
</a>


<table border="1" cellpadding="10">

<tr>
    <th>Nama</th>
    <th>NIDN</th>
    <th>Email</th>
    <th>Prodi</th>
    <th>Status</th>
    <th>Mata Kuliah</th>
    <th>Aksi</th>
    <th>Foto</th>
</tr>

<?php if(count($data) > 0): ?>

<?php foreach($data as $row): ?>

<tr>

<td>

<?php if($row['foto']): ?>

<img
src="uploads/<?= $row['foto'] ?>"
width="80"
>

<?php endif; ?>

</td>

<td><?= htmlspecialchars($row['nama']) ?></td>

<td><?= htmlspecialchars($row['nidn']) ?></td>

<td><?= htmlspecialchars($row['email']) ?></td>

<td><?= htmlspecialchars($row['prodi']) ?></td>
<td>

<?php

$stmtMk = $pdo->prepare("
SELECT nama_mk
FROM matakuliah m
JOIN dosen_matakuliah dm
ON m.id = dm.mk_id
WHERE dm.dosen_id = ?
");

$stmtMk->execute([$row['id']]);

$mk = $stmtMk->fetchAll();

foreach($mk as $item){
    echo htmlspecialchars($item['nama_mk']) . "<br>";
}

?>

</td>
<td>

<?php if($row['status_dosen'] == 'Aktif'): ?>

<span style="color:green;">Aktif</span>

<?php else: ?>

<span style="color:red;">Nonaktif</span>

<?php endif; ?>

</td>

<td>

<a href="edit.php?id=<?= $row['id'] ?>">
Edit
</a>

<?php if($currentRole == 'admin'): ?>

|

<a
href="delete.php?id=<?= $row['id'] ?>"
onclick="return confirm('Yakin mau hapus data ini?')"
>
Hapus
</a>

<?php endif; ?>

</td>

</tr>

<?php endforeach; ?>
<?php else: ?>

<tr>

<td colspan="6">
    Data dosen kosong
</td>

</tr>

<?php endif; ?>
</table>
<br><br>

<?php for($i = 1; $i <= $totalPages; $i++): ?>

<a href="?page=<?= $i ?>">
    <?= $i ?>
</a>

<?php endfor; ?>
</body>
</html>