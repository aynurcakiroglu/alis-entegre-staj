<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

require_once '../includes/db.php';

$basari = "";
$hata = "";

// Ürün Silme İşlemi (Fotoğrafını da sunucudan temizle)
if (isset($_GET['sil']) && is_numeric($_GET['sil'])) {
    $silId = (int)$_GET['sil'];

    // Önce ürünün görsel adını al
    $gorselSorgu = $pdo->prepare("SELECT gorsel FROM urunler WHERE id = ?");
    $gorselSorgu->execute([$silId]);
    $silinecek = $gorselSorgu->fetch(PDO::FETCH_ASSOC);

    $silSorgu = $pdo->prepare("DELETE FROM urunler WHERE id = ?");
    if ($silSorgu->execute([$silId])) {
        if ($silinecek && !empty($silinecek['gorsel']) && $silinecek['gorsel'] !== 'logo.png') {
            $dosyaYolu = "../assets/images/" . $silinecek['gorsel'];
            if (file_exists($dosyaYolu)) {
                unlink($dosyaYolu);
            }
        }
        $basari = "Ürün ve ilgili görseli başarıyla silindi.";
    }
}

// Yeni Ürün Ekleme İşlemi
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $kategoriId = (int)($_POST['kategori_id'] ?? 0);
    $urunAdi = trim($_POST['urun_adi'] ?? '');
    $olculer = trim($_POST['olculer'] ?? '');
    $malzeme = trim($_POST['malzeme'] ?? '');
    $aciklama = trim($_POST['aciklama'] ?? '');
    $gorselAdi = "";

    if (isset($_FILES['gorsel']) && $_FILES['gorsel']['error'] === UPLOAD_ERR_OK) {
        $izinliUzantilar = ['jpg', 'jpeg', 'png', 'webp'];
        $uzanti = strtolower(pathinfo($_FILES['gorsel']['name'], PATHINFO_EXTENSION));

        if (!in_array($uzanti, $izinliUzantilar)) {
            $hata = "Sadece JPG, JPEG, PNG veya WEBP formatında görsel yükleyebilirsiniz.";
        } else {
            $yeniAd = "urun_" . time() . "." . $uzanti;
            $hedefYol = "../assets/images/" . $yeniAd;
            if (move_uploaded_file($_FILES['gorsel']['tmp_name'], $hedefYol)) {
                $gorselAdi = $yeniAd;
            } else {
                $hata = "Görsel klasöre yüklenemedi (assets/images klasör iznini kontrol edin).";
            }
        }
    }

    if (empty($hata)) {
        if (empty($urunAdi) || $kategoriId <= 0) {
            $hata = "Lütfen kategori ve ürün adını girin.";
        } else {
            $ekle = $pdo->prepare("
                INSERT INTO urunler (kategori_id, urun_adi, olculer, malzeme, aciklama, gorsel) 
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            if ($ekle->execute([$kategoriId, $urunAdi, $olculer, $malzeme, $aciklama, $gorselAdi])) {
                $basari = "Yeni ürün başarıyla eklendi!";
            } else {
                $hata = "Ürün eklenirken bir hata oluştu.";
            }
        }
    }
}

// Listeleme için kategori ve arama filtresi
$filtreKat = isset($_GET['kategori']) && is_numeric($_GET['kategori']) ? (int)$_GET['kategori'] : 0;
$arama = isset($_GET['arama']) ? trim($_GET['arama']) : '';

$sql = "SELECT u.*, k.kategori_adi FROM urunler u INNER JOIN kategoriler k ON u.kategori_id = k.id WHERE 1=1";
$params = [];

if ($filtreKat > 0) {
    $sql .= " AND u.kategori_id = ?";
    $params[] = $filtreKat;
}
if (!empty($arama)) {
    $sql .= " AND (u.urun_adi LIKE ? OR u.malzeme LIKE ?)";
    $params[] = "%$arama%";
    $params[] = "%$arama%";
}
$sql .= " ORDER BY u.id DESC";

$urunSorgu = $pdo->prepare($sql);
$urunSorgu->execute($params);
$urunler = $urunSorgu->fetchAll(PDO::FETCH_ASSOC);

$kategoriler = $pdo->query("SELECT * FROM kategoriler")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ürün Yönetimi | Alis Entegre</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="admin-bar">
        <div class="container header-icerik">
            <strong style="color: #f59e0b; font-size: 18px;">Alis Entegre | Yönetim Paneli</strong>
            <nav class="ana-menu">
                <a href="index.php" style="color: #d1d5db;">Özet</a>
                <a href="kategoriler.php" style="color: #d1d5db;">Kategoriler</a>
                <a href="urunler.php" style="color: #ffffff;">Ürün Yönetimi</a>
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

        <div class="form-kutu" style="margin-bottom: 35px;">
            <h3>Yeni Ürün Ekle</h3>
            <form method="POST" action="urunler.php" enctype="multipart/form-data">
                <div class="admin-form-izgara">
                    <div class="form-grup">
                        <label for="kategori_id">Kategori *</label>
                        <select id="kategori_id" name="kategori_id" required class="form-secim">
                            <?php foreach ($kategoriler as $kat): ?>
                                <option value="<?php echo $kat['id']; ?>">
                                    <?php echo htmlspecialchars($kat['kategori_adi']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-grup">
                        <label for="urun_adi">Ürün Adı *</label>
                        <input type="text" id="urun_adi" name="urun_adi" required placeholder="Örn: Antrasit Vestiyer">
                    </div>
                    <div class="form-grup">
                        <label for="olculer">Ölçüler</label>
                        <input type="text" id="olculer" name="olculer" placeholder="Örn: 180 x 210 x 45 cm">
                    </div>
                    <div class="form-grup">
                        <label for="malzeme">Malzeme</label>
                        <input type="text" id="malzeme" name="malzeme" placeholder="Örn: MDF Lam / Lake">
                    </div>
                </div>

                <div class="form-grup">
                    <label for="gorsel">Ürün Fotoğrafı (JPG, PNG, WEBP — İsteğe Bağlı)</label>
                    <input type="file" id="gorsel" name="gorsel" accept=".jpg,.jpeg,.png,.webp">
                </div>

                <div class="form-grup">
                    <label for="aciklama">Açıklama</label>
                    <textarea id="aciklama" name="aciklama" rows="3" placeholder="Ürün detaylarını yazın..."></textarea>
                </div>

                <button type="submit" class="buton" style="border: none; cursor: pointer;">Ürünü Kaydet</button>
            </form>
        </div>

        <div class="form-kutu">
            <h3>Mevcut Ürünler (<?php echo count($urunler); ?>)</h3>

            <form method="GET" action="urunler.php" class="arama-form" style="margin: 15px 0 20px; max-width: 100%; justify-content: flex-start;">
                <select name="kategori" class="form-secim" style="width: auto; min-width: 180px;">
                    <option value="0">Tüm Kategoriler</option>
                    <?php foreach ($kategoriler as $kat): ?>
                        <option value="<?php echo $kat['id']; ?>" <?php echo $filtreKat === (int)$kat['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($kat['kategori_adi']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="arama" value="<?php echo htmlspecialchars($arama); ?>" placeholder="Ürün veya malzeme ara..." class="arama-input" style="max-width: 260px;">
                <button type="submit" class="buton arama-buton">Filtrele</button>
                <?php if ($filtreKat > 0 || !empty($arama)): ?>
                    <a href="urunler.php" class="arama-temizle">Sıfırla</a>
                <?php endif; ?>
            </form>

            <div style="overflow-x: auto;">
                <table class="admin-tablo">
                    <thead>
                        <tr>
                            <th>Görsel</th>
                            <th>Ürün Adı</th>
                            <th>Kategori</th>
                            <th>Ölçü</th>
                            <th>İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($urunler as $u): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($u['gorsel']) && file_exists('../assets/images/' . $u['gorsel'])): ?>
                                        <img src="../assets/images/<?php echo htmlspecialchars($u['gorsel']); ?>" alt="" style="width: 55px; height: 42px; object-fit: cover; border-radius: 5px;">
                                    <?php else: ?>
                                        <span style="color: #9ca3af; font-size: 12px;">Yok</span>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?php echo htmlspecialchars($u['urun_adi']); ?></strong></td>
                                <td><?php echo htmlspecialchars($u['kategori_adi']); ?></td>
                                <td><?php echo htmlspecialchars($u['olculer']); ?></td>
                                <td>
                                    <a href="urun-duzenle.php?id=<?php echo $u['id']; ?>" class="duzenle-link">Düzenle</a> | 
                                    <a href="urunler.php?sil=<?php echo $u['id']; ?>" 
                                       class="sil-link" 
                                       onclick="return confirm('Bu ürünü silmek istediğinize emin misiniz?');">Sil</a>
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