<?php

class Mahasiswa {

    // Property
    public $nama;
    public $nim;
    public $jurusan;

    // Constructor (untuk mengisi data saat object dibuat)
    public function __construct($nama, $nim, $jurusan) {
        $this->nama = $nama;
        $this->nim = $nim;
        $this->jurusan = $jurusan;
    }

    // Method tampil data
    public function tampildata() {
        echo "Nama : " . $this->nama . "<br>";
        echo "NIM : " . $this->nim . "<br>";
        echo "Jurusan : " . $this->jurusan . "<br>";
    }
}

// Membuat 1 object
$mhs1 = new Mahasiswa("Andi", "12345", "Teknik Informatika");

// Menampilkan data
$mhs1->tampildata();

?>