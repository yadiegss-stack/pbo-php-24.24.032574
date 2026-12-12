<?php

declare(strict_types=1);

namespace App\Models;

use App\Exceptions\SaldoTidakCukupException;

class Rekening
{
    private float $saldo;

    public function __construct(float $saldo)
    {
        if ($saldo < 0) {
            throw new SaldoTidakCukupException(
                'Saldo awal tidak boleh kurang dari 0.'
            );
        }

        $this->saldo = $saldo;
    }

    public function tarik(float $jumlah): void
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo) {
            throw new SaldoTidakCukupException(
                'Saldo tidak mencukupi atau jumlah penarikan tidak valid.'
            );
        }

        $this->saldo -= $jumlah;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }
}
