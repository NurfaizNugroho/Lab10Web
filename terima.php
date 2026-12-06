<?php
// Halaman penerima POST untuk form_input.php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_input.php");
    exit;
}

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }

$nama   = trim($_POST["nama"] ?? "");
$email  = trim($_POST["email"] ?? "");
$tgl    = trim($_POST["tgl_lahir"] ?? "");
$jk     = $_POST["jenis_kelamin"] ?? "";
$agama  = $_POST["agama"] ?? "";
$hobi   = $_POST["hobi"] ?? [];
$alamat = trim($_POST["alamat"] ?? "");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Data Diterima</title></head>
<body>
<h2>Data yang Diterima</h2>
<table border="1" cellpadding="6">
    <tr><td>Nama</td><td><?= e($nama) ?></td></tr>
    <tr><td>Email</td><td><?= e($email) ?></td></tr>
    <tr><td>Password</td><td>(tidak ditampilkan)</td></tr>
    <tr><td>Tanggal Lahir</td><td><?= e($tgl) ?></td></tr>
    <tr><td>Jenis Kelamin</td><td><?= e($jk) ?></td></tr>
    <tr><td>Agama</td><td><?= e($agama) ?></td></tr>
    <tr><td>Hobi</td><td><?= e(implode(", ", (array)$hobi)) ?></td></tr>
    <tr><td>Alamat</td><td><?= nl2br(e($alamat)) ?></td></tr>
</table>
<p><a href="form_input.php">Kembali</a></p>
</body>
</html>
