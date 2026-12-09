<?php
/** Latihan 1 - Class dan Object: class Mahasiswa */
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
        echo "NIM: " . htmlspecialchars($this->nim) . " | "
           . "Nama: " . htmlspecialchars($this->nama) . " | "
           . "Program Studi: " . htmlspecialchars($this->programStudi) . "<br>";
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

$mhs1 = new Mahasiswa("2021310001", "Rina Marlina", "Teknik Informatika");
$mhs2 = new Mahasiswa("2021310002", "Budi Santoso", "Sistem Informasi");
$mhs3 = new Mahasiswa("2021310003", "Siti Aminah", "Teknik Informatika");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 1 - Class Mahasiswa</title>
<style>body{font-family:Arial,sans-serif;margin:24px} h3{margin-bottom:6px} .ket{color:#37474f;background:#eef5fa;padding:8px 12px;border-left:4px solid #145a86}</style></head>
<body>
<h2>Latihan 1 - Class dan Object (Mahasiswa)</h2>

<h3>Data awal tiga object</h3>
<?php $mhs1->tampilkanData(); $mhs2->tampilkanData(); $mhs3->tampilkanData(); ?>

<h3>Setelah $mhs2->ubahProgramStudi("Manajemen Informatika")</h3>
<?php $mhs2->ubahProgramStudi("Manajemen Informatika");
$mhs1->tampilkanData(); $mhs2->tampilkanData(); $mhs3->tampilkanData(); ?>

<p class="ket">Hanya object <b>$mhs2</b> yang berubah. <b>$mhs1</b> dan <b>$mhs3</b> tetap sama,
sehingga terbukti setiap object bersifat independen meski dibuat dari class yang sama.</p>
</body>
</html>
