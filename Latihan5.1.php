<?php

// Class induk (parent class)
class manusia {
    // Properti class manusia
    public $nama_saya;

    // Method pada class manusia untuk memberi nama
    public function beriNama($nama) {
        $this->nama_saya = $nama;
    }
}

// ---
// Class turunan (subclass) dari class manusia
// Kita menghubungkan class dengan syntax 'extends'
class teman extends manusia {
    // Properti class teman
    public $nama_teman;

    // Method pada class teman untuk memberi nama teman
    public function beriNamaTeman($teman) {
        $this->nama_teman = $teman;
    }
}

// ---
// Instansiasi (membuat objek) dari class 'teman'
$objectTeman = new teman();

// Method beriNama() adalah method pada class manusia (induk),
// tapi kita bisa mengaksesnya dari objek class 'teman' (turunan)
// karena sudah ada hubungan pewarisan (inheritance)
$objectTeman->beriNama("Dika");
$objectTeman->beriNamaTeman("Andra");

// ---
// Menampilkan isi properti
echo "Nama Saya : " . $objectTeman->nama_saya . "<br>";
echo "Nama Teman Saya : " . $objectTeman->nama_teman;

?>