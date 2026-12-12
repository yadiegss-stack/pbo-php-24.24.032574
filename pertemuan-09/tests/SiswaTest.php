<?php

declare(strict_types=1);

namespace Tests;

use App\Exceptions\NilaiTidakValidException;
use App\Models\Siswa;
use PHPUnit\Framework\TestCase;

class SiswaTest extends TestCase
{
    public function testMenerimaNilaiValid(): void
    {
        $siswa = new Siswa();
        $siswa->setNilai(90);

        $this->assertSame(90, $siswa->getNilai());
    }

    public function testMenerimaNilaiBatasMinimum(): void
    {
        $siswa = new Siswa();
        $siswa->setNilai(0);

        $this->assertSame(0, $siswa->getNilai());
    }

    public function testMenolakNilaiDiAtasSeratus(): void
    {
        $this->expectException(NilaiTidakValidException::class);

        $siswa = new Siswa();
        $siswa->setNilai(150);
    }

    public function testMenolakNilaiDiBawahNol(): void
    {
        $this->expectException(NilaiTidakValidException::class);

        $siswa = new Siswa();
        $siswa->setNilai(-1);
    }
}
