<?php

// Class Induk (Parent Class)
// Class ini adalah class abstrak karena metode-metodenya harus di-override
// oleh setiap class turunannya.
abstract class BangunDatar {
    // Properti luas dan keliling
    public $luas;
    public $keliling;

    // Method abstrak untuk menghitung luas, harus diimplementasikan di class turunan
    abstract public function hitungLuas();

    // Method abstrak untuk menghitung keliling, harus diimplementasikan di class turunan
    abstract public function hitungKeliling();
}

// ---
// Class Turunan (Subclass) untuk Persegi
class Persegi extends BangunDatar {
    public $sisi;

    public function __construct($sisi) {
        $this->sisi = $sisi;
    }

    public function hitungLuas() {
        return $this->luas = $this->sisi * $this->sisi;
    }

    public function hitungKeliling() {
        return $this->keliling = 4 * $this->sisi;
    }
}

// ---
// Class Turunan untuk Lingkaran
class Lingkaran extends BangunDatar {
    public $r; // jari-jari

    public function __construct($r) {
        $this->r = $r;
    }

    public function hitungLuas() {
        return $this->luas = M_PI * $this->r * $this->r;
    }

    public function hitungKeliling() {
        return $this->keliling = 2 * M_PI * $this->r;
    }
}

// ---
// Class Turunan untuk Persegi Panjang
class PersegiPanjang extends BangunDatar {
    public $panjang;
    public $lebar;

    public function __construct($panjang, $lebar) {
        $this->panjang = $panjang;
        $this->lebar = $lebar;
    }

    public function hitungLuas() {
        return $this->luas = $this->panjang * $this->lebar;
    }

    public function hitungKeliling() {
        return $this->keliling = 2 * ($this->panjang + $this->lebar);
    }
}

// ---
// Class Turunan untuk Segitiga
class Segitiga extends BangunDatar {
    public $alas;
    public $tinggi;

    public function __construct($alas, $tinggi) {
        $this->alas = $alas;
        $this->tinggi = $tinggi;
    }

    public function hitungLuas() {
        return $this->luas = 0.5 * $this->alas * $this->tinggi;
    }

    public function hitungKeliling() {
        // Asumsi segitiga siku-siku
        $sisi_miring = sqrt(($this->alas * $this->alas) + ($this->tinggi * $this->tinggi));
        return $this->keliling = $this->alas + $this->tinggi + $sisi_miring;
    }
}

// ---
// Bagian Main (Main Program)
echo "<h3>Perhitungan Bangun Datar</h3>";

// Membuat objek Persegi
$persegi = new Persegi(10);
echo "<b>Persegi:</b><br>";
echo "Sisi: 10<br>";
echo "Luas: " . $persegi->hitungLuas() . "<br>";
echo "Keliling: " . $persegi->hitungKeliling() . "<br>";

echo "<hr>";

// Membuat objek Lingkaran
$lingkaran = new Lingkaran(7);
echo "<b>Lingkaran:</b><br>";
echo "Jari-jari: 7<br>";
echo "Luas: " . round($lingkaran->hitungLuas(), 2) . "<br>";
echo "Keliling: " . round($lingkaran->hitungKeliling(), 2) . "<br>";

echo "<hr>";

// Membuat objek Persegi Panjang
$persegiPanjang = new PersegiPanjang(12, 8);
echo "<b>Persegi Panjang:</b><br>";
echo "Panjang: 12, Lebar: 8<br>";
echo "Luas: " . $persegiPanjang->hitungLuas() . "<br>";
echo "Keliling: " . $persegiPanjang->hitungKeliling() . "<br>";

echo "<hr>";

// Membuat objek Segitiga
$segitiga = new Segitiga(6, 8);
echo "<b>Segitiga (Siku-siku):</b><br>";
echo "Alas: 6, Tinggi: 8<br>";
echo "Luas: " . $segitiga->hitungLuas() . "<br>";
echo "Keliling: " . round($segitiga->hitungKeliling(), 2) . "<br>";
?>