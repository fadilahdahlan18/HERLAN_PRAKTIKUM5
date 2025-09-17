<?php

// Class untuk mencontohkan Overloading
class perpustakaan {
    // Properti
    public $nomor;
    public $nama;

    // Meniru Method Overloading dengan parameter opsional
    public function inputData($nomor = null, $nama = null) {
        if ($nomor !== null && $nama !== null) {
            // Jika kedua parameter diisi
            $this->nomor = $nomor;
            $this->nama = $nama;
            echo "Data Perpustakaan diisi dengan Nomor: " . $this->nomor . " dan Nama: " . $this->nama . "<br>";
        } elseif ($nomor !== null) {
            // Jika hanya parameter 'nomor' diisi (tipe int)
            $this->nomor = $nomor;
            echo "Data Perpustakaan diisi hanya dengan Nomor: " . $this->nomor . "<br>";
        } elseif ($nama !== null) {
            // Jika hanya parameter 'nama' diisi (tipe string)
            $this->nama = $nama;
            echo "Data Perpustakaan diisi hanya dengan Nama: " . $this->nama . "<br>";
        } else {
            // Jika tidak ada parameter yang diisi
            echo "Data Perpustakaan diinisialisasi tanpa argumen.<br>";
        }
    }
}

// --- Main Program ---
echo "<h2>Gambar 2: Overloading</h2>";

$buku = new perpustakaan();
$buku->inputData(); // Memanggil inputData() tanpa argumen
$buku->inputData(123); // Memanggil inputData() dengan 1 argumen (int)
$buku->inputData(null, "Dasar-Dasar OOP"); // Memanggil inputData() dengan 1 argumen (string)
$buku->inputData(456, "Kisah Para Programmer"); // Memanggil inputData() dengan 2 argumen

?>