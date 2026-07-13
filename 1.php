<?php

// bahasa pemograman berbasis server-side scripting yang
// digunakan untuk pengembangan web dan dapat disisipkan ke dalam HTML
// PHP awalnya dibuat oleh Rasmus lerdorf pada tahun 1994. PHP adalah singkatan 

// echo ''; //string : admingmail.com
// echo ""//string

echo "Hello world";

// variabel: penampung data yang dapat
// berubah-ubah selama program berjalan

$variable ="ini adalah variable"; //string
echo "<br>";
$nama = "budi sudarsono"; //string
echo $nama; //output: budi sudarsono
echo "<br>";
echo $variable; //output:ini adalah variable

$namaDepan ="budi"; //string
$namaBelakang ="sudarsono"; //string
// concatination: penggabungan dua string atau
// lebih menjadi satu string
echo $namaDepan ." ". $namaBelakang;

$umur =25; //integer
$tinggi = 175.5; //float
echo "<br>";
echo "umur saya adalah" . $umur . "tahun";
echo "<br>";
echo "tinggi saya adalah" . $tinggi . "cm";