<?php
declare(strict_types=1);

class Siswa
{
    public function __construct(private PDO $db) {}

    public function semua(): array
    {
        $stmt = $this->db->query('SELECT * FROM siswa ORDER BY id DESC');
        return $stmt->fetchAll();
    }

    public function cari(int $id): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM siswa WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function tambah(array $data): bool
    {
        $sql = 'INSERT INTO siswa (nis, nama, kelas, jurusan)
                VALUES (:nis, :nama, :kelas, :jurusan)';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'nis' => $data['nis'],
            'nama' => $data['nama'],
            'kelas' => $data['kelas'],
            'jurusan' => $data['jurusan'],
        ]);
    }

    public function ubah(int $id, array $data): bool
    {
        $sql = 'UPDATE siswa
                SET nis = :nis, nama = :nama, kelas = :kelas, jurusan = :jurusan
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'nis' => $data['nis'],
            'nama' => $data['nama'],
            'kelas' => $data['kelas'],
            'jurusan' => $data['jurusan'],
            'id' => $id,
        ]);
    }

    public function hapus(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM siswa WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
