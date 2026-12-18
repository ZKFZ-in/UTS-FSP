<?php
session_start();
$halaman = 1;
if (isset($_SESSION['halaman'])) {
    $halaman = (int)$_SESSION['halaman'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/4.0.0/jquery.min.js"></script>
</head>
<body>
    <div class="container">
        <h1 id="judul-halaman">Soal</h1>
        <div id="area-soal"></div>
    </div>
</body>
    <script>
        var halaman = <?= $halaman ?>;

        function kirim(aksi) {
            var jawaban = {};
            var terpilih = $('#area-soal input[type=radio]:checked');

            for(var i = 0; i < terpilih.length; i++) {
                var nomor = $(terpilih[i]).attr('data-nomor');
                var idJawaban = $(terpilih[i]).val();
                jawaban[nomor] = idJawaban;
            }

            $.post('ajax_soal.php', {aksi: aksi, halaman: halaman, jawaban: jawaban})
            .done(function(data) {
                var hasil = JSON.parse(data);
                if (hasil.status == 'selesai') {
                    window.location = 'kesimpulan.php';
                } else {
                    halaman = hasil.halaman;
                    $('#judul-halaman').text('Halaman ' + halaman);
                    $('#area-soal').html(hasil.html);
                }
            });
        }

        $(document).ready(function() {
            kirim('load');
        });

        $('body').on('click', '.btn-nav', function() {
            kirim($(this).attr('data-aksi'));
        });
    </script>
</html>