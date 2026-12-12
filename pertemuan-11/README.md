# Sistem Pengelolaan Data Siswa

Contoh proyek CRUD PHP 8 + MySQL menggunakan PDO dan pola Repository.

## Kebutuhan
- PHP 8.1 atau lebih baru
- MySQL/MariaDB
- Ekstensi `pdo_mysql`
- Laragon atau web server PHP lokal

## Struktur
```text
crud-siswa/
├── config/Database.php
├── repositories/SiswaRepository.php
├── index.php
├── tambah.php
├── edit.php
├── hapus.php
├── style.css
├── db_sekolah.sql
└── README.md
```

## Menjalankan di Laragon
1. Ekstrak folder `crud-siswa` ke `C:\\laragon\\www\\`.
2. Jalankan Apache dan MySQL dari Laragon.
3. Buka phpMyAdmin dan impor `db_sekolah.sql`.
4. Periksa kredensial database di `config/Database.php`.
5. Buka `http://localhost/crud-siswa/`.

## Fitur
- Create: tambah siswa
- Read: daftar siswa dan detail berdasarkan ID
- Update: edit siswa
- Delete: hapus siswa melalui POST
- Query database memakai PDO prepared statements.

## Catatan keamanan
Contoh aplikasi ini menggunakan prepared statements untuk input database dan `htmlspecialchars()` untuk output HTML. Untuk penggunaan nyata, tambahkan autentikasi, otorisasi, token CSRF untuk seluruh form perubahan data, validasi sisi server yang lebih ketat, dan jangan tampilkan detail exception database kepada pengguna.

Pengujian SQL Injection harus dilakukan hanya pada database lokal/lingkungan yang diizinkan. Bandingkan kode rentan yang hanya digunakan sebagai demonstrasi dengan versi PDO di aplikasi ini.
