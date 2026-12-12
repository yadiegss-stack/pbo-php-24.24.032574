
<?php

abstract class Pegawai
{
    protected string $nama;

    public function __construct(string $nama)
    {
        $this->nama = $nama;
    }

    abstract public function hitungGaji(): float;

    final public function info(): string
    {
        return "Nama Pegawai: " . $this->nama .
            "\nGaji: Rp" . number_format(
                $this->hitungGaji(),
                0,
                ',',
                '.'
            );
    }
}