<?php
declare(strict_types=1);
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/repositories/SiswaRepository.php';

$repository = new SiswaRepository((new Database())->connect());
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit('ID tidak valid.');
}

$data = $repository->getById($id);
if (!$data) {
    http_response_code(404);
    exit('Data siswa tidak ditemukan.');
}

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
            $repository->ubah($id, $nis, $nama, $kelas, $jurusan);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Data gagal diperbarui. Pastikan NIS belum digunakan siswa lain.';
        }
    }
}

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container form-container">
    <a class="back-link" href="index.php">← Kembali ke daftar</a>
    <h1>Edit Data Siswa</h1>
    <p class="muted">Perbarui informasi siswa.</p>
    <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
    <form method="post">
        <label for="nis">NIS</label>
        <input id="nis" name="nis" maxlength="20" required value="<?= e($_POST['nis'] ?? $data['nis']) ?>">
        <label for="nama">Nama siswa</label>
        <input id="nama" name="nama" maxlength="100" required value="<?= e($_POST['nama'] ?? $data['nama']) ?>">
        <label for="kelas">Kelas</label>
        <input id="kelas" name="kelas" maxlength="30" required value="<?= e($_POST['kelas'] ?? $data['kelas']) ?>">
        <label for="jurusan">Jurusan</label>
        <input id="jurusan" name="jurusan" maxlength="100" required value="<?= e($_POST['jurusan'] ?? $data['jurusan']) ?>">
        <button class="button" type="submit">Simpan Perubahan</button>
    </form>
</main>
</body>
</html>
