<?php
defined('BASE_URL') or exit('Akses langsung tidak diizinkan.');
require_once __DIR__ . '/_form.php';

$form   = buatFormArtikel("Simpan");
$galat  = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data = ambilDataArtikel();
    $err  = validasiArtikel($data);

    if (!$err) {
        try {
            $db = new Database();
            $ok = $db->insertArtikel(
                $data["judul"], $data["kategori"], $data["status"],
                implode(",", $data["tag"]), $data["isi"]
            );
            if ($ok) {
                $_SESSION["flash"] = "Artikel berhasil ditambahkan.";
                header("Location: " . BASE_URL . "/artikel/index");
                exit;
            }
            $galat = "Artikel gagal disimpan.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $galat = "Terjadi kesalahan saat menyimpan data.";
        }
    }
    // data input dipertahankan saat validasi gagal
    $form->setValues($data);
    $form->setErrors($err);
}
?>
<h2>Tambah Artikel</h2>
<?php if ($galat): ?><div class="galat"><?= e($galat) ?></div><?php endif; ?>
<?php $form->displayForm(); ?>
