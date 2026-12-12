<?php
include "baglanti.php";

if (!isset($_SESSION["uye_id"])) {
    header("Location: giris.php");
    exit();
}

$sorgu = $db->prepare("SELECT * FROM arabalar");
$sorgu->execute();
$arabalar = $sorgu->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Oto Galeri - Araç Listesi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <span class="navbar-brand mb-0 h1">Hoş Geldin, <?php echo htmlspecialchars($_SESSION["kullanici_adi"]); ?>!</span>
        <a href="cikis.php" class="btn btn-danger btn-sm">Çıkış Yap</a>
    </div>
</nav>

<div class="container">
    <h2 class="mb-4 text-center">Güncel Araç İlanları</h2>
    <div class="row">
        <?php foreach ($arabalar as $araba): ?>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <img src="<?php echo $araba['resim_url']; ?>" class="card-img-top" alt="Araba Resmi" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $araba['marka'] . " " . $araba['model']; ?></h5>
                        <p class="card-text">
                            <strong>Yıl:</strong> <?php echo $araba['yil']; ?><br>
                            <strong class="text-success">Fiyat:</strong> <?php echo number_format($araba['fiyat'], 0, ',', '.'); ?> TL
                        </p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>