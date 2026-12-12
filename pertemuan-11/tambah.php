<?php
declare(strict_types=1);
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/repositories/SiswaRepository.php';

$repository = new SiswaRepository((new Database())->connect());
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nis = trim($_POST['nis'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $kelas = trim($_POST['kelas'] ?? '');
    $jurusan = trim($_POST['jurusan'] ?? '');

    if ($nis === '' || $nama === '' || $kelas === '' || $jurusan === '') {
        $error = 'Semua kolom wajib diisi.';
    } else {
        try {
            $repository->tambah($nis, $nama, $kelas, $jurusan);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Data gagal disimpan. Pastikan NIS belum digunakan.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container form-container">
    <a class="back-link" href="index.php">← Kembali ke daftar</a>
    <h1>Tambah Data Siswa</h1>
    <p class="muted">Isi informasi siswa di bawah ini.</p>
    <?php if ($error): ?><p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
    <form method="post">
        <label for="nis">NIS</label>
        <input id="nis" name="nis" maxlength="20" required value="<?= htmlspecialchars($_POST['nis'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        <label for="nama">Nama siswa</label>
        <input id="nama" name="nama" maxlength="100" required value="<?= htmlspecialchars($_POST['nama'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        <label for="kelas">Kelas</label>
        <input id="kelas" name="kelas" maxlength="30" required value="<?= htmlspecialchars($_POST['kelas'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        <label for="jurusan">Jurusan</label>
        <input id="jurusan" name="jurusan" maxlength="100" required value="<?= htmlspecialchars($_POST['jurusan'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        <button class="button" type="submit">Simpan Data</button>
    </form>
</main>
</body>
</html>
