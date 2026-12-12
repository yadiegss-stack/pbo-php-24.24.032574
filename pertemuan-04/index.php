
<?php
declare(strict_types=1);

// Memanggil semua file
require_once 'Predikat.php';
require_once 'Semester.php';
require_once 'Mahasiswa.php';
require_once 'Produk.php';

echo "====================================\n";
echo "       PENGUJIAN LAB 4\n";
echo "====================================\n\n";

// ==========================================
// PENGUJIAN MAHASISWA
// ==========================================

echo "1. DATA MAHASISWA\n";
echo "------------------------------------\n";

$m1 = new Mahasiswa("001", "Andi", "Pendidikan TI", 3.80);
$m2 = new Mahasiswa("002", "Budi", "Pendidikan TI", 3.20);
$m3 = new Mahasiswa("003", "Citra", "Pendidikan TI", 2.90);

echo $m1->info();
echo "Predikat: " . $m1->predikat()->label() . "\n\n";

echo $m2->info();
echo "Predikat: " . $m2->predikat()->label() . "\n\n";

echo $m3->info();
echo "Predikat: " . $m3->predikat()->label() . "\n\n";

// ==========================================
// PENGUJIAN CONST DAN STATIC
// ==========================================

echo "2. PENGUJIAN CONST DAN STATIC\n";
echo "------------------------------------\n";

echo "Batas SKS: " . Mahasiswa::BATAS_SKS . "\n";
echo "Jumlah Mahasiswa: " . Mahasiswa::getJumlah() . "\n\n";

// ==========================================
// PENGUJIAN PRODUK
// ==========================================

echo "3. DATA PRODUK\n";
echo "------------------------------------\n";

$p1 = new Produk("Buku", 5000, 3);

echo $p1->info();
echo "Jumlah object Produk: " . Produk::getJumlah() . "\n\n";

// ==========================================
// PENGUJIAN ENUM SEMESTER
// ==========================================

echo "4. PENGUJIAN ENUM SEMESTER\n";
echo "------------------------------------\n";

$semester = Semester::from('ganjil');

echo "Nama Semester: " . $semester->name . "\n";
echo "Nilai Semester: " . $semester->value . "\n\n";

// ==========================================
// PENGUJIAN READONLY
// ==========================================

echo "5. PENGUJIAN READONLY\n";
echo "------------------------------------\n";

try {
    $m1->nim = "999";
} catch (Error $e) {
    echo "BERHASIL: NIM tidak dapat diubah karena readonly.\n";
}

echo "\n====================================\n";
echo "       PENGUJIAN SELESAI\n";
echo "====================================\n";