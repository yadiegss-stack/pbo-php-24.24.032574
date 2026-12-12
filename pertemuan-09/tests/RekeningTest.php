<?php

declare(strict_types=1);

namespace Tests;

use App\Exceptions\SaldoTidakCukupException;
use App\Models\Rekening;
use PHPUnit\Framework\TestCase;

class RekeningTest extends TestCase
{
    public function testSaldoAwalDapatDibaca(): void
    {
        $rekening = new Rekening(500000);

        $this->assertSame(500000.0, $rekening->getSaldo());
    }

    public function testPenarikanBerhasilMengurangiSaldo(): void
    {
        $rekening = new Rekening(500000);
        $rekening->tarik(100000);

        $this->assertSame(400000.0, $rekening->getSaldo());
    }

    public function testMenolakPenarikanMelebihiSaldo(): void
    {
        $this->expectException(SaldoTidakCukupException::class);

        $rekening = new Rekening(50000);
        $rekening->tarik(100000);
    }

    public function testMenolakJumlahPenarikanNol(): void
    {
        $this->expectException(SaldoTidakCukupException::class);

        $rekening = new Rekening(50000);
        $rekening->tarik(0);
    }
}
