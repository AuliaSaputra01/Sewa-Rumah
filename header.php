<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/cek_login.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $judul ?? 'SI Penyewaan Gedung' ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= $base ?? '' ?>assets/style.css">
</head>
<body>
