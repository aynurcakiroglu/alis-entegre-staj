<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

require_once '../includes/db.php';

$id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: urunler.php");
    exit;
}

$basari = "";
$hata = "";

// Mevcut ürünü çek
$sorgu = $pdo->prepare("SELECT * FROM urunler WHERE id = ?");
$sorgu->execute([$id]);
$urun = $sorgu->fetch(PDO::FETCH_ASSOC);

if (!$urun) {
    header("Location: urunler.php");
    exit;
}

// Güncelleme işlemi
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $kategoriId = (int)($_POST['kategori_id'] ?? 0);
    $urunAdi = trim($_POST['urun_adi'] ?? '');
    $olculer = trim($_POST['olculer'] ?? '');
    $malzeme = trim($_POST['malzeme'] ?? '');
    $aciklama = trim($_POST['aciklama'] ?? '');
    $gorselAdi = $urun['gorsel']; // Yeni görsel yüklenmezse eskisini koru

    if (isset($_FILES['gorsel']) && $_FILES['gorsel']['error'] === UPLOAD_ERR_OK) {
        $izinliUzantilar = ['jpg', 'jpeg', 'png', 'webp'];
        $uzanti = strtolower(pathinfo($_FILES['gorsel']['name'], PATHINFO_EXTENSION));

        if (!in_array($uzanti, $izinliUzantilar)) {
            $hata = "Sadece JPG, JPEG, PNG veya WEBP formatında görsel yükleyebilirsiniz.";
        } else {
            $yeniAd = "urun_" . time() . "." . $uzanti;
            if (move_uploaded_file($_FILES['gorsel']['tmp_name'], "../assets/images/" . $yeniAd)) {
                $gorselAdi = $yeniAd;
            } else {
                $hata = "Yeni görsel yüklenemedi.";
            }
        }
    }

    if (empty($hata)) {
        if (empty($urunAdi) || $kategoriId <= 0) {
            $hata = "Lütfen kategori ve ürün adını boş bırakmayın.";
        } else {
            $guncelle = $pdo->prepare("
                UPDATE urunler 
                SET kategori_id = ?, urun_adi = ?, olculer = ?, malzeme = ?, aciklama = ?, gorsel = ? 
                WHERE id = ?
            ");
            if ($guncelle->execute([$kategoriId, $urunAdi, $olculer, $malzeme, $aciklama, $gorselAdi, $id])) {
                $basari = "Ürün bilgileri başarıyla güncellendi!";
                // Güncel veriyi ekranda göstermek için tekrar çek
                $sorgu->execute([$id]);
                $urun = $sorgu->fetch(PDO::FETCH_ASSOC);
            } else {
                $hata = "Güncelleme sırasında bir hata oluştu.";
            }
        }
    }
}

$kategoriler = $pdo->query("SELECT * FROM kategoriler")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ürün Düzenle | Alis Entegre</title>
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
                <a href="../index.php" target="_blank" style="color: #d1d5db;">Siteyi Gör</a>
                <a href="logout.php" style="color: #fca5a5;">Çıkış Yap</a>
            </nav>
        </div>
    </header>

    <main class="container" style="margin-top: 30px; margin-bottom: 50px;">
        <div style="margin-bottom: 15px;">
            <a href="urunler.php" style="color: #4b5563; text-decoration: none; font-weight: 500;">&larr; Ürün Listesine Dön</a>
        </div>

        <?php if ($basari): ?>
            <div class="mesaj-basari"><?php echo htmlspecialchars($basari); ?></div>
        <?php endif; ?>
        <?php if ($hata): ?>
            <div class="mesaj-hata"><?php echo htmlspecialchars($hata); ?></div>
        <?php endif; ?>

        <div class="form-kutu">
            <h3>Ürün Düzenle: <?php echo htmlspecialchars($urun['urun_adi']); ?></h3>
            <form method="POST" action="urun-duzenle.php?id=<?php echo $id; ?>" enctype="multipart/form-data">
                <div class="admin-form-izgara">
                    <div class="form-grup">
                        <label for="kategori_id">Kategori *</label>
                        <select id="kategori_id" name="kategori_id" required class="form-secim">
                            <?php foreach ($kategoriler as $kat): ?>
                                <option value="<?php echo $kat['id']; ?>" <?php echo ($kat['id'] == $urun['kategori_id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($kat['kategori_adi']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-grup">
                        <label for="urun_adi">Ürün Adı *</label>
                        <input type="text" id="urun_adi" name="urun_adi" required value="<?php echo htmlspecialchars($urun['urun_adi']); ?>">
                    </div>
                    <div class="form-grup">
                        <label for="olculer">Ölçüler</label>
                        <input type="text" id="olculer" name="olculer" value="<?php echo htmlspecialchars($urun['olculer']); ?>">
                    </div>
                    <div class="form-grup">
                        <label for="malzeme">Malzeme</label>
                        <input type="text" id="malzeme" name="malzeme" value="<?php echo htmlspecialchars($urun['malzeme']); ?>">
                    </div>
                </div>

                <div class="form-grup">
                    <label for="gorsel">Yeni Fotoğraf Yükle (Değiştirmek istemiyorsanız boş bırakın)</label>
                    <?php if (!empty($urun['gorsel']) && file_exists('../assets/images/' . $urun['gorsel'])): ?>
                        <div style="margin-bottom: 8px;">
                            <img src="../assets/images/<?php echo htmlspecialchars($urun['gorsel']); ?>" alt="" style="height: 70px; border-radius: 6px;">
                        </div>
                    <?php endif; ?>
                    <input type="file" id="gorsel" name="gorsel" accept=".jpg,.jpeg,.png,.webp">
                </div>

                <div class="form-grup">
                    <label for="aciklama">Açıklama</label>
                    <textarea id="aciklama" name="aciklama" rows="4"><?php echo htmlspecialchars($urun['aciklama']); ?></textarea>
                </div>

                <button type="submit" class="buton" style="border: none; cursor: pointer;">Değişiklikleri Kaydet</button>
            </form>
        </div>
    </main>
</body>
</html>