<?php

// Class induk (parent class)
class manusia {
    public $nama;
    public $umur;
    public $gender;

    public function bicara() {
        echo "Selamat Datang" . "<br>";
    }

    public function getInfo() {
        echo "Nama: " . $this->nama . "<br>";
        echo "Umur: " . $this->umur . "<br>";
        echo "Gender: " . $this->gender . "<br>";
    }
}

// Class turunan (subclass) dari class 'manusia'
class ayah extends manusia {
    public function pekerjaan() {
        echo "Pekerjaan: Pegawai Negeri Sipil" . "<br>";
    }
}

// Class turunan (subclass) dari class 'manusia'
class ibu extends manusia {
    public function pekerjaan() {
        echo "Pekerjaan: Ibu Rumah Tangga" . "<br>";
    }
}

// Class turunan (subclass) dari class 'manusia'
class anak extends manusia {
    public function pekerjaan() {
        echo "Pekerjaan: Pelajar" . "<br>";
    }
}

// ---
// Membuat objek dari class 'ayah'
$objekAyah = new ayah();
$objekAyah->nama = "Budi";
$objekAyah->gender = "Laki-Laki";
$objekAyah->umur = "45";

echo "<b>Info Ayah</b><br>";
$objekAyah->getInfo();
$objekAyah->pekerjaan();
echo "<br>";

// ---
// Membuat objek dari class 'ibu'
$objekIbu = new ibu();
$objekIbu->nama = "Dini";
$objekIbu->gender = "Perempuan";
$objekIbu->umur = "38";

echo "<b>Info Ibu</b><br>";
$objekIbu->getInfo();
$objekIbu->pekerjaan();
echo "<br>";

// ---
// Membuat objek dari class 'anak'
$objekAnak = new anak();
$objekAnak->nama = "Ardi";
$objekAnak->gender = "Laki-Laki";
$objekAnak->umur = "15";

echo "<b>Info Anak</b><br>";
$objekAnak->getInfo();
$objekAnak->pekerjaan();

?>