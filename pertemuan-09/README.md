# Proyek Exception - LAB 9

## Persyaratan
- PHP 8.1 atau lebih baru
- Composer

## Instalasi
Buka terminal pada folder `proyek-exception`, lalu jalankan:

```bash
composer install
```

## Menjalankan PHPUnit

```bash
vendor/bin/phpunit
```

Atau:

```bash
composer test
```

## Isi proyek
- `src/Exceptions/`: dua custom exception.
- `src/Models/`: class Siswa dan Rekening.
- `tests/`: pengujian PHPUnit untuk skenario berhasil dan gagal.

Terdapat 8 test: 4 skenario berhasil dan 4 skenario yang mengharapkan exception.
