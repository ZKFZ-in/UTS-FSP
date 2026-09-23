<?php
// Class Jawaban
// Semua hal yang berhubungan dengan tabel "jawaban" ada di sini.

class Jawaban {
    private $mysqli;

    // Membuat koneksi ke database
    public function __construct() {
        $this->mysqli = new mysqli("localhost", "root", "", "fullstack");
        if ($this->mysqli->connect_errno) {
            die("Failed to connect to MySQL: " . $this->mysqli->connect_error);
        }
    }

    // Mengambil semua opsi jawaban dari satu soal, URUTANNYA DIACAK
    // Pengacakan dilakukan di PHP (shuffle), jadi tiap refresh urutannya berbeda
    // Return: array of row (idjawaban, idsoal, isi_jawaban, benarkah)
    public function getJawabanBySoal($idsoal) {
        $idsoal = intval($idsoal);
        $stmt = $this->mysqli->prepare("SELECT * FROM jawaban WHERE idsoal = ?");
        $stmt->bind_param('i', $idsoal);
        $stmt->execute();
        $res = $stmt->get_result();
        $hasil = array();
        while ($row = $res->fetch_assoc()) {
            $hasil[] = $row;
        }
        $stmt->close();
        shuffle($hasil);
        return $hasil;
    }

    // Mengambil satu jawaban berdasarkan idjawaban
    // Dipakai untuk menampilkan "Jawaban user" di halaman kesimpulan
    // Return: 1 row, atau null jika tidak ditemukan
    public function getJawabanById($idjawaban) {
        $idjawaban = intval($idjawaban);
        $stmt = $this->mysqli->prepare("SELECT * FROM jawaban WHERE idjawaban = ?");
        $stmt->bind_param('i', $idjawaban);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res->fetch_assoc();
        $stmt->close();
        return $row;
    }

    // Mengambil jawaban yang benar dari satu soal
    // Dipakai untuk menampilkan "Jawaban benar" di halaman kesimpulan
    // Return: 1 row, atau null jika tidak ditemukan
    public function getJawabanBenar($idsoal) {
        $idsoal = intval($idsoal);
        $stmt = $this->mysqli->prepare("SELECT * FROM jawaban WHERE idsoal = ? AND benarkah = 1");
        $stmt->bind_param('i', $idsoal);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res->fetch_assoc();
        $stmt->close();
        return $row;
    }

    // Mengecek apakah jawaban yang dipilih user benar
    // Return: true jika benar, false jika salah
    // (idjawaban harus benar-benar milik idsoal tersebut)
    public function cekJawaban($idsoal, $idjawaban) {
        $idsoal = intval($idsoal);
        $idjawaban = intval($idjawaban);
        $stmt = $this->mysqli->prepare("SELECT * FROM jawaban WHERE idjawaban = ? AND idsoal = ?");
        $stmt->bind_param('ii', $idjawaban, $idsoal);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res->fetch_assoc();
        $stmt->close();
        if ($row && $row['benarkah'] == 1) {
            return true;
        }
        return false;
    }

    // Menutup koneksi
    public function tutup() {
        $this->mysqli->close();
    }
}
?>
