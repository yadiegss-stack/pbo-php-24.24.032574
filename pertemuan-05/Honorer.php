
<?php

require_once 'Pegawai.php';

class Honorer extends Pegawai
{
    private float $tarifPerJam;
    private int $jamKerja;

    public function __construct(
        string $nama,
        float $tarifPerJam,
        int $jamKerja
    ) {
        parent::__construct($nama);

        $this->tarifPerJam = $tarifPerJam;
        $this->jamKerja = $jamKerja;
    }

    public function hitungGaji(): float
    {
        return $this->tarifPerJam * $this->jamKerja;
    }
}