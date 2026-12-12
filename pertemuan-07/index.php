<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Models\Buku;
use App\Models\Anggota;
use App\Services\Peminjaman;

$buku = new Buku("Belajar PHP OOP", "Andi");
$anggota = new Anggota("Budi", "AG001");
$peminjaman = new Peminjaman();

echo "================================\n";
echo "       DATA PERPUSTAKAAN        \n";
echo "================================\n\n";

echo "DATA BUKU\n";
echo $buku->getInfo() . "\n\n";

echo "DATA ANGGOTA\n";
echo $anggota->getInfo() . "\n\n";

echo "PROSES PEMINJAMAN\n";
echo $peminjaman->pinjam($buku, $anggota) . "\n\n";

echo "PENGUJIAN TOUCH()\n";
$buku->touch();
echo "Created At: " . $buku->getCreatedAt() . "\n";
echo "Timestamp terisi: " . (!empty($buku->createdAt) ? "YA" : "TIDAK") . "\n";
echo "\n================================\n";
