<?php
require_once("koneksi.php");
require_once("jawaban.php");

class Soal extends Koneksi
{
    public function __construct() 
    {
        parent::__construct();
    }

    public static function getSoal($halaman)
    {
        $conn = new Koneksi();
        
        $sql = "select * from soal where halaman_ke=? order by nomor";
        $stmt = $conn->mysqli->prepare($sql);
        $stmt-> bind_param('i', $halaman);
        $stmt->execute();
        $res = $stmt->get_result();
        $data=[];
        while($row = $res->fetch_assoc()) {
            $jawaban = Jawaban::getJawaban($row['idsoal']);
            $data[] = ['nomor' => $row['nomor'], 'pertanyaan' => $row['pertanyaan'], 
            'halaman_ke' => $row['halaman_ke'], 'jawaban' => $jawaban];
        }
        return $data;
    }

    public function getSemuaSoal() 
    {   
        $sql = "SELECT * FROM soal ORDER BY nomor";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->execute();
        $res = $stmt->get_result();
        $data = [];
        while ($row = $res->fetch_assoc()) 
        {
            $data[] = ['idsoal' => $row['idsoal'], 'nomor' => $row['nomor'], 
            'pertanyaan' => $row['pertanyaan']];
        }
        return $data;
    }
}
?>
