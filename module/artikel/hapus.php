<?php
defined('BASE_URL') or exit('Akses langsung tidak diizinkan.');

// Hapus hanya lewat POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo "<h2>405 - Metode tidak diizinkan</h2>";
    return;
}

$id = (int)($_POST["id"] ?? 0);
try {
    $db = new Database();
    $_SESSION["flash"] = ($id > 0 && $db->deleteArtikel($id))
        ? "Artikel berhasil dihapus." : "Artikel gagal dihapus.";
} catch (Throwable $e) {
    error_log($e->getMessage());
    $_SESSION["flash"] = "Terjadi kesalahan saat menghapus data.";
}
header("Location: " . BASE_URL . "/artikel/index");
exit;
