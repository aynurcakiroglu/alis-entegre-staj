<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

require_once '../includes/db.php';

$basari = "";
$hata = "";

// Kategori Silme İşlemi
if (isset($_GET['sil']) && is_numeric($_GET['sil'])) {
    $silId = (int)$_GET['sil'];

    $kontrol = $pdo->prepare("SELECT COUNT(*) FROM urunler WHERE kategori_id = ?");
    $kontrol->execute([$silId]);
    $bagliUrun = $kontrol->fetchColumn();

    if ($bagliUrun > 0) {
        $hata = "Bu kategoriye bağlı $bagliUrun adet ürün bulunduğu için silinemez. Önce ürünleri silin veya başka kategoriye taşıyın.";
    } else {
        $sil = $pdo->prepare("DELETE FROM kategoriler WHERE id = ?");
        if ($sil->execute([$silId])) {
            $basari = "Kategori başarıyla silindi.";
        }
    }
}

// Düzenlenecek kategoriyi çek (varsa)
$duzenleKat = null;
if (isset($_GET['duzenle']) && is_numeric($_GET['duzenle'])) {
    $duzenleId = (int)$_GET['duzenle'];
    $katSorgu = $pdo->prepare("SELECT * FROM kategoriler WHERE id = ?");
    $katSorgu->execute([$duzenleId]);
    $duzenleKat = $katSorgu->fetch(PDO::FETCH_ASSOC);
}

// Kategori Ekleme veya Güncelleme
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $kategoriAdi = trim($_POST['kategori_adi'] ?? '');
    $aciklama = trim($_POST['aciklama'] ?? '');
    $guncellenecekId = isset($_POST['guncelle_id']) && is_numeric($_POST['guncelle_id']) ? (int)$_POST['guncelle_id'] : 0;

    if (empty($kategoriAdi)) {
        $hata = "Lütfen kategori adını girin.";
    } elseif ($guncellenecekId > 0) {
        $guncelle = $pdo->prepare("UPDATE kategoriler SET kategori_adi = ?, aciklama = ? WHERE id = ?");
        if ($guncelle->execute([$kategoriAdi, $aciklama, $guncellenecekId])) {
            $basari = "Kategori başarıyla güncellendi!";
            $duzenleKat = null;
        } else {
            $hata = "Güncelleme sırasında bir hata oluştu.";
        }
    } else {
        $ekle = $pdo->prepare("INSERT INTO kategoriler (kategori_adi, aciklama) VALUES (?, ?)");
        if ($ekle->execute([$kategoriAdi, $aciklama])) {
            $basari = "Yeni kategori başarıyla eklendi!";
        } else {
            $hata = "Kategori eklenirken bir hata oluştu.";
        }
    }
}

$kategoriler = $pdo->query("
    SELECT k.*, COUNT(u.id) AS urun_sayisi 
    FROM kategoriler k 
    LEFT JOIN urunler u ON k.id = u.kategori_id 
    GROUP BY k.id 
    ORDER BY k.id ASC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Yönetimi | Alis Entegre</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="admin-bar">
        <div class="container header-icerik">
            <strong style="color: #f59e0b; font-size: 18px;">Alis Entegre | Yönetim Paneli</strong>
            <nav class="ana-menu">
                <a href="index.php" style="color: #d1d5db;">Özet</a>
                <a href="kategoriler.php" style="color: #ffffff;">Kategoriler</a>
                <a href="urunler.php" style="color: #d1d5db;">Ürün Yönetimi</a>
                <a href="teklifler.php" style="color: #d1d5db;">Teklif Talepleri</a>
                <a href="maliyet.php" style="color: #d1d5db;">Maliyet Hesapla</a>
                <a href="sifre-degistir.php" style="color: #d1d5db;">Şifre Değiştir</a>
                <a href="../index.php" target="_blank" style="color: #d1d5db;">Siteyi Gör</a>
                <a href="logout.php" style="color: #fca5a5;">Çıkış Yap</a>
            </nav>
        </div>
    </header>

    <main class="container" style="margin-top: 30px; margin-bottom: 50px;">
        <?php if ($basari): ?>
            <div class="mesaj-basari"><?php echo htmlspecialchars($basari); ?></div>
        <?php endif; ?>
        <?php if ($hata): ?>
            <div class="mesaj-hata"><?php echo htmlspecialchars($hata); ?></div>
        <?php endif; ?>

        <div class="iletisim-izgara">
            <div class="form-kutu">
                <h3><?php echo $duzenleKat ? 'Kategoriyi Düzenle' : 'Yeni Kategori Ekle'; ?></h3>
                <form method="POST" action="kategoriler.php">
                    <?php if ($duzenleKat): ?>
                        <input type="hidden" name="guncelle_id" value="<?php echo $duzenleKat['id']; ?>">
                    <?php endif; ?>

                    <div class="form-grup">
                        <label for="kategori_adi">Kategori Adı *</label>
                        <input type="text" id="kategori_adi" name="kategori_adi" required 
                               value="<?php echo htmlspecialchars($duzenleKat['kategori_adi'] ?? ''); ?>" 
                               placeholder="Örn: Vestiyer ve Portmanto">
                    </div>
                    <div class="form-grup">
                        <label for="aciklama">Kısa Açıklama</label>
                        <textarea id="aciklama" name="aciklama" rows="3" placeholder="Kategori hakkında kısa bilgi..."><?php echo htmlspecialchars($duzenleKat['aciklama'] ?? ''); ?></textarea>
                    </div>

                    <div style="display: flex; gap: 10px;">
                        <button type="submit" class="buton" style="border: none; cursor: pointer; flex: 1;">
                            <?php echo $duzenleKat ? 'Değişiklikleri Kaydet' : 'Kategoriyi Ekle'; ?>
                        </button>
                        <?php if ($duzenleKat): ?>
                            <a href="kategoriler.php" class="buton" style="background-color: #6b7280; text-align: center;">İptal</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <div class="form-kutu">
                <h3>Mevcut Kategoriler (<?php echo count($kategoriler); ?>)</h3>
                <table class="admin-tablo">
                    <thead>
                        <tr>
                            <th>Kategori Adı</th>
                            <th>Ürün Sayısı</th>
                            <th>İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($kategoriler as $k): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($k['kategori_adi']); ?></strong><br>
                                    <span style="font-size: 12px; color: #6b7280;"><?php echo htmlspecialchars($k['aciklama']); ?></span>
                                </td>
                                <td><?php echo $k['urun_sayisi']; ?> ürün</td>
                                <td style="white-space: nowrap;">
                                    <a href="kategoriler.php?duzenle=<?php echo $k['id']; ?>" class="duzenle-link">Düzenle</a> | 
                                    <a href="kategoriler.php?sil=<?php echo $k['id']; ?>" 
                                       class="sil-link" 
                                       onclick="return confirm('Bu kategoriyi silmek istediğinize emin misiniz?');">Sil</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>