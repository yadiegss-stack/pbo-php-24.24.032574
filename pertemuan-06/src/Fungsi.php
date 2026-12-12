<?php

require_once __DIR__ . '/Notifikasi/Notifikasi.php';

/**
 * Mengirim pesan ke semua objek yang mengimplementasikan Notifikasi.
 *
 * @param Notifikasi[] $notifikasi
 * @return string[]
 */
function kirimSemua(array $notifikasi, string $pesan): array
{
    $hasil = [];

    foreach ($notifikasi as $item) {
        if (!$item instanceof Notifikasi) {
            throw new InvalidArgumentException(
                'Semua objek harus mengimplementasikan Notifikasi.'
            );
        }

        $hasil[] = $item->kirim($pesan);
    }

    return $hasil;
}
