<?php 
session_start();
include "navbar.php"; 
include "baglanti.php";
?>
<link rel="stylesheet" href="style.css">

<?php

$hata_mesaj = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"] ?? "";
    $sifre = $_POST["sifre"] ?? "";
    $beni_hatirla = isset($_POST["beni_hatirla"]);

    if ($email != "" && $sifre != "") {

        $sql = "SELECT * FROM uyeler WHERE email = '$email'";
        $sonuc = mysqli_query($baglanti, $sql);

        if (mysqli_num_rows($sonuc) == 1) {

            $kullanici = mysqli_fetch_assoc($sonuc);

            if (password_verify($sifre, $kullanici["sifre"])) {

                $_SESSION["kullanici_mail"] = $email;

                if ($beni_hatirla) {
                    setcookie("beni_hatirla", $email, time() + (60*60*24*7), "/");
                }

                header("Location: anasayfa.php");
                exit;

            } else {
                $hata_mesaj = "Sifre hatali";
            }

        } else {
            $hata_mesaj = "Boyle bir kullanici yok";
        }

    } else {
        $hata_mesaj = "Alanlari bos birakma";
    }
}
?>

<div class="form-box">
    <h2>Giriş Yap</h2>

    <?php if($hata_mesaj != "") { ?>
        <p style="color:red;"><?php echo $hata_mesaj; ?></p>
    <?php } ?>

    <form method="post">

        <input type="email" name="email" placeholder="Email" required>

        <input type="password" name="sifre" placeholder="Password" required>

        <label style="display:block; margin:10px 0;">
            <input type="checkbox" name="beni_hatirla">
            Beni Hatırla
        </label>

        <button class="btn">Giriş Yap</button>

    </form>
</div>
