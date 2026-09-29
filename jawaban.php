<?php
require_once("koneksi.php");

class Jawaban extends Koneksi
{
    public function __construct() 
    {
        parent::__construct();
    }

    public static function getJawaban($idsoal) {
        $conn = new Koneksi();

        $sql = "SELECT * FROM jawaban WHERE idsoal = ?";
        $stmt = $conn->mysqli->prepare($sql);
        $stmt->bind_param('i', $idsoal);
        $stmt->execute();
        $res = $stmt->get_result();
        $data = [];
        while ($row = $res->fetch_assoc()) {
            $data[] = ['idJawaban' => $row['idjawaban'], 'idsoal' => $row['idsoal'], 
            'jawaban' => $row['isi_jawaban'], 'benarkah' => $row['benarkah']];
        }
        return $data;
    }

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
