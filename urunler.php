<?php
require_once 'includes/db.php';
$sayfaBasligi = "Ürün Kataloğu | Alis Entegre";
$sayfaAciklama = "Alis Entegre mutfak dolabı, banyo dolabı, gardırop, TV ünitesi ve özel tasarım mobilya modellerini inceleyin.";
require_once 'includes/header.php';

// Kategorileri filtre butonları için çek
$katSorgu = $pdo->query("SELECT * FROM kategoriler");
$kategoriler = $katSorgu->fetchAll(PDO::FETCH_ASSOC);

// URL'den kategori ve arama kelimesini al
$seciliKategori = isset($_GET['kategori']) && is_numeric($_GET['kategori']) ? (int)$_GET['kategori'] : 0;
$arama = isset($_GET['arama']) ? trim($_GET['arama']) : '';

// Dinamik SQL sorgusu oluştur
$sql = "SELECT u.*, k.kategori_adi 
        FROM urunler u 
        INNER JOIN kategoriler k ON u.kategori_id = k.id 
        WHERE 1=1";
$parametreler = [];

if ($seciliKategori > 0) {
    $sql .= " AND u.kategori_id = ?";
    $parametreler[] = $seciliKategori;
}

if (!empty($arama)) {
    $sql .= " AND (u.urun_adi LIKE ? OR u.aciklama LIKE ? OR u.malzeme LIKE ?)";
    $aramaTerimi = "%" . $arama . "%";
    $parametreler[] = $aramaTerimi;
    $parametreler[] = $aramaTerimi;
    $parametreler[] = $aramaTerimi;
}

$sql .= " ORDER BY u.id DESC";

$urunSorgu = $pdo->prepare($sql);
$urunSorgu->execute($parametreler);
$urunler = $urunSorgu->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="bolum-baslik">
    <h2>Ürün Kataloğumuz</h2>
    <p>Standart modellerimizin yanı sıra mekana özel kahve köşesi, vestiyer ve kitaplık gibi tasarımlar da üretiyoruz.</p>
</div>

<div class="katalog-serit">
    <span>Tüm modellerimizi ve detayları tek dosyada görmek ister misiniz?</span>
    <a href="assets/katalog.pdf" target="_blank" class="buton" style="padding: 8px 18px; font-size: 14px;">PDF Kataloğu Aç / İndir</a>
</div>

<form method="GET" action="urunler.php" class="arama-form">
    <?php if ($seciliKategori > 0): ?>
        <input type="hidden" name="kategori" value="<?php echo $seciliKategori; ?>">
    <?php endif; ?>
    <input type="text" name="arama" value="<?php echo htmlspecialchars($arama); ?>" 
           placeholder="Ürün adı, malzeme veya özellik ara (ör. kahve, lake, MDF)..." class="arama-input">
    <button type="submit" class="buton arama-buton">Ara</button>
    <?php if (!empty($arama)): ?>
        <a href="urunler.php<?php echo $seciliKategori > 0 ? '?kategori=' . $seciliKategori : ''; ?>" class="arama-temizle">Temizle</a>
    <?php endif; ?>
</form>

<div class="filtre-alani">
    <a href="urunler.php" class="filtre-buton <?php echo $seciliKategori === 0 ? 'aktif' : ''; ?>">Tümü</a>
    <?php foreach ($kategoriler as $kat): ?>
        <a href="urunler.php?kategori=<?php echo $kat['id']; ?>" 
           class="filtre-buton <?php echo $seciliKategori === (int)$kat['id'] ? 'aktif' : ''; ?>">
            <?php echo htmlspecialchars($kat['kategori_adi']); ?>
        </a>
    <?php endforeach; ?>
</div>

<div class="kart-izgara">
    <?php if (count($urunler) > 0): ?>
        <?php foreach ($urunler as $urun): ?>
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
<?php if (!empty($urun['malzeme'])): ?>
    <p><strong>Malzeme:</strong> <?php echo htmlspecialchars($urun['malzeme']); ?></p>
<?php endif; ?>
                <p style="margin-top: 8px;"><?php echo htmlspecialchars($urun['aciklama']); ?></p>
                <a href="urun-detay.php?id=<?php echo $urun['id']; ?>" class="detay-link">Detayları Gör &rarr;</a>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="grid-column: 1 / -1; text-align: center; color: #6b7280; padding: 30px;">
            Aramanızla eşleşen bir ürün bulunamadı.
        </p>
    <?php endif; ?>
</div>

<?php
require_once 'includes/footer.php';
?>