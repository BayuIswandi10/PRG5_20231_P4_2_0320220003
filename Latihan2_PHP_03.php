<?php
#inisiasi dan inisialisasi variabel
define("fix_nilai", 10);
$a = constant("fix_nilai");
$b = 5.0;
$c = $a + "5";
$d = $b + (10 * 5);
$e = $d - $c;

#Tampilkan data dengan perintah echo
echo "Variabel a: ($a) <br>";
echo "Variabel b: ($b) <br>";
echo "Variabel c: ($c) <br>";
echo "Variabel d: ($d) <br>";
echo "Variabel e: ($e) <br>"; 

#Menentukan tipe data
echo "Variabel a:" . gettype($a) . "<br>";
echo "Variabel b:" . gettype($b) . "<br>";
echo "Variabel c:" . gettype($c) . "<br>";
echo "Variabel d:" . gettype($d) . "<br>";
echo "Variabel e:" . gettype($e) . "<br>";
?>
