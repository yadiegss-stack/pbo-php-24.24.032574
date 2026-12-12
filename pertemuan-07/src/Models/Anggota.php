<?php

namespace App\Models;

use App\Traits\Timestampable;

class Anggota
{
    use Timestampable;

    private string $nama;
    private string $nomorAnggota;

    public function __construct(string $nama, string $nomorAnggota)
    {
        $this->nama = $nama;
        $this->nomorAnggota = $nomorAnggota;
        $this->touch();
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getInfo(): string
    {
        return "Nama: {$this->nama}\n"
            . "Nomor Anggota: {$this->nomorAnggota}\n"
            . "Dibuat: {$this->getCreatedAt()}";
    }
}
