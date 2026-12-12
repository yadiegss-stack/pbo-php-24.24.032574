# Proyek Perpustakaan

Proyek PHP OOP menggunakan Composer dan autoload PSR-4.

## Instalasi

Pastikan PHP dan Composer sudah terpasang. Buka terminal di folder proyek, lalu jalankan:

```bash
composer install
```

Untuk memperbarui autoload jika diperlukan:

```bash
composer dump-autoload
```

Jalankan program:

```bash
php index.php
```

`index.php` hanya memuat `vendor/autoload.php`. Class dan trait lainnya dimuat otomatis melalui PSR-4 `App\\` ke `src/`.

## Git

Folder `vendor/` diabaikan oleh Git melalui `.gitignore`. Jangan mengunggah folder `vendor/`.
