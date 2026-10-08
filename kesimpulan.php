<?php 
session_start();
require_once("koneksi.php");
require_once("soal.php");
require_once("jawaban.php");

if (isset($_POST['jawaban'])) 
{
    foreach ($_POST['jawaban'] as $idSoal => $idJawaban) 
    {
        $_SESSION['jawaban'][$idSoal] = $idJawaban;
    }
}

if(isset($_POST['cobaUlang']))
{
    unset($_SESSION['jawaban']);
    header("Location: index.php?halaman=1");
}

$nilaiSkor = 0;
$semuaSoal = new Soal();
$semuaSoal = $semuaSoal->getSemuaSoal();
$jawaban = new Jawaban();
$hasilJawaban = [];

if($semuaSoal)
{
    foreach($semuaSoal as $soal)
    {
        $idSoal = $soal['idsoal'];
        $nomer = $soal['nomor'];
        $pertanyaan = $soal['pertanyaan'];

        $isiJawabanUser = "";
        $isiJawabanBenar = "";
        $jawabanBenar = "";
        $apakahJawabanBenar = False;
        
        if(isset($_SESSION['jawaban'][$nomer]))
        {
            $idJawabanUser = $_SESSION['jawaban'][$nomer];
            $jawabanUser = $jawaban->getJawabanById($idJawabanUser);
            $isiJawabanUser = $jawabanUser['isi_jawaban'];

            if($jawabanUser['benarkah'] == 1)
            {
                $nilaiSkor +=10;
                $apakahJawabanBenar = True;
            }
            else
            {
                $jawabanBenar = $jawaban -> getJawabanBenar($idSoal);
                $isiJawabanBenar = $jawabanBenar['isi_jawaban'];
                $apakahJawabanBenar = FALSE;
            }
        }
        else
        {
            $jawabanBenar = $jawaban -> getJawabanBenar($idSoal);
            $isiJawabanBenar = $jawabanBenar['isi_jawaban'];
            $apakahJawabanBenar = FALSE;
        }
        $hasilJawaban[$nomer] = [
            'pertanyaan' => $pertanyaan,
            'isiJawabanUser' => $isiJawabanUser,
            'apakahJawabanBenar' => $apakahJawabanBenar,
            'isiJawabanBenar' => $isiJawabanBenar
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kesimpulan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Kesimpulan</h1>
        <h5>Menampilkan semual soal, dan jawaban user beserta skor akhirnya</h5>
        <h5>Anggap saja satu nomor bernilai 10</h5>
        <p>-----------------------------</P>
        <?php foreach($hasilJawaban as $nomer => $jwban):?>
            <p><?=$nomer?>. <?=$jwban['pertanyaan']?>
            <br> Jawaban User: <?=$jwban['isiJawabanUser']?> 
            <?php if($jwban['apakahJawabanBenar'] == True): ?>
                (benar)
                <br> Jawaban Benar:
            <?php else: ?>
                (salah) 
                <br> Jawaban Benar: <?= $jwban['isiJawabanBenar']?>
            <?php endif ?>
            </p>
        <?php endforeach ?>
        <p>Total Skor: <?=$nilaiSkor?></p>
        <form method = "post">
            <button type=submit name = cobaUlang value = tryAgain> Coba Ulang</button>
        </form>
    </div>
</body>
</html>