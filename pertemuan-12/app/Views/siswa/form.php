<?php
require __DIR__ . '/../layout/header.php';
?>
<section class="panel">
    <h2><?= e($judul) ?></h2>
    <form method="post" action="<?= e($action) ?>" class="data-form">
        <label>NIS
            <input type="text" name="nis" required maxlength="30" value="<?= e($data['nis']) ?>">
        </label>
        <label>Nama Lengkap
            <input type="text" name="nama" required maxlength="100" value="<?= e($data['nama']) ?>">
        </label>
        <label>Kelas
            <input type="text" name="kelas" required maxlength="30" value="<?= e($data['kelas']) ?>">
        </label>
        <label>Jurusan
            <input type="text" name="jurusan" required maxlength="100" value="<?= e($data['jurusan']) ?>">
        </label>
        <div class="form-actions">
            <button type="submit">Simpan</button>
            <a href="/siswa">Batal</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
