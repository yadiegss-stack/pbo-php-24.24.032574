<?php

require_once __DIR__ . '/BangunDatar.php';

class PersegiPanjang extends BangunDatar
{
    private float $panjang;
    private float $lebar;

    public function __construct(float $panjang, float $lebar)
    {
        $this->panjang = $panjang;
        $this->lebar = $lebar;
    }

    public function luas(): float
    {
        return $this->panjang * $this->lebar;
    }

    public function keliling(): float
    {
        return 2 * ($this->panjang + $this->lebar);
    }
}
