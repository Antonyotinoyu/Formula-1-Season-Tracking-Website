<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include "baglanti.php";

// COOKIE VARSA OTOMATİK GİRİŞ
if (isset($_COOKIE["beni_hatirla"]) && !isset($_SESSION["kullanici_mail"])) {
    $_SESSION["kullanici_mail"] = $_COOKIE["beni_hatirla"];

}
$kullanici_adi = "";

if (isset($_SESSION["kullanici_mail"])) {

    $mail = $_SESSION["kullanici_mail"];

    $sorgu = "SELECT ad_soyad FROM uyeler WHERE email = '$mail'";
    $sonuc = mysqli_query($baglanti, $sorgu);

    if ($sonuc && mysqli_num_rows($sonuc) > 0) {
        $veri = mysqli_fetch_assoc($sonuc);
        $kullanici_adi = $veri["ad_soyad"];
    }
}
?>

<div class="navbar">
    <div class="left">
        <img src="img/FUNDA.png" class="logo" alt="F1 Logo">

        <a href="anasayfa.php">Anasayfa</a>
        <a href="sezon.php">Sezon</a>
    </div>

    <div class="right">

        <?php if (isset($_SESSION["kullanici_mail"])) { ?>

            <span style="margin-right:10px; font-weight:bold;">
                Hoşgeldin, <?php echo $kullanici_adi; ?>
            </span>

            <a href="cikis.php">Çıkış Yap</a>

        <?php } else { ?>

            
            <button id="themeToggle" class="theme-btn"> 🌙 </button>
            
            <a href="login.php">Giriş</a>
            <a href="kayit.php" class="reg">Kayıt</a>

        <?php } ?>

    </div>
</div>


<script>
    (function () {
        const btn = document.getElementById('themeToggle');
        if (!btn) return;

        const body = document.body;

        const saved = localStorage.getItem('theme');
        if (saved === 'light') {
            body.classList.add('light-mode');
            btn.textContent = '☀️';
        } else {
            btn.textContent = '🌙';
        }

        btn.addEventListener('click', function () {
            body.classList.toggle('light-mode');

            if (body.classList.contains('light-mode')) {
                localStorage.setItem('theme', 'light');
                btn.textContent = '☀️';
            } else {
                localStorage.setItem('theme', 'dark');
                btn.textContent = '🌙';
            }
        });
    })();
</script>
