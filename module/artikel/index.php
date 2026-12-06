<?php
defined('BASE_URL') or exit('Akses langsung tidak diizinkan.');

$flash = $_SESSION["flash"] ?? "";
unset($_SESSION["flash"]);

try {
    $db = new Database();
    $daftar = $db->getAllArtikel();
    $galat = "";
} catch (Throwable $e) {
    error_log($e->getMessage());
    $daftar = [];
    $galat = "Tidak dapat terhubung ke database.";
}
?>
<h2>Daftar Artikel</h2>
<?php if ($flash): ?><div class="pesan"><?= e($flash) ?></div><?php endif; ?>
<?php if ($galat): ?><div class="galat"><?= e($galat) ?></div><?php endif; ?>

<p><a href="<?= BASE_URL ?>/artikel/tambah">Tambah Artikel</a></p>

<table class="tabel">
    <tr><th>No</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th><th>Aksi</th></tr>
    <?php if (!$daftar): ?>
        <tr><td colspan="6">Belum ada data.</td></tr>
    <?php endif; ?>
    <?php foreach ($daftar as $i => $a): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= e($a["judul"]) ?></td>
        <td><?= e($a["kategori"]) ?></td>
        <td><?= e($a["status"]) ?></td>
        <td><?= e($a["tag"]) ?></td>
        <td>
            <a href="<?= BASE_URL ?>/artikel/ubah?id=<?= (int)$a["id"] ?>">Ubah</a>
            <form method="post" action="<?= BASE_URL ?>/artikel/hapus" style="display:inline"
                  onsubmit="return confirm('Hapus artikel ini?');">
                <input type="hidden" name="id" value="<?= (int)$a["id"] ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
