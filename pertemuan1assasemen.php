<?php
class Mahasiswa {
    public $nama;
    public $nim;
    public $jurusan;

    public function tampilkanData() {
        echo "Nama: $this->nama <br>";
        echo "NIM: $this->nim <br>";
        echo "Jurusan: $this->jurusan <br>";
    }
}

$mhs1 = new Mahasiswa();
$mhs1->nama = "Budi";
$mhs1->nim = "20250123";
$mhs1->jurusan = "RPL";

$mhs1->tampilkanData();
?>
