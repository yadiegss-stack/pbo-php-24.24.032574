<?php

require_once __DIR__ . '/BangunDatar.php';

class Segitiga extends BangunDatar
{
    private float $alas;
    private float $tinggi;
    private float $sisiA;
    private float $sisiB;
    private float $sisiC;

    public function __construct(
        float $alas,
        float $tinggi,
        float $sisiA,
        float $sisiB,
        float $sisiC
    ) {
        $this->alas = $alas;
        $this->tinggi = $tinggi;
        $this->sisiA = $sisiA;
        $this->sisiB = $sisiB;
        $this->sisiC = $sisiC;
    }

    public function luas(): float
    {
        return 0.5 * $this->alas * $this->tinggi;
    }

    public function keliling(): float
    {
        return $this->sisiA + $this->sisiB + $this->sisiC;
    }
}
