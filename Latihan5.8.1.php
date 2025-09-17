<?php

// Class Induk (Superclass)
class pegawai {
    // Properti
    public $npp;
    public $nama;
    private $gaji;
    private $tunjangan;

    // Method
    public function bekerja() {
        return "Pegawai sedang bekerja.";
    }

    public function getGaji() {
        return $this->gaji;
    }

    public function setGaji($gaji) {
        $this->gaji = $gaji;
    }
    
    public function getTunjangan() {
        return $this->tunjangan;
    }

    public function setTunjangan($tunjangan) {
        $this->tunjangan = $tunjangan;
    }
}

// Class Turunan (Subclass)
class kepaladepartemen extends pegawai {
    // Properti tambahan
    public $departemen;

    // Method Overriding
    // Method bekerja() ini akan menggantikan method bekerja() dari class pegawai
    public function bekerja() {
        return "Kepala departemen sedang memimpin tim di departemen " . $this->departemen . ".";
    }
}

// --- Main Program ---
echo "<h2>Gambar 1: Overriding</h2>";

$pegawaiBiasa = new pegawai();
$pegawaiBiasa->nama = "Budi";
echo $pegawaiBiasa->nama . ": " . $pegawaiBiasa->bekerja() . "<br>";

$kepala = new kepaladepartemen();
$kepala->nama = "Andi";
$kepala->departemen = "Keuangan";
echo $kepala->nama . ": " . $kepala->bekerja() . "<br>";

?>