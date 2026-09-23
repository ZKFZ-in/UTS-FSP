<?php
// Class Soal
// Semua hal yang berhubungan dengan tabel "soal" ada di sini.
// Halaman soal dan halaman kesimpulan tidak boleh berisi perintah SQL.

class Soal {
    private $mysqli;

    // Membuat koneksi ke database
    public function __construct() {
        $this->mysqli = new mysqli("localhost", "root", "", "fullstack");
        if ($this->mysqli->connect_errno) {
            die("Failed to connect to MySQL: " . $this->mysqli->connect_error);
        }
    }

    // Mengambil semua soal pada halaman tertentu (urut sesuai nomor)
    // Return: array of row (idsoal, nomor, pertanyaan, halaman_ke)
    public function getSoalPerHalaman($halaman) {
        $halaman = intval($halaman); // validasi tipe data
        $stmt = $this->mysqli->prepare("SELECT * FROM soal WHERE halaman_ke = ? ORDER BY nomor");
        $stmt->bind_param('i', $halaman);
        $stmt->execute();
        $res = $stmt->get_result();
        $hasil = array();
        while ($row = $res->fetch_assoc()) {
            $hasil[] = $row;
        }
        $stmt->close();
        return $hasil;
    }

    // Mengambil satu soal berdasarkan idsoal
    // Return: 1 row, atau null jika tidak ditemukan
    public function getSoalById($idsoal) {
        $idsoal = intval($idsoal);
        $stmt = $this->mysqli->prepare("SELECT * FROM soal WHERE idsoal = ?");
        $stmt->bind_param('i', $idsoal);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res->fetch_assoc();
        $stmt->close();
        return $row;
    }

    // Mengambil seluruh soal (urut sesuai nomor), dipakai di halaman kesimpulan
    public function getSemuaSoal() {
        $stmt = $this->mysqli->prepare("SELECT * FROM soal ORDER BY nomor");
        $stmt->execute();
        $res = $stmt->get_result();
        $hasil = array();
        while ($row = $res->fetch_assoc()) {
            $hasil[] = $row;
        }
        $stmt->close();
        return $hasil;
    }

    // Mencari nomor halaman terbesar pada kolom halaman_ke
    // (dipakai untuk tahu apakah sekarang sudah di halaman terakhir)
    public function getJumlahHalaman() {
        $stmt = $this->mysqli->prepare("SELECT * FROM soal");
        $stmt->execute();
        $res = $stmt->get_result();
        $maks = 0;
        while ($row = $res->fetch_assoc()) {
            if ($row['halaman_ke'] > $maks) {
                $maks = $row['halaman_ke'];
            }
        }
        $stmt->close();
        return $maks;
    }

    // Menutup koneksi
    public function tutup() {
        $this->mysqli->close();
    }
}
?>
