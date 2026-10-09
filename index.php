<?php
session_start();
require_once("koneksi.php");
require_once("soal.php");
require_once("jawaban.php");

if (isset($_POST['jawaban'])) 
{
    foreach ($_POST['jawaban'] as $idSoal => $idJwb) 
    {
        $_SESSION['jawaban'][$idSoal] = $idJwb;
    }
}

$soal = new Soal();
$jawaban = new Jawaban();

if(isset($_GET['halaman'])) 
{
    $halaman = $_GET['halaman'];
} else 
{
    $halaman = 1;
}

$daftarSoal = $soal->getSoal($halaman);

if(isset($_POST['aksi']))
{
    if($_POST['aksi'] == 'next') 
    {
        $halaman++;
        $daftarSoal = $soal->getSoal($halaman);
        if($daftarSoal)
        {
            header("Location: index.php?halaman=$halaman");
        }
        else
        {
            header("Location: kesimpulan.php");
        }
    } 
    else if($_POST['aksi'] == 'previous') 
    {
        if($halaman < 2)
        {
            header("Location: index.php?halaman=1");
        }
        else
        {
            $halaman--;
            header("Location: index.php?halaman=$halaman"); 
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Halaman <?=$halaman?></h1>
        <form method="post" >
            <?php foreach($daftarSoal as $soalTampil): 
                $nomor = $soalTampil['nomor'];?> 
                <p><?=$nomor?>. <?=$soalTampil['pertanyaan']?></p>
                <div class="pilihan_ganda">
                    <?php foreach($soalTampil['jawaban'] as $jawabanTampil): 
                        if(isset($_SESSION['jawaban'][$nomor]) && $_SESSION['jawaban'][$nomor] == $jawabanTampil['idJawaban']) 
                        {
                            $checked = "checked";
                        } 
                        else 
                        {
                            $checked = "";
                        }
                    ?>
                        <div class="pilihan">
                            <input type="radio" name="jawaban[<?=$nomor?>]" value="<?=$jawabanTampil['idJawaban']?>" <?=$checked?>>
                            <label><?=$jawabanTampil['jawaban']?></label>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach?>
            <?php  if($halaman > 1): ?>
                <button type="submit" name=  "aksi" value="previous">Previous</button>
            <?php endif;?>
            <button type="submit" name = "aksi" value="next">Next</button>
        </form>
    </div>
</body>
</html>