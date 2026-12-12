
<?php

require_once 'Pegawai.php';

class Guru extends Pegawai
{
    private float $gajiPokok;
    private int $jamMengajar;
    private float $tarifPerJam;

    public function __construct(
        string $nama,
        float $gajiPokok,
        int $jamMengajar,
        float $tarifPerJam = 50000
    ) {
        parent::__construct($nama);

        $this->gajiPokok = $gajiPokok;
        $this->jamMengajar = $jamMengajar;
        $this->tarifPerJam = $tarifPerJam;
    }

    public function hitungGaji(): float
    {
        return $this->gajiPokok +
            ($this->jamMengajar * $this->tarifPerJam);
    }
}