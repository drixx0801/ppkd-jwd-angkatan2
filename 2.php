<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>belajar php</title>
</head>
<body>
    <h1>belajar PhP</h1>
    <?php
    $namaDepan = "budi";
    $namaBelakang = "sudarsono";
    $umur = 25;
    $tinggi = 175.5;

    echo "<p>Nama Depan :". $namaDepan . "</p>";

    ?>
    <p>Nama Depan : <?php echo $namaDepan ?></p>
    <p>Nama Belakang : <?php echo $namaBelakang ?></p>
    <p>Umur : <?php echo $umur ?></p>
    <p>Tinggi :<?php echo $tinggi ?></p>
</body>
</html>