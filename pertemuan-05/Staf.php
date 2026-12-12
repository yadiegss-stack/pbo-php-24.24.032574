
<?php

require_once 'Pegawai.php';

class Staf extends Pegawai
{
    private float $gajiPokok;
    private float $tunjanganBagian;

    public function __construct(
        string $nama,
        float $gajiPokok,
        float $tunjanganBagian
    ) {
        parent::__construct($nama);

        $this->gajiPokok = $gajiPokok;
        $this->tunjanganBagian = $tunjanganBagian;
    }

    public function hitungGaji(): float
    {
        return $this->gajiPokok + $this->tunjanganBagian;
    }
}