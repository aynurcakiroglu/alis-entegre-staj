<?php
$sayfaBasligi = "Sayfa Bulunamadı (404) | Alis Entegre";
require_once 'includes/header.php';
?>

<div class="bolum-baslik" style="padding: 60px 20px;">
    <h2 style="font-size: 48px; color: #d97706;">404</h2>
    <h3 style="font-size: 24px; color: #1f2937; margin-bottom: 12px;">Aradığınız Sayfa Bulunamadı</h3>
    <p style="margin-bottom: 25px;">Ulaşmaya çalıştığınız sayfa taşınmış veya adresi yanlış yazılmış olabilir.</p>
    <div class="cagri-butonlar">
        <a href="index.php" class="buton">Ana Sayfaya Dön</a>
        <a href="urunler.php" class="buton buton-ikincil" style="color: #1f2937;">Ürünleri İncele</a>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>