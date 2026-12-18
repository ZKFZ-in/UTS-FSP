<?php
session_start();
require_once("soal.php");
require_once("jawaban.php");

$halaman = (int)$_POST['halaman'];
$aksi = $_POST['aksi'];

if(isset($_POST['jawaban'])) {
    foreach($_POST['jawaban'] as $nomor => $idJawaban) {
        $_SESSION['jawaban'][$nomor] = $idJawaban;
    }
}

if ($aksi == 'next') {
    $halaman++;
} else if ($aksi == 'previous') {
    $halaman--;
}
if ($halaman < 1) {
    $halaman = 1;
}

$daftarSoal = Soal::getSoal($halaman);

if (count($daftarSoal) == 0) {
    if ($aksi == 'load') {            
        $halaman = 1;
        $daftarSoal = Soal::getSoal($halaman);
    } else {                         
        echo json_encode(['status' => 'selesai']);
        exit;
    }
}
$_SESSION['halaman'] = $halaman;

$html = "";
foreach ($daftarSoal as $s) {
    $nomor = $s['nomor'];
    $acak  = $s['jawaban'];

    $html .= "<div class='kolom'><div class='card'>";
    $html .= "<p>".$nomor.". ".$s['pertanyaan']."</p>";
    foreach ($acak as $j) {
        $checked = "";
        if (isset($_SESSION['jawaban'][$nomor]) && $_SESSION['jawaban'][$nomor] == $j['idJawaban']) {
            $checked = "checked";
        }
        $html .= "<label><input type='radio' name='soal".$nomor."' data-nomor='".$nomor."' value='".$j['idJawaban']."' ".$checked."> ".$j['jawaban']."</label><br>";
    }
    $html .= "</div></div>";
}

$html .= "<div class='clear'></div><div class='nav'>";
if ($halaman > 1) {
    $html .= "<button type='button' class='btn-nav' data-aksi='previous'>Previous</button> ";
}
$html .= "<button type='button' class='btn-nav' data-aksi='next'>Next</button></div>";

echo json_encode(['status' => 'ok', 'halaman' => $halaman, 'html' => $html]);
?>