<?php
$buah = array ("apel","mangga","jeruk","pisang","anggur");

echo "<h2>1. Daftar buah (Array)</h2>";
echo"<ul>";
foreach($buah as $namaBuah) {
    echo "<li>".$namaBuah."</li>";
    echo"<br>";

}
echo"</ul>";

$teks = "<h2>Tugas Dua informasi variabel</h2>";
echo $teks;

echo"<ul>";

// variabel string (nama)
$nama = "nama : Dian Marsela";
echo $nama;
echo"<br>";

// variabel integer (umur)
$umur =" Umur: 17";
echo $umur. "tahun";
echo"<br>";

// variabel float (Tinggi Badan)
$Tinggi_Badan = "Tinggi :150";
echo $Tinggi_Badan. "cm";
echo"<br>";

// variabel Boolean (sarapan)
$Sudah_Sarapan ="Sarapan:True ";
echo $Sudah_Sarapan;
echo"<br>";
echo"</ul>";

// Array(Hobi)
$Hobi = array("Membaca", "Memasak","Tidur");
echo "<h4> Hobi </h4>";

foreach($Hobi as $Hobi){
    echo "<li>".$Hobi."</li>";
    echo "<br>";
}
?>