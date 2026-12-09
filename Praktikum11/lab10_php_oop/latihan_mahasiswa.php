<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<hr>";
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

$mhs1 = new Mahasiswa("2026001", "Andi", "Teknik Informatika");
$mhs2 = new Mahasiswa("2026002", "Budi", "Manajemen");
$mhs3 = new Mahasiswa("2026003", "Citra", "Sistem Informasi");

$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();
