<!-- looping di php -->

<?php

for ($i = 0; $i < 10; $i++) {
    echo "perulangan ke-$i <br>"; // perulangan for
}

$j = 1;
while ($j <=10) {
    echo "perulangan ke-$j <br>"; //perulangan while
    $j++;
}


$k = 1;
do {
    echo "perulangan ke-$k <br>"; // perulangan do while
    $k++;
}while ($k <= 10);


// tip data array
$buah = array("Apel", "Mangga", "Jeruk");
//O, 1,2
$buah[] = "pisang"; // menambahkan data array
foreach ($buah as $key => $item) {
    echo "Index: $key, Nilai: $item <br>";
}
