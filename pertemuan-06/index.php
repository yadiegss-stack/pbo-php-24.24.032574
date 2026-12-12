<?php

// Memuat class BangunDatar dan turunannya.
require_once __DIR__ . '/src/BangunDatar/BangunDatar.php';
require_once __DIR__ . '/src/BangunDatar/Lingkaran.php';
require_once __DIR__ . '/src/BangunDatar/Segitiga.php';
require_once __DIR__ . '/src/BangunDatar/PersegiPanjang.php';

// Memuat interface dan class notifikasi.
require_once __DIR__ . '/src/Notifikasi/Notifikasi.php';
require_once __DIR__ . '/src/Notifikasi/Email.php';
require_once __DIR__ . '/src/Notifikasi/WhatsApp.php';
require_once __DIR__ . '/src/Notifikasi/SMS.php';
require_once __DIR__ . '/src/Fungsi.php';

// Menampilkan hasil dalam format terminal.
echo "=====================================\n";
echo "         PROGRAM BANGUN DATAR\n";
echo "=====================================\n\n";

$lingkaran = new Lingkaran(7);
echo "1. LINGKARAN\n";
echo "   Jari-jari : 7\n";
echo "   Luas      : " . number_format($lingkaran->luas(), 2) . "\n";
echo "   Keliling  : " . number_format($lingkaran->keliling(), 2) . "\n\n";

$segitiga = new Segitiga(6, 4, 5, 5, 6);
echo "2. SEGITIGA\n";
echo "   Alas      : 6\n";
echo "   Tinggi    : 4\n";
echo "   Luas      : " . number_format($segitiga->luas(), 2) . "\n";
echo "   Keliling  : " . number_format($segitiga->keliling(), 2) . "\n\n";

$persegiPanjang = new PersegiPanjang(3, 4);
echo "3. PERSEGI PANJANG\n";
echo "   Panjang   : 3\n";
echo "   Lebar     : 4\n";
echo "   Luas      : " . number_format($persegiPanjang->luas(), 2) . "\n";
echo "   Keliling  : " . number_format($persegiPanjang->keliling(), 2) . "\n\n";

echo "=====================================\n";
echo "          PROGRAM NOTIFIKASI\n";
echo "=====================================\n\n";

$daftarNotifikasi = [
    new Email(),
    new WhatsApp(),
    new SMS()
];

$hasil = kirimSemua($daftarNotifikasi, 'Selamat datang!');

foreach ($hasil as $index => $pesan) {
    echo ($index + 1) . ". " . $pesan . "\n";
}

echo "\n-------------------------------------\n";
echo "Total hasil notifikasi: " . count($hasil) . "\n";
echo "-------------------------------------\n";
