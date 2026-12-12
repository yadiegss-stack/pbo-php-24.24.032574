
<?php
declare(strict_types=1);

class Produk
{
    private static int $jumlah = 0;

    public function __construct(
        public string $nama,
        public float $harga,
        public int $stok
    ) {
        self::$jumlah++;
    }

    public static function getJumlah(): int
    {
        return self::$jumlah;
    }

    public function totalNilai(): float
    {
        return $this->harga * $this->stok;
    }

    public function info(): string
    {
        return "Nama Produk: {$this->nama}\n"
            . "Harga: {$this->harga}\n"
            . "Stok: {$this->stok}\n"
            . "Total Nilai: {$this->totalNilai()}\n";
    }
}