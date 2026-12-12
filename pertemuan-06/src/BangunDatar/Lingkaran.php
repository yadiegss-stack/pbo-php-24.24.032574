<?php

require_once __DIR__ . '/BangunDatar.php';

class Lingkaran extends BangunDatar
{
    private float $jariJari;

    public function __construct(float $jariJari)
    {
        $this->jariJari = $jariJari;
    }

    public function luas(): float
    {
        return pi() * ($this->jariJari ** 2);
    }

    public function keliling(): float
    {
        return 2 * pi() * $this->jariJari;
    }
}
