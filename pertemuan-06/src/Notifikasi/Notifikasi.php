<?php

interface Notifikasi
{
    public function kirim(string $pesan): string;
}
