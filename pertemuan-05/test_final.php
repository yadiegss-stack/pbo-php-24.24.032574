
<?php

require_once 'Pegawai.php';

class PegawaiPercobaan extends Pegawai
{
    public function hitungGaji(): float
    {
        return 3000000;
    }

    // Pengujian: method final tidak boleh di-override
    public function info(): string
    {
        return "Info pegawai percobaan";
    }
}