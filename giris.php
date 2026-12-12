<?php
include "baglanti.php";

if (isset($_SESSION["uye_id"])) {
    header("Location: index.php");
    exit();
}

if ($_POST) {
    $kullanici_adi = trim($_POST["kullanici_adi"]);
    $sifre = trim($_POST["sifre"]);

    if (!$kullanici_adi || !$sifre) {
        $hata = "Lütfen tüm alanları doldurun!";
    } else {
        $sorgu = $db->prepare("SELECT * FROM uyeler WHERE kullanici_adi = ? AND sifre = ?");
        $sorgu->execute([$kullanici_adi, $sifre]);

        if ($sorgu->rowCount() > 0) {
            $uye = $sorgu->fetch(PDO::FETCH_ASSOC);
            $_SESSION["uye_id"] = $uye["id"];
            $_SESSION["kullanici_adi"] = $uye["kullanici_adi"];
            
            header("Location: index.php");
            exit();
        } else {
            $hata = "Kullanıcı adı veya şifre hatalı!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Oto Galeri - Üye Girişi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-header bg-dark text-white text-center">
                    <h4>Oto Galeri Girişi</h4>
                </div>
                <div class="card-body">
                    <?php 
                    if (isset($hata)) { 
                        echo "<div class='alert alert-danger'>$hata</div>"; 
                    } 
                    ?>
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label>Kullanıcı Adı</label>
                            <input type="text" name="kullanici_adi" class="form-control" placeholder="Kullanıcı adınızı girin">
                        </div>
                        <div class="mb-3">
                            <label>Şifre</label>
                            <input type="password" name="sifre" class="form-control" placeholder="Şifrenizi girin">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Giriş Yap</button>
                        <a href="kayit.php" class="btn btn-secondary w-100 mt-2">Kayıt Ol</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>