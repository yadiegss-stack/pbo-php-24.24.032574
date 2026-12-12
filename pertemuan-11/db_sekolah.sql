CREATE DATABASE IF NOT EXISTS db_sekolah
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE db_sekolah;

CREATE TABLE IF NOT EXISTS siswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nis VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    kelas VARCHAR(30) NOT NULL,
    jurusan VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO siswa (nis, nama, kelas, jurusan)
VALUES
('001', 'Andi Saputra', 'X-A', 'Informatika'),
('002', 'Budi Santoso', 'X-B', 'Sistem Informasi'),
('003', 'Citra Amelia', 'X-A', 'Informatika');
