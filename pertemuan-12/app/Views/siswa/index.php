<?php
$title = 'Daftar Siswa';
require __DIR__ . '/../layout/header.php';
?>
<section class="panel">
    <div class="toolbar">
        <h2>Daftar Siswa</h2>
        <a class="button" href="/siswa/tambah">+ Tambah Siswa</a>
    </div>
    <div class="table-wrap">
    <table>
        <thead>
            <tr><th>No.</th><th>NIS</th><th>Nama</th><th>Kelas</th><th>Jurusan</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        <?php if (!$siswa): ?>
            <tr><td colspan="6">Belum ada data siswa.</td></tr>
        <?php else: ?>
            <?php foreach ($siswa as $i => $row): ?>
            <tr>
                <td><?= e($i + 1) ?></td>
                <td><?= e($row['nis']) ?></td>
                <td><?= e($row['nama']) ?></td>
                <td><?= e($row['kelas']) ?></td>
                <td><?= e($row['jurusan']) ?></td>
                <td class="actions">
                    <a href="/siswa/ubah?id=<?= e($row['id']) ?>">Ubah</a>
                    <form method="post" action="/siswa/hapus" onsubmit="return confirm('Hapus data siswa ini?')">
                        <input type="hidden" name="id" value="<?= e($row['id']) ?>">
                        <button type="submit" class="danger">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
