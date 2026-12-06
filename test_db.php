<?php
// Latihan 3 - uji class Database
require_once __DIR__ . '/class/Database.php';

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }

try {
    $db = new Database();
    echo "<p>Koneksi database berhasil.</p>";

    // INSERT (uji juga dengan tanda kutip / karakter khusus)
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (isset($_POST["hapus_id"])) {
            echo $db->deleteUser((int)$_POST["hapus_id"])
                ? "<p>Data berhasil dihapus.</p>" : "<p>Data gagal dihapus.</p>";
        } else {
            $nama  = trim($_POST["nama"] ?? "");
            $email = trim($_POST["email"] ?? "");
            echo $db->insertUser($nama, $email)
                ? "<p>Data berhasil disimpan.</p>" : "<p>Data gagal disimpan (email mungkin sudah ada).</p>";
        }
    }

    $users = $db->getAllUsers();
} catch (RuntimeException $e) {
    echo "<p>" . e($e->getMessage()) . "</p>";
    exit;
}
?>
<h3>Tambah User</h3>
<form method="post">
    Nama: <input type="text" name="nama" required>
    Email: <input type="email" name="email" required>
    <button type="submit">Simpan</button>
</form>

<h3>Daftar User</h3>
<table border="1" cellpadding="6">
    <tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= (int)$u["id"] ?></td>
        <td><?= e($u["nama"]) ?></td>
        <td><?= e($u["email"]) ?></td>
        <td>
            <form method="post" style="margin:0">
                <input type="hidden" name="hapus_id" value="<?= (int)$u["id"] ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
