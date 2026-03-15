<?php

$nama = isset($_POST['nama']) ? $_POST['nama'] : "";
$matrik = isset($_POST['matrik']) ? $_POST['matrik'] : "";
$umur = isset($_POST['umur']) ? $_POST['umur'] : "";
$tarikh = isset($_POST['tarikh']) ? $_POST['tarikh'] : "";
$program = isset($_POST['program']) ? $_POST['program'] : "";
$jenis = isset($_POST['jenis']) ? $_POST['jenis'] : "";
$alasan = isset($_POST['alasan']) ? $_POST['alasan'] : "";

$error = "";

if (empty($nama)) {
    $error .= "Nama tidak boleh kosong.<br>";
}

if (empty($matrik)) {
    $error .= "Nombor matrik tidak boleh kosong.<br>";
}

if (empty($umur)) {
    $error .= "Umur tidak boleh kosong.<br>";
}

if (empty($tarikh)) {
    $error .= "Tarikh permohonan tidak boleh kosong.<br>";
}

if (empty($program)) {
    $error .= "Program pengajian tidak boleh kosong.<br>";
}

if (empty($jenis)) {
    $error .= "Jenis komputer mesti dipilih.<br>";
}

if (empty($alasan)) {
    $error .= "Alasan permohonan tidak boleh kosong.<br>";
} else if (strlen($alasan) < 25) {
    $error .= "Alasan permohonan mesti sekurang-kurangnya 25 aksara.<br>";
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Keputusan Permohonan</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h2 class="title">Keputusan Permohonan</h2>

        <?php

        if ($error != "") {

            echo "<div class='errorBox'>$error</div>";

        } else {

            echo "<div class='successBox'>";

            echo "Permohonan berjaya dihantar.<br><br>";

            echo "Nama: $nama <br>";
            echo "No Matrik: $matrik <br>";
            echo "Umur: $umur <br>";
            echo "Tarikh: $tarikh <br>";
            echo "Program: $program <br>";
            echo "Jenis Laptop: $jenis <br>";
            echo "Alasan: $alasan <br>";

            echo "</div>";

        }

        ?>

        <br>

        <a href="apply.php" class="backLink">Kembali ke Borang Permohonan</a>

    </div>

</body>

</html>