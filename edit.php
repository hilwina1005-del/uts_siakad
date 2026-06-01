<?php

require 'Database.php';

$db = new Database();
$pdo = $db->connect();

$id = $_GET['id'];

$stmt = $pdo->prepare("
    SELECT * FROM dosen
    WHERE id = ?
");

$stmt->execute([$id]);

$dosen = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama = $_POST['nama'];
    $nidn = $_POST['nidn'];
    $email = $_POST['email'];
    $prodi = $_POST['prodi'];
    $status = $_POST['status'];
    $foto = $dosen['foto'];

if (!empty($_FILES['foto']['name'])) {

    if (
        $dosen['foto'] &&
        file_exists('uploads/' . $dosen['foto'])
    ) {
        unlink('uploads/' . $dosen['foto']);
    }

    $namaFile = time() . '_' . $_FILES['foto']['name'];

    move_uploaded_file(
        $_FILES['foto']['tmp_name'],
        'uploads/' . $namaFile
    );

    $foto = $namaFile;
}
    $update = $pdo->prepare("
        UPDATE dosen
        SET
        nama=?,
        nidn=?,
        email=?,
        prodi=?,
        status_dosen=?,
        foto=?
        WHERE id = ?
    ");

    $update->execute([
        $nama,
        $nidn,
        $email,
        $prodi,
        $status,
        $foto,
        $id
    ]);

    header("Location: index.php");
    exit;
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Dosen</title>
</head>

<body>

<h2>Edit Dosen</h2>

<form method="POST" enctype="multipart/form-data">

<p>
Nama:
<br>
<input
type="text"
name="nama"
value="<?= htmlspecialchars($dosen['nama']) ?>"
required
>
</p>

<p>
NIDN:
<br>
<input
type="text"
name="nidn"
value="<?= htmlspecialchars($dosen['nidn']) ?>"
required
>
</p>

<p>
Email:
<br>
<input
type="email"
name="email"
value="<?= htmlspecialchars($dosen['email']) ?>"
required
>
</p>

<p>
Program Studi:
<br>
<input
type="text"
name="prodi"
value="<?= htmlspecialchars($dosen['prodi']) ?>"
required
>
</p>

<p>
Status:
<br>

<select name="status">

<option value="Aktif"
<?= $dosen['status_dosen'] == 'Aktif' ? 'selected' : '' ?>>
Aktif
</option>

<option value="Nonaktif"
<?= $dosen['status_dosen'] == 'Nonaktif' ? 'selected' : '' ?>>
Nonaktif
</option>

</select>

</p>

<p>
Foto:
<br>

<?php if($dosen['foto']): ?>

<img
src="uploads/<?= $dosen['foto'] ?>"
width="80"
>

<br><br>

<?php endif; ?>

<input type="file" name="foto">

</p>

<button type="submit">
Update
</button>

</form>
<br>

<a href="index.php">
    Kembali
</a>
</body>
</html>