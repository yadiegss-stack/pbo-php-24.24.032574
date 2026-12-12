
<?php

class Produk {
    public $nama;
    public $harga;
    public $stok;

    // Constructor
    public function __construct($nama, $harga, $stok) {
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
    }

    // Method totalNilai()
    public function totalNilai() {
        return $this->harga * $this->stok;
    }
}

?>