
<?php

require_once 'Pegawai.php';

class Sekolah
{
    private array $daftarPegawai = [];

    public function tambahPegawai(Pegawai $p): void
    {
        $this->daftarPegawai[] = $p;
    }

    public function getJumlahPegawai(): int
    {
        return count($this->daftarPegawai);
    }

    public function tampilkanPegawai(): void
    {
        foreach ($this->daftarPegawai as $pegawai) {
            echo $pegawai->info() . "\n";
            echo "-----------------------------\n";
        }
    }

    public function totalGaji(): float
    {
        $total = 0.0;

        foreach ($this->daftarPegawai as $pegawai) {
            $total += $pegawai->hitungGaji();
        }

        return $total;
    }

    public function tampilkanLaporanGaji(): void
    {
        echo "\n====================================\n";
        echo "       LAPORAN GAJI SEKOLAH\n";
        echo "====================================\n";

        $this->tampilkanPegawai();

        echo "Jumlah Pegawai: " .
            $this->getJumlahPegawai() . "\n";

        echo "------------------------------------\n";

        echo "TOTAL GAJI SEKOLAH: Rp" .
            number_format(
                $this->totalGaji(),
                0,
                ',',
                '.'
            );

        echo "\n====================================\n";
    }
}