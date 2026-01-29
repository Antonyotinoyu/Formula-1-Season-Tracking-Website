<?php 
include "navbar.php"; 
include "baglanti.php";
?>
<link rel="stylesheet" href="style.css">

<?php
$durum_mesaj = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $ad_soyad = $_POST["ad_soyad"] ?? "";
    $email = $_POST["email"] ?? "";
    $sifre = $_POST["sifre"] ?? "";

    if ($ad_soyad != "" && $email != "" && $sifre != "") {

        $sifre_sifreli = password_hash($sifre, PASSWORD_DEFAULT);

        $sql = "INSERT INTO uyeler (ad_soyad, email, sifre) 
                VALUES ('$ad_soyad', '$email', '$sifre_sifreli')";

        if (mysqli_query($baglanti, $sql)) {
            $durum_mesaj = "Kayit basarili, giris yapabilirsin";
        } else {
            $durum_mesaj = "Bu email zaten kayitli";
        }

    } else {
        $durum_mesaj = "Tum alanlari doldur";
    }
}
?>

<div class="form-box">
    <h2>Kayıt Ol</h2>

    <?php if($durum_mesaj != "") { ?>
        <p><?php echo $durum_mesaj; ?></p>
    <?php } ?>

    <form method="post">
        <input type="text" name="ad_soyad" placeholder="Ad Soyad" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="sifre" placeholder="Şifre" required>
        <button class="btn">Kayıt Ol</button>
    </form>
</div>
