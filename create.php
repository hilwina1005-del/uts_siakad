<?php

session_start();

if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'Database.php';

$db = new Database();
$pdo = $db->connect();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

if (
    !isset($_POST['token']) ||
    $_POST['token'] !== $_SESSION['token']
) {
    die("CSRF token tidak valid");
}

    $errors = [];

    $nama = trim($_POST['nama']);
    $nidn = trim($_POST['nidn']);
    $email = trim($_POST['email']);
    $prodi = trim($_POST['prodi']);
    $status = $_POST['status'];

    $foto = '';

    if (!empty($_FILES['foto']['name'])) {

        $namaFile = time() . '_' . $_FILES['foto']['name'];

        move_uploaded_file(
            $_FILES['foto']['tmp_name'],
            'uploads/' . $namaFile
        );

        $foto = $namaFile;
    }

    if (empty($errors)) {

        $stmt = $pdo->prepare("
            INSERT INTO dosen
            (nama, nidn, email, prodi, status_dosen, foto)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $nama,
            $nidn,
            $email,
            $prodi,
            $status,
            $foto
        ]);

        header("Location: index.php");
        exit;
    }
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Tambah Dosen</title>
</head>

<body>

<h2>Tambah Dosen</h2>

<?php if (!empty($errors)): ?>
$foto = '';

if (!empty($_FILES['foto']['name'])) {

    $namaFile = time() . '_' . $_FILES['foto']['name'];

    move_uploaded_file(
        $_FILES['foto']['tmp_name'],
        'uploads/' . $namaFile
    );

    $foto = $namaFile;
}
}
<ul>

<?php foreach($errors as $error): ?>

<li>
<?= $error ?>
</li>

<?php endforeach; ?>

</ul>

<?php endif; ?>
<form method="POST" enctype="multipart/form-data">

<input
type="hidden"
name="token"
value="<?= $_SESSION['token'] ?>"
>

    <p>
        Nama:
        <br>
        <input type="text" name="nama" required>
    </p>

    <p>
        NIDN:
        <br>
        <input type="text" name="nidn" required>
    </p>

    <p>
        Email:
        <br>
        <input type="email" name="email" required>
    </p>

    <p>
        Program Studi:
        <br>
        <input type="text" name="prodi" required>
    </p>

    <p>
        Status:
        <br>

        <select name="status">

            <option value="Aktif">
                Aktif
            </option>

            <option value="Nonaktif">
                Nonaktif
            </option>

        </select>

    </p>

<p>
Foto:
<br>
<input type="file" name="foto">
</p>
    <button type="submit">
        Simpan
    </button>

</form>
<br>

<a href="index.php">
    Kembali
</a>
</body>
</html>