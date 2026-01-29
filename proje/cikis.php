<?php
ini_set('session.cookie_lifetime', 0);
ini_set('session.gc_maxlifetime', 0);


session_start();


$_SESSION = [];
session_destroy();

// beni_hatirla cookie sini tamamen sil
if (isset($_COOKIE["beni_hatirla"])) {
    setcookie("beni_hatirla", "", time() - 3600, "/");
}

// ekstra guvenlik icin tum olasi varyasyonlari da sil
setcookie("beni_hatirla", "", time() - 3600);
unset($_COOKIE["beni_hatirla"]);

// login sayfasina yonlendir
header("Location: login.php");
exit;
