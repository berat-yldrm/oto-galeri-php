<?php
session_start();
// Tüm oturum bilgilerini silip ve kullanıcıyı giriş sayfasına yönlendirme
session_destroy();
header("Location: giris.php");
exit();
?>