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

        $sql = "SELECT * FROM jawaban WHERE idsoal = ? order by rand()";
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
        $sql ="SELECT * FROM jawaban WHERE idjawaban = ?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param('i', $idjawaban);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res->fetch_assoc();
        $stmt->close();
        return $row;
    }

    public function getJawabanBenar($idsoal) {
        $sql = "SELECT * FROM jawaban WHERE idsoal = ? AND benarkah = 1";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param('i', $idsoal);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res->fetch_assoc();
        $stmt->close();
        return $row;
    }

    public function cekJawaban($idsoal, $idjawaban) {
        $sql = "SELECT * FROM jawaban WHERE idjawaban = ? AND idsoal = ?";
        $stmt = $this->mysqli->prepare($sql);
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
}
?>
