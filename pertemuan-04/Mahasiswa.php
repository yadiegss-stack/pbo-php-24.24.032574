
<?php
declare(strict_types=1);

class Mahasiswa
{
    public const BATAS_SKS = 24;

    private static int $jumlah = 0;

    public function __construct(
        public readonly string $nim,
        public string $nama,
        public string $prodi,
        public float $ipk
    ) {
        self::$jumlah++;
    }

    public static function getJumlah(): int
    {
        return self::$jumlah;
    }

    public function info(): string
    {
        return "NIM: {$this->nim}\n"
            . "Nama: {$this->nama}\n"
            . "Program Studi: {$this->prodi}\n"
            . "IPK: {$this->ipk}\n";
    }

    public function predikat(): Predikat
    {
        return match (true) {
            $this->ipk >= 3.51 => Predikat::Cumlaude,
            $this->ipk >= 3.01 => Predikat::SangatMemuaskan,
            default => Predikat::Memuaskan,
        };
    }
}