<?php

namespace App\Models;

use App\Traits\Timestampable;

class Buku
{
    use Timestampable;

    private string $judul;
    private string $penulis;

    public function __construct(string $judul, string $penulis)
    {
        $this->judul = $judul;
        $this->penulis = $penulis;
        $this->touch();
    }

    public function getJudul(): string
    {
        return $this->judul;
    }

    public function getInfo(): string
    {
        return "Judul Buku: {$this->judul}\n"
            . "Penulis: {$this->penulis}\n"
            . "Dibuat: {$this->getCreatedAt()}";
    }
}
