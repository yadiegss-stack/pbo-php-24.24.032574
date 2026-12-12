<?php
declare(strict_types=1);
session_start();
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/repositories/SiswaRepository.php';

$repository = new SiswaRepository((new Database())->connect());
$siswa = $repository->getAll();

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container">
    <header class="page-header">
        <div>
            <p class="eyebrow">ADMINISTRASI PENDIDIKAN</p>
            <h1>Sistem Pengelolaan Data Siswa</h1>
            <p class="muted">Kelola data siswa dengan mudah.</p>
        </div>
        <a class="button" href="tambah.php">+ Tambah Siswa</a>
    </header>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'deleted'): ?>
        <p class="notice">Data siswa berhasil dihapus.</p>
    <?php endif; ?>

    <section class="table-card">
        <h2>Daftar Siswa</h2>
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>No.</th><th>NIS</th><th>Nama</th><th>Kelas</th><th>Jurusan</th><th>Aksi</th>
                </tr>
                </thead>
                <tbody>
                <?php if (!$siswa): ?>
                    <tr><td colspan="6" class="empty">Belum ada data siswa.</td></tr>
                <?php else: ?>
                    <?php foreach ($siswa as $i => $data): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= e($data['nis']) ?></td>
                            <td><?= e($data['nama']) ?></td>
                            <td><?= e($data['kelas']) ?></td>
                            <td><?= e($data['jurusan']) ?></td>
                            <td class="actions">
                                <a class="button small secondary" href="edit.php?id=<?= (int)$data['id'] ?>">Edit</a>
                                <form method="post" action="hapus.php" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    <input type="hidden" name="id" value="<?= (int)$data['id'] ?>">
                                    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf'] ?? '') ?>">
                                    <button class="button small danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
</body>
</html>
