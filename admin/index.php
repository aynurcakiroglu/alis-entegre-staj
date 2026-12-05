<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

require_once '../includes/db.php';

$urunSayisi = $pdo->query("SELECT COUNT(*) FROM urunler")->fetchColumn();
$kategoriSayisi = $pdo->query("SELECT COUNT(*) FROM kategoriler")->fetchColumn();
$teklifSayisi = $pdo->query("SELECT COUNT(*) FROM teklif_talepleri")->fetchColumn();
$bekleyenTeklif = $pdo->query("SELECT COUNT(*) FROM teklif_talepleri WHERE durum != 'Dönüş Yapıldı' OR durum IS NULL")->fetchColumn();

$sonTeklifler = $pdo->query("SELECT * FROM teklif_talepleri ORDER BY id DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetim Paneli | Alis Entegre</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="admin-bar">
        <div class="container header-icerik">
            <strong style="color: #f59e0b; font-size: 18px;">Alis Entegre | Yönetim Paneli</strong>
            <nav class="ana-menu">
                <a href="index.php" style="color: #ffffff;">Özet</a>
                <a href="kategoriler.php" style="color: #d1d5db;">Kategoriler</a>
                <a href="urunler.php" style="color: #d1d5db;">Ürün Yönetimi</a>
                <a href="teklifler.php" style="color: #d1d5db;">Teklif Talepleri</a>
                <a href="maliyet.php" style="color: #d1d5db;">Maliyet Hesapla</a>
                <a href="sifre-degistir.php" style="color: #d1d5db;">Şifre Değiştir</a>
                <a href="../index.php" target="_blank" style="color: #d1d5db;">Siteyi Gör</a>
                <a href="logout.php" style="color: #fca5a5;">Çıkış Yap</a>
            </nav>
        </div>
    </header>

    <main class="container" style="margin-top: 35px; margin-bottom: 50px;">
        <h2 style="color: #1f2937; margin-bottom: 8px;">Hoş geldin, <?php echo htmlspecialchars($_SESSION['admin_ad']); ?></h2>
        <p style="color: #6b7280; margin-bottom: 28px;">Sitenin güncel durumunu aşağıdan takip edebilirsin.</p>

        <div class="kart-izgara" style="margin-bottom: 35px;">
            <div class="kart">
                <h3>Toplam Ürün</h3>
                <p class="ozet-sayi"><?php echo $urunSayisi; ?></p>
            </div>
            <div class="kart">
                <h3>Kategori Sayısı</h3>
                <p class="ozet-sayi"><?php echo $kategoriSayisi; ?></p>
            </div>
            <div class="kart">
                <h3>Toplam Teklif</h3>
                <p class="ozet-sayi"><?php echo $teklifSayisi; ?></p>
            </div>
            <div class="kart" style="border-top-color: #dc2626;">
                <h3>Bekleyen Yeni Teklif</h3>
                <p class="ozet-sayi" style="color: #dc2626 !important;"><?php echo $bekleyenTeklif; ?></p>
            </div>
        </div>

        <div class="form-kutu">
            <h3>Son Gelen Teklif Talepleri</h3>
            <?php if (count($sonTeklifler) > 0): ?>
                <table class="admin-tablo">
                    <thead>
                        <tr>
                            <th>Müşteri</th>
                            <th>Telefon</th>
                            <th>Ürün / Konu</th>
                            <th>Durum</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sonTeklifler as $t): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($t['ad_soyad']); ?></strong></td>
                                <td><?php echo htmlspecialchars($t['telefon']); ?></td>
                                <td><?php echo htmlspecialchars($t['urun_ilgisi'] ?: '-'); ?></td>
                                <td>
                                    <?php if ($t['durum'] === 'Dönüş Yapıldı'): ?>
                                        <span class="durum-tamam">Dönüş Yapıldı</span>
                                    <?php else: ?>
                                        <span class="durum-yeni">Yeni</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="color: #6b7280;">Henüz teklif talebi yok.</p>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>