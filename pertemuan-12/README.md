# Proyek MVC Pengelolaan Data Siswa

Aplikasi PHP Native + MySQL + PDO dengan pola MVC, Router, dua Controller, dan CRUD.

## Struktur

- `public/index.php`: front controller dan daftar route.
- `app/Core/Router.php`: menangani route GET dan POST.
- `app/Controllers/HomeController.php`: controller halaman beranda.
- `app/Controllers/SiswaController.php`: controller CRUD siswa.
- `app/Models/Siswa.php`: akses data/database.
- `app/Views/`: tampilan aplikasi.
- `database/db_sekolah.sql`: struktur dan contoh data.

## Cara menjalankan dengan Laragon

1. Ekstrak folder proyek ke `C:\\laragon\\www\\proyek-mvc-siswa`.
2. Jalankan Apache dan MySQL melalui Laragon.
3. Buka phpMyAdmin, lalu import `database/db_sekolah.sql`.
4. Pastikan konfigurasi database di `app/Core/Database.php` sesuai dengan komputer.
5. Atur document root Virtual Host ke folder `public`, atau gunakan konfigurasi Apache agar `public` menjadi folder web.
6. Akses aplikasi melalui domain lokal yang mengarah ke folder `public`.

> Jika ingin menjalankan dengan PHP built-in server dari folder proyek:
> `php -S localhost:8000 -t public`
> Kemudian buka `http://localhost:8000`.

## Route

| Method | URL | Fungsi |
|---|---|---|
| GET | `/` | Beranda |
| GET | `/siswa` | Daftar siswa |
| GET | `/siswa/tambah` | Form tambah |
| POST | `/siswa/simpan` | Simpan siswa |
| GET | `/siswa/ubah?id=1` | Form ubah |
| POST | `/siswa/update?id=1` | Proses ubah |
| POST | `/siswa/hapus` | Hapus siswa |

## Penerapan keamanan output

Semua data dinamis yang ditampilkan di view dilewatkan melalui fungsi `e()` yang menggunakan `htmlspecialchars()` dengan UTF-8. Query database menggunakan PDO prepared statements.
