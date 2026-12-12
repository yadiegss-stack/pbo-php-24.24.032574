
<?php

class Mahasiswa {
    public $nim;
    public $nama;
    public $prodi;
    public $ipk;

    // Constructor
    public function __construct($nim, $nama, $prodi, $ipk) {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->prodi = $prodi;
        $this->ipk = $ipk;
    }

    // Method info()
    public function info() {
        echo "NIM      : " . $this->nim . PHP_EOL;
        echo "Nama     : " . $this->nama . PHP_EOL;
        echo "Prodi    : " . $this->prodi . PHP_EOL;
        echo "IPK      : " . number_format($this->ipk, 2) . PHP_EOL;
    }

    // Method predikat()
    public function predikat() {
        if ($this->ipk >= 3.51) {
            return "Cumlaude";
        } elseif ($this->ipk >= 3.01) {
            return "Sangat Memuaskan";
        } else {
            return "Memuaskan";
        }
    }
}

?>