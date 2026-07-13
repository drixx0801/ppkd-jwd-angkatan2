<!--
    Array : tipe data yang bisa menampung




 <?php
 
$buah = array("apel", "jeruk", "mangga", "pisang");
$buah = ["apel", "jeruk", "mangga", "pisang"];
// index dimulai dari 0, 1, 2, 3
echo $buah[1];
echo $buah[2];

//tidak pakai array
// $buah1 ="apel";
// $buah2 = "jeruk";

//array assosiative
//menggunakan string/kalimat sebagai index
$siswa =[
    "nama" => "Budi sudarsono",
    "umur" => 25,
    "tinggi" => 175.5,
    "alamat" => "Jl.Raya No.123"
];

echo "Nama siswa: ". $siswa['nama'];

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
];

echo "Nama sisawa: " . $siswa['nama'];
echo "<br>";
echo "peserta 1:" . $peserta[0]['nama'];
echo "<br>";
echo "peserta 2:" . $peserta[1]['nama'];

foreach($peserta as $index => $value){
    echo "<br>";
    echo "peserta ke-" .($index + 1) . " : " . $value['nama'];
}