<?php
 $nilai1 = 10;
 $nilai2 = 20;

//  +-*/%
$penjumlahan = $nilai1 + $nilai2;
echo "Hasil Penjumlahan :" . $penjumlahan . "<br>";
$pengurangan = $nilai1 - $nilai2;
echo "Hasil Pengurangan :" . $pengurangan . "<br>";
$perkalian = $nilai1 * $nilai2;
echo "Hasil Perkalian :" . $perkalian . "<br>";
$pembagian = $nilai1 / $nilai2;
echo "Hasil Pembagian :" . $pembagian . "<br>";
$sisa = $nilai2 % $nilai1;
echo "Hasil Sisa :" . $sisa . '<br><br>';

$profile = [
    "nama" => "rosel",
    "kelas" => "XI",
    "umur" => 17
];

echo "Nama :" . $profile["nama"] . "<br>";
echo "Kelas :" . $profile["kelas"] . "<br>";
echo "Umur :" . $profile["umur"] . "<br>";