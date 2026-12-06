<?php
defined('BASE_URL') or exit('Akses langsung tidak diizinkan.');

// Pilihan yang diizinkan (dipakai untuk membangun form sekaligus validasi server)
const KATEGORI_ARTIKEL = ["Teknologi" => "Teknologi", "Pendidikan" => "Pendidikan", "Olahraga" => "Olahraga"];
const STATUS_ARTIKEL   = ["draft" => "Draft", "terbit" => "Terbit"];
const TAG_ARTIKEL      = ["php" => "PHP", "oop" => "OOP", "mysql" => "MySQL", "web" => "Web"];

function buatFormArtikel($tombol)
{
    $form = new Form("", $tombol);
    $form->addField("judul", "Judul", "text", [], ["required" => true]);
    $form->addField("kategori", "Kategori", "select", KATEGORI_ARTIKEL);
    $form->addField("status", "Status", "radio", STATUS_ARTIKEL, ["default" => "draft"]);
    $form->addField("tag", "Tag", "checkbox", TAG_ARTIKEL);
    $form->addField("isi", "Isi", "textarea", [], ["required" => true, "rows" => 8]);
    return $form;
}

// Ambil + bersihkan data POST
function ambilDataArtikel()
{
    $tag = array_values(array_intersect(array_keys(TAG_ARTIKEL), (array)($_POST["tag"] ?? [])));
    return [
        "judul"    => trim($_POST["judul"] ?? ""),
        "kategori" => $_POST["kategori"] ?? "",
        "status"   => $_POST["status"] ?? "",
        "tag"      => $tag,
        "isi"      => trim($_POST["isi"] ?? "")
    ];
}

// Validasi server-side; mengembalikan array pesan error per field
function validasiArtikel($d)
{
    $err = [];
    if ($d["judul"] === "") $err["judul"] = "Judul wajib diisi.";
    elseif (mb_strlen($d["judul"]) > 200) $err["judul"] = "Judul maksimal 200 karakter.";
    if (!array_key_exists($d["kategori"], KATEGORI_ARTIKEL)) $err["kategori"] = "Kategori tidak valid.";
    if (!array_key_exists($d["status"], STATUS_ARTIKEL)) $err["status"] = "Status wajib dipilih.";
    if ($d["isi"] === "") $err["isi"] = "Isi artikel wajib diisi.";
    return $err;
}
?>
