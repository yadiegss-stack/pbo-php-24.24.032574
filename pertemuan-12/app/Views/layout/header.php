<?php
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Sistem Data Siswa') ?></title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<header>
    <h1>Sistem Pengelolaan Data Siswa</h1>
    <nav>
        <a href="/">Beranda</a>
        <a href="/siswa">Data Siswa</a>
    </nav>
</header>
<main>
