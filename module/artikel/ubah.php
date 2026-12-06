<?php
defined('BASE_URL') or exit('Akses langsung tidak diizinkan.');
require_once __DIR__ . '/_form.php';

$id    = (int)($_GET["id"] ?? 0);
$galat = "";
$form  = buatFormArtikel("Perbarui");

try {
    $db      = new Database();
    $artikel = $id > 0 ? $db->getArtikelById($id) : null;
} catch (Throwable $e) {
    error_log($e->getMessage());
    $artikel = null;
    $galat   = "Tidak dapat terhubung ke database.";
}

if (!$artikel) {
    http_response_code(404);
    echo "<h2>Artikel tidak ditemukan</h2>";
    if ($galat) echo '<div class="galat">' . e($galat) . '</div>';
    echo '<p><a href="' . BASE_URL . '/artikel/index">Kembali ke daftar</a></p>';
    return;
}

// Nilai awal form = data dari database
$form->setValues([
    "judul"    => $artikel["judul"],
    "kategori" => $artikel["kategori"],
    "status"   => $artikel["status"],
    "tag"      => $artikel["tag"] === "" ? [] : explode(",", $artikel["tag"]),
    "isi"      => $artikel["isi"]
]);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data = ambilDataArtikel();
    $err  = validasiArtikel($data);

    if (!$err) {
        try {
            if ($db->updateArtikel($id, $data["judul"], $data["kategori"], $data["status"],
                                   implode(",", $data["tag"]), $data["isi"])) {
                $_SESSION["flash"] = "Artikel berhasil diperbarui.";
                header("Location: " . BASE_URL . "/artikel/index");
                exit;
            }
            $galat = "Artikel gagal diperbarui.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $galat = "Terjadi kesalahan saat memperbarui data.";
        }
    }
    $form->setValues($data);
    $form->setErrors($err);
}
?>
<h2>Ubah Artikel</h2>
<?php if ($galat): ?><div class="galat"><?= e($galat) ?></div><?php endif; ?>
<?php $form->displayForm(); ?>
