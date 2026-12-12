
<?php

header("Content-Type: text/plain; charset=UTF-8");

// Memanggil file class
require_once "mahasiswa.php";
require_once "produk.php";

// Membuat 3 object mahasiswa
$mhs1 = new Mahasiswa("001", "Andi", "PTI", 3.80);
$mhs2 = new Mahasiswa("002", "Budi", "PTI", 3.20);
$mhs3 = new Mahasiswa("003", "Citra", "PTI", 2.90);

// Menampilkan data mahasiswa
echo "====================================" . PHP_EOL;
echo "          DATA MAHASISWA            " . PHP_EOL;
echo "====================================" . PHP_EOL;

$daftar = [$mhs1, $mhs2, $mhs3];

foreach ($daftar as $index => $mhs) {

    echo PHP_EOL;
    echo "MAHASISWA " . ($index + 1) . PHP_EOL;
    echo "------------------------------------" . PHP_EOL;

    $mhs->info();

    echo "Predikat : " . $mhs->predikat() . PHP_EOL;
}

// Membuat object produk
$produk1 = new Produk("Produk", 5000, 3);

// Menampilkan data produk
echo PHP_EOL;
echo "====================================" . PHP_EOL;
echo "             DATA PRODUK            " . PHP_EOL;
echo "====================================" . PHP_EOL;

echo "Nama Produk : " . $produk1->nama . PHP_EOL;
echo "Harga       : " . $produk1->harga . PHP_EOL;
echo "Stok        : " . $produk1->stok . PHP_EOL;
echo "Total Nilai : " . $produk1->totalNilai() . PHP_EOL;

echo PHP_EOL;
echo "====================================" . PHP_EOL;
echo "          PROGRAM SELESAI           " . PHP_EOL;
echo "====================================" . PHP_EOL;

?>