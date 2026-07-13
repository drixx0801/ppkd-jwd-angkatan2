<?php

// if: logika percabangan yang digunakan untuk menentukan
// alur program berdasarkan kondisi tertentu.

$nama ="Reza";
if ($nama =="Reza") {
    echo "Nama saya adalah Reza";
} else {
    echo "Nama saya bukan Reza";
}

$nilai = 80;
if($nilai >=75){
    echo "<br>";
    echo "selamat, Anda lulus";
} else {
    echo "<br>";
    echo "Maaf, Anda tidak lulus";
}


$peserta = [
    [
        'nama' => 'Reza ibrahim',
        'umur' => 25,
        'tinggi'=> 100.2,
    ],
    [
        'nama' => 'budi',
        'umur' =>  35,
        'tinggi'=> 175.5,
    ],
    [
        'nama' => 'nando',
        'umur' => 25,
        'tinggi'=> 100.2,
    ],
    [
        'nama' => 'pandu',
        'umur' =>  35,
        'tinggi'=> 175.5,
    ],
    [
        'nama' => 'faiz',
        'umur' => 25,
        'tinggi'=> 100.2,
    ],
];
?>

// >: lebih besar
// <: lebih kecil
// >=: lebih besar atau sama dengan
// <=: lebih kecil atau sama dengan
// =:  sama dengan
// !=: tidak sama dengan

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BELAJAR PHP</title>
    
    <style>
        table{
            border-collapse: collapse;
            width: 100%;
        }

        th, td{
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
    </style>
</head>
<body>
    <h1>TABEL DATA PESERTA</h1>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Umur</th>
                <th>Tinggi</th>
                <th>keterangan</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($peserta as $index => $p): ?>
            <tr>
                <td><?= $index + 1 ?></td>
                <td><?= $p['nama']  ?></td>
                <td><?= $p['umur']  ?></td>
                <td><?= $p['tinggi']  ?></td>
                <td>
                    <?php if ($p['umur'] >= 17): ?>
                        Sudah memiliki KTP
                    <?php else: ?>
                        Belum memiliki KTP
                    <?php endif ?>
                    <?php ($p['umur'] >= 17) ? 'Sudah memiliki KTP' : 'Belum memiliki KTP' ?>
                </td>
            </tr>
        <?php endforeach; ?>
       
    </tbody>
    </table>
</body>
</html>