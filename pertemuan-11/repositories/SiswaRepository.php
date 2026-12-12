<?php
declare(strict_types=1);

class SiswaRepository
{
    public function __construct(private PDO $db)
    {
    }

    public function getAll(): array
    {
        return $this->db
            ->query('SELECT * FROM siswa ORDER BY id DESC')
            ->fetchAll();
    }

    public function getById(int $id): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM siswa WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function tambah(string $nis, string $nama, string $kelas, string $jurusan): bool
    {
        $sql = 'INSERT INTO siswa (nis, nama, kelas, jurusan)
                VALUES (:nis, :nama, :kelas, :jurusan)';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'nis' => $nis,
            'nama' => $nama,
            'kelas' => $kelas,
            'jurusan' => $jurusan,
        ]);
    }

    public function ubah(int $id, string $nis, string $nama, string $kelas, string $jurusan): bool
    {
        $sql = 'UPDATE siswa
                SET nis = :nis, nama = :nama, kelas = :kelas, jurusan = :jurusan
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'nis' => $nis,
            'nama' => $nama,
            'kelas' => $kelas,
            'jurusan' => $jurusan,
        ]);
    }

    public function hapus(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM siswa WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
