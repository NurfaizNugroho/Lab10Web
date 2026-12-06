<?php defined('BASE_URL') or exit('Akses langsung tidak diizinkan.'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Aplikasi Modular</title>
<style>
    body { font-family: Arial, sans-serif; margin: 0; }
    header { background: #1f4e79; color: #fff; padding: 10px 20px; }
    header h1 { margin: 0; font-size: 22px; }
    .layout { display: flex; min-height: 70vh; }
    nav { width: 200px; background: #eef3f8; padding: 15px; }
    nav a { display: block; margin-bottom: 8px; color: #1f4e79; text-decoration: none; }
    main { flex: 1; padding: 20px; }
    table { border-collapse: collapse; }
    td, th { padding: 6px 10px; }
    .tabel td, .tabel th { border: 1px solid #999; }
    .pesan { background: #e6f4ea; border: 1px solid #5cb85c; padding: 8px; margin-bottom: 10px; }
    .galat { background: #fdecea; border: 1px solid #d9534f; padding: 8px; margin-bottom: 10px; }
    footer { background: #eee; text-align: center; padding: 8px; }
</style>
</head>
<body>
<header><h1>Aplikasi Modular PHP</h1></header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
