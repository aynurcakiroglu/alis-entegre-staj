<?php
require_once 'includes/db.php';

$id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : 0;

$sorgu = $pdo->prepare("
    SELECT u.*, k.kategori_adi 
    FROM urunler u 
    INNER JOIN kategoriler k ON u.kategori_id = k.id 
    WHERE u.id = ?
");
$sorgu->execute([$id]);
$urun = $sorgu->fetch(PDO::FETCH_ASSOC);

// SEO başlık ve açıklamasını ürüne göre ayarla (header'dan önce!)
if ($urun) {
    $sayfaBasligi = $urun['urun_adi'] . " | Alis Entegre";
    $sayfaAciklama = !empty($urun['aciklama']) ? $urun['aciklama'] : $urun['urun_adi'] . " - Alis Entegre özel üretim mobilya.";
} else {
    $sayfaBasligi = "Ürün Bulunamadı | Alis Entegre";
}

require_once 'includes/header.php';

// Aynı kategoriden veya diğer ürünlerden en fazla 3 öneri çek
$benzerUrunler = [];
if ($urun) {
    $benzerSorgu = $pdo->prepare("
        SELECT u.*, k.kategori_adi 
        FROM urunler u 
        INNER JOIN kategoriler k ON u.kategori_id = k.id 
        WHERE u.id != ? 
        ORDER BY (u.kategori_id = ?) DESC, u.id DESC 
        LIMIT 3
    ");
    $benzerSorgu->execute([$urun['id'], $urun['kategori_id']]);
    $benzerUrunler = $benzerSorgu->fetchAll(PDO::FETCH_ASSOC);
}
?>

<?php if ($urun): ?>
    <div class="detay-ust-link">
        <a href="urunler.php">&larr; Tüm Ürünlere Dön</a>
    </div>

    <div class="detay-kapsayici">
        <div class="detay-gorsel">
            <?php if (!empty($urun['gorsel']) && file_exists('assets/images/' . $urun['gorsel'])): ?>
                <img src="assets/images/<?php echo htmlspecialchars($urun['gorsel']); ?>" 
                     alt="<?php echo htmlspecialchars($urun['urun_adi']); ?>" 
                     id="urunDetayGorsel" 
                     style="cursor: zoom-in;" 
                     title="Büyütmek için tıklayın">
            <?php else: ?>
                <span><?php echo htmlspecialchars($urun['kategori_adi']); ?> Görseli</span>
            <?php endif; ?>
        </div>

        <div class="detay-bilgi">
            <span class="kategori-etiket"><?php echo htmlspecialchars($urun['kategori_adi']); ?></span>
            <h2><?php echo htmlspecialchars($urun['urun_adi']); ?></h2>

            <?php if (!empty($urun['olculer']) || !empty($urun['malzeme'])): ?>
<div class="detay-ozellikler">
    <?php if (!empty($urun['olculer'])): ?>
        <p><strong>Ölçü Bilgisi:</strong> <?php echo htmlspecialchars($urun['olculer']); ?></p>
    <?php endif; ?>
    <?php if (!empty($urun['malzeme'])): ?>
        <p><strong>Kullanılan Malzeme:</strong> <?php echo htmlspecialchars($urun['malzeme']); ?></p>
    <?php endif; ?>
</div>
<?php endif; ?>

            <p class="detay-aciklama"><?php echo nl2br(htmlspecialchars($urun['aciklama'])); ?></p>

            <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                <a href="iletisim.php?urun=<?php echo urlencode($urun['urun_adi']); ?>" class="buton">
                    Bu Ürün İçin Teklif Al
                </a>
                <a href="https://wa.me/905XXXXXXXXX?text=<?php echo urlencode('Merhaba, ' . $urun['urun_adi'] . ' modeli hakkında bilgi almak istiyorum.'); ?>" 
                   target="_blank" 
                   class="buton" 
                   style="background-color: #16a34a;">
                    WhatsApp'tan Sor
                </a>
            </div>
        </div>
    </div>

    <?php if (count($benzerUrunler) > 0): ?>
        <section style="margin-bottom: 50px;">
            <div class="bolum-baslik">
                <h2>Diğer Modellerimiz</h2>
                <p>İlginizi çekebilecek diğer tasarımlarımız</p>
            </div>

            <div class="kart-izgara">
                <?php foreach ($benzerUrunler as $b): ?>
                    <div class="kart urun-kart">
                        <div class="urun-gorsel-kutu">
                            <?php if (!empty($b['gorsel']) && file_exists('assets/images/' . $b['gorsel'])): ?>
                                <img src="assets/images/<?php echo htmlspecialchars($b['gorsel']); ?>" alt="<?php echo htmlspecialchars($b['urun_adi']); ?>">
                            <?php else: ?>
                                <span><?php echo htmlspecialchars($b['kategori_adi']); ?></span>
                            <?php endif; ?>
                        </div>
                        <span class="kategori-etiket"><?php echo htmlspecialchars($b['kategori_adi']); ?></span>
                        <h3><?php echo htmlspecialchars($b['urun_adi']); ?></h3>
                        <a href="urun-detay.php?id=<?php echo $b['id']; ?>" class="detay-link">Detayları Gör &rarr;</a>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

<?php else: ?>
    <div class="bolum-baslik">
        <h2>Ürün Bulunamadı</h2>
        <p>Aradığınız ürün yayından kaldırılmış veya mevcut değil.</p>
        <a href="urunler.php" class="buton" style="margin-top: 15px;">Ürünlere Dön</a>
    </div>
<?php endif; ?>
<div id="gorselModal" class="gorsel-modal">
    <span class="modal-kapat" id="modalKapat">&times;</span>
    <img id="modalResim" src="" alt="Büyük Görsel">
</div>
<?php
require_once 'includes/footer.php';
?>