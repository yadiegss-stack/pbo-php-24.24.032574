# Bangun Datar dan Notifikasi (PHP OOP)

Proyek latihan PHP OOP ini berisi:
- Abstract class `BangunDatar`.
- Class `Lingkaran`, `Segitiga`, dan `PersegiPanjang`.
- Method `luas()` dan `keliling()`.
- Interface `Notifikasi`.
- Implementasi `Email`, `WhatsApp`, dan `SMS`.
- Fungsi `kirimSemua()` yang menerapkan polimorfisme.

## Persyaratan
- PHP 8.0 atau lebih baru.

## Struktur folder

```text
bangun-datar-notifikasi/
├── src/
│   ├── BangunDatar/
│   │   ├── BangunDatar.php
│   │   ├── Lingkaran.php
│   │   ├── Segitiga.php
│   │   └── PersegiPanjang.php
│   ├── Notifikasi/
│   │   ├── Notifikasi.php
│   │   ├── Email.php
│   │   ├── WhatsApp.php
│   │   └── SMS.php
│   └── Fungsi.php
├── index.php
└── README.md
```

## Cara menjalankan

1. Buka folder proyek di VS Code.
2. Buka terminal pada folder `bangun-datar-notifikasi`.
3. Jalankan:

   ```bash
   php index.php
   ```

Hasil akan ditampilkan di terminal.

## Contoh hasil utama

- Luas Lingkaran dengan jari-jari 7: sekitar `153.94`.
- Luas Persegi Panjang 3 × 4: `12`.
- Keliling Persegi Panjang 3 × 4: `14`.
- `kirimSemua()` mengembalikan 3 hasil: Email, WhatsApp, dan SMS.

## Abstract Class dan Interface

### Kapan memilih abstract class?

Gunakan abstract class ketika beberapa class memiliki hubungan pewarisan dan membutuhkan dasar yang sama, misalnya properti atau implementasi method bersama. Pada proyek ini, `Lingkaran`, `Segitiga`, dan `PersegiPanjang` mewarisi `BangunDatar`.

### Kapan memilih interface?

Gunakan interface ketika beberapa class perlu mengikuti kontrak method yang sama, meskipun class tersebut tidak harus berada dalam satu hierarki pewarisan. Pada proyek ini, `Email`, `WhatsApp`, dan `SMS` mengimplementasikan `Notifikasi` dan menyediakan method `kirim()`.

## Catatan

Proyek ini menggunakan `require_once` di `index.php` dan file terkait agar sederhana untuk latihan. Ini bukan konfigurasi Composer atau autoload PSR-4.
