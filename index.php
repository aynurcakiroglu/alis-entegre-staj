<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

$sorgu = $pdo->query("SELECT * FROM kategoriler");
$kategoriler = $sorgu->fetchAll(PDO::FETCH_ASSOC);

// Son eklenen 4 ürünü çek
$sonUrunlerSorgu = $pdo->query("
    SELECT u.*, k.kategori_adi 
    FROM urunler u 
    INNER JOIN kategoriler k ON u.kategori_id = k.id 
    ORDER BY u.id DESC 
    LIMIT 4
");
$sonUrunler = $sonUrunlerSorgu->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="hero">
    <div style="background-color: #ffffff; display: inline-flex; align-items: center; justify-content: center; width: 680px; max-width: 100%; height: 95px; overflow: hidden; border-radius: 10px; margin-bottom: 22px; box-shadow: 0 4px 14px rgba(0, 0, 0, 0.25);">
        <img src="assets/images/logo.png" alt="Alis Entegre Logo" style="width: 130px; height: auto;">
    </div>
    <h2>Yaşam Alanlarınıza Özel Mobilya Tasarımları</h2>
    <p>Alis Entegre kalitesiyle ölçüye özel mutfak dolapları, banyo dolapları, yatak odası gardıropları ve modern TV üniteleri üretiyoruz.</p>
    <div class="cagri-butonlar">
        <a href="urunler.php" class="buton">Ürünleri İncele</a>
        <a href="assets/katalog.pdf" target="_blank" class="buton buton-ikincil">PDF Kataloğu İncele</a>
    </div>
</section>

<section>
    <div class="bolum-baslik">
        <h2>Üretim Alanlarımız</h2>
        <p>İhtiyacınıza uygun kategoriye göre modellerimizi keşfedin</p>
    </div>

    <div class="kart-izgara">
        <?php foreach ($kategoriler as $kat): ?>
            <a href="urunler.php?kategori=<?php echo $kat['id']; ?>" class="kart kategori-kart-link">
                <h3><?php echo htmlspecialchars($kat['kategori_adi']); ?></h3>
                <p><?php echo htmlspecialchars($kat['aciklama']); ?></p>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<?php if (count($sonUrunler) > 0): ?>
<section style="margin-bottom: 50px;">
    <div class="bolum-baslik">
        <h2>Son Eklenen Modeller</h2>
        <p>Atölyemizden çıkan güncel tasarımlarımız</p>
    </div>

    <div class="kart-izgara">
        <?php foreach ($sonUrunler as $urun): ?>
            <div class="kart urun-kart">
                <div class="urun-gorsel-kutu">
                    <?php if (!empty($urun['gorsel']) && file_exists('assets/images/' . $urun['gorsel'])): ?>
                        <img src="assets/images/<?php echo htmlspecialchars($urun['gorsel']); ?>" alt="<?php echo htmlspecialchars($urun['urun_adi']); ?>" loading="lazy">
                    <?php else: ?>
                        <span><?php echo htmlspecialchars($urun['kategori_adi']); ?></span>
                    <?php endif; ?>
                </div>
                <span class="kategori-etiket"><?php echo htmlspecialchars($urun['kategori_adi']); ?></span>
                <h3><?php echo htmlspecialchars($urun['urun_adi']); ?></h3>
                <?php if (!empty($urun['olculer'])): ?>
                    <p><strong>Ölçü:</strong> <?php echo htmlspecialchars($urun['olculer']); ?></p>
                <?php endif; ?>
                <a href="urun-detay.php?id=<?php echo $urun['id']; ?>" class="detay-link">Detayları Gör &rarr;</a>
            </div>
        <?php endforeach; ?>
    </div>

    <div style="text-align: center; margin-top: -20px;">
        <a href="urunler.php" class="buton">Tüm Ürünleri Gör</a>
    </div>
</section>
<?php endif; ?>

<section class="surec-bolumu">
    <div class="bolum-baslik">
        <h2>Sipariş ve Üretim Sürecimiz</h2>
        <p>Özel ölçü talebinizden teslimata kadar 4 adımda yanınızdayız</p>
    </div>

    <div class="kart-izgara">
        <div class="kart surec-kart">
            <span class="surec-no">01</span>
            <h3>İhtiyaç ve Ölçü</h3>
            <p>Mekanınızın ölçüsünü ve beklentinizi birlikte belirliyoruz.</p>
        </div>
        <div class="kart surec-kart">
            <span class="surec-no">02</span>
            <h3>Tasarım ve Malzeme</h3>
            <p>MDF, lake veya suntalam renk ve model seçeneklerini netleştiriyoruz.</p>
        </div>
        <div class="kart surec-kart">
            <span class="surec-no">03</span>
            <h3>Atölyede Üretim</h3>
            <p>Kavak / Samsun'daki atölyemizde titizlikle imalatı tamamlıyoruz.</p>
        </div>
        <div class="kart surec-kart">
            <span class="surec-no">04</span>
            <h3>Teslimat ve Kurulum</h3>
            <p>Türkiye'nin farklı şehirlerine güvenli sevkiyat ve kurulum yapıyoruz.</p>
        </div>
    </div>
</section>

<?php
require_once 'includes/footer.php';
?>