<?php
include "baglanti.php";

if ($_POST) {
    $kullanici_adi = trim($_POST["kullanici_adi"]);
    $sifre = trim($_POST["sifre"]);

    if (!$kullanici_adi || !$sifre) {
        $hata = "Lütfen tüm alanları doldurun!";
    } else {
        // Kullanıcı adı daha önce alınıp alınmadığını kontrol etmek için 
        $kontrol = $db->prepare("SELECT * FROM uyeler WHERE kullanici_adi = ?");
        $kontrol->execute([$kullanici_adi]);

        if ($kontrol->rowCount() > 0) {
            $hata = "Bu kullanıcı adı zaten kullanılıyor, başka bir tane deneyin!";
        } else {
            // Yeni üyenin veritabanına eklendiği yer
            $ekle = $db->prepare("INSERT INTO uyeler (kullanici_adi, sifre) VALUES (?, ?)");
            $sonuc = $ekle->execute([$kullanici_adi, $sifre]);

            if ($sonuc) {
                $basari = "Kayıt başarıyla oluşturuldu! Şimdi giriş yapabilirsiniz.";
            } else {
                $hata = "Kayıt sırasında bir sorun oluştu.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Oto Galeri - Kayıt Ol</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-header bg-success text-white text-center">
                    <h4>Yeni Üye Kaydı</h4>
                </div>
                <div class="card-body">
                    <?php 
                    if (isset($hata)) { echo "<div class='alert alert-danger'>$hata</div>"; }
                    if (isset($basari)) { echo "<div class='alert alert-success'>$basari</div>"; }
                    ?>
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label>Kullanıcı Adı Belirleyin</label>
                            <input type="text" name="kullanici_adi" class="form-control" placeholder="Kullanıcı adı girin">
                        </div>
                        <div class="mb-3">
                            <label>Şifre Belirleyin</label>
                            <input type="password" name="sifre" class="form-control" placeholder="Şifrenizi girin">
                        </div>
                        <button type="submit" class="btn btn-success w-100">Kayıt Ol</button>
                    </form>
                    <div class="text-center mt-3">
                        <a href="giris.php" class="text-decoration-none">Zaten üye misin? Giriş Yap</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>