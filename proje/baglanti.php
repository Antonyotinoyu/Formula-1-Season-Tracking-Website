<?php
$host = "localhost";
$kullanici = "root";
$sifre = "";
$veritabani = "formula1_sezon"; 

$baglanti = mysqli_connect($host, $kullanici, $sifre, $veritabani);

if (!$baglanti) {
    die("Baglanti hatasi: " . mysqli_connect_error());
}
?>
