
<?php

require_once 'Pegawai.php';
require_once 'Guru.php';
require_once 'Staf.php';
require_once 'Honorer.php';
require_once 'Sekolah.php';

echo "====================================\n";
echo "     SISTEM PENGGAJIAN SEKOLAH\n";
echo "====================================\n\n";

// Membuat objek pegawai
$guru = new Guru("Pak Andi", 4000000, 24);
$staf = new Staf("Bu Siti", 3500000, 500000);
$honorer = new Honorer("Budi", 25000, 80);

// Membuat objek sekolah
$sekolah = new Sekolah();

// Menambahkan pegawai ke sekolah
$sekolah->tambahPegawai($guru);
$sekolah->tambahPegawai($staf);
$sekolah->tambahPegawai($honorer);

// Menampilkan daftar pegawai
echo "DAFTAR PEGAWAI\n";
echo "====================================\n";

$sekolah->tampilkanPegawai();

// Menampilkan laporan gaji
$sekolah->tampilkanLaporanGaji();

echo "\nPROGRAM SELESAI\n";