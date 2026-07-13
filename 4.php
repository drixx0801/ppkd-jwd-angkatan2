<?php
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
            </tr>
        </thead>
        <tbody>
        <?php foreach ($peserta as $index => $p): ?>
            <tr>
                <td><?= $index + 1 ?></td>
                <td><?= $p['nama']  ?></td>
                <td><?= $p['umur']  ?></td>
                <td><?= $p['tinggi']  ?></td>
            </tr>
            <?php endforeach; ?>
       </tbody>
    </table>
</body>
</html>