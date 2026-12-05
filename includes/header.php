<?php
$baslik = $sayfaBasligi ?? "Alis Entegre | Mutfak, Banyo, Gardırop ve Özel Tasarım Mobilya";
$aciklama = $sayfaAciklama ?? "Kavak / Samsun merkezli Alis Entegre; mutfak dolabı, banyo dolabı, gardırop, TV ünitesi ve kahve köşesi gibi ölçüye özel mobilya üretimi yapar.";
$aktifSayfa = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($baslik); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($aciklama); ?>">
    <meta name="keywords" content="Alis Entegre, mutfak dolabı, banyo dolabı, gardırop, TV ünitesi, özel tasarım mobilya, Kavak, Samsun">
    <link rel="icon" type="image/png" href="assets/images/logo.png">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-icerik">
            <a href="index.php" class="logo-link">
                <img src="assets/images/logo.png" alt="Alis Entegre Logo" class="logo-img">
            </a>
            <button type="button" class="mobil-menu-buton" id="mobilMenuBtn" aria-label="Menüyü Aç">
                &#9776;
            </button>
            <nav class="ana-menu" id="anaMenu">
                <a href="index.php" class="<?php echo $aktifSayfa === 'index.php' ? 'aktif-link' : ''; ?>">Ana Sayfa</a>
                <a href="urunler.php" class="<?php echo ($aktifSayfa === 'urunler.php' || $aktifSayfa === 'urun-detay.php') ? 'aktif-link' : ''; ?>">Ürünler</a>
                <a href="hakkimizda.php" class="<?php echo $aktifSayfa === 'hakkimizda.php' ? 'aktif-link' : ''; ?>">Hakkımızda</a>
                <a href="iletisim.php" class="<?php echo $aktifSayfa === 'iletisim.php' ? 'aktif-link' : ''; ?>">İletişim / Teklif Al</a>
                <a href="assets/katalog.pdf" target="_blank" class="menu-katalog">PDF Katalog</a>
            </nav>
        </div>
    </header>
    <main class="container">