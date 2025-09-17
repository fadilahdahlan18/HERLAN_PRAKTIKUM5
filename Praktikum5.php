<?php
// Class induk
class Employee {
    var $nama, $lamaKerja, $gaji;

    function __construct($nama, $lamaKerja, $gaji) {
        $this->nama = $nama;
        $this->lamaKerja = $lamaKerja;
        $this->gaji = $gaji;
    }
}

// Programmer
class Programmer extends Employee {
    function hitungGaji() {
        if ($this->lamaKerja < 1) return $this->gaji;
        elseif ($this->lamaKerja <= 10) return $this->gaji + (0.01 * $this->lamaKerja * $this->gaji);
        else return $this->gaji + (0.02 * $this->lamaKerja * $this->gaji);
    }
}

// Direktur
class Direktur extends Employee {
    function hitungGaji() {
        return $this->gaji + (0.5 * $this->lamaKerja * $this->gaji) + (0.1 * $this->lamaKerja * $this->gaji);
    }
}

// Pegawai Mingguan
class PegawaiMingguan extends Employee {
    var $harga, $stok, $terjual;

    function __construct($nama, $lamaKerja, $gaji, $harga, $stok, $terjual) {
        parent::__construct($nama, $lamaKerja, $gaji);
        $this->harga = $harga; $this->stok = $stok; $this->terjual = $terjual;
    }

    function hitungGaji() {
        $persen = ($this->terjual / $this->stok) * 100;
        if ($persen > 70) return $this->gaji + ($this->terjual * $this->harga * 0.1);
        else return $this->gaji + ($this->terjual * $this->harga * 0.03);
    }
}

 echo "<h1> Tugas Prkatikum 5 </h1>";
// ====== PEMANGGILAN ======
$p = new Programmer("Budi", 12, 5000000);
echo "Gaji Programmer: Rp " . $p->hitungGaji() . "<br>";

$d = new Direktur("Andi", 5, 10000000);
echo "Gaji Direktur: Rp " . $d->hitungGaji() . "<br>";

$w = new PegawaiMingguan("Siti", 2, 2000000, 10000, 100, 80);
echo "Gaji Pegawai Mingguan: Rp " . $w->hitungGaji() . "<br>";
?>