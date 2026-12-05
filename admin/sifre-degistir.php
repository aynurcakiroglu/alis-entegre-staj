<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

require_once '../includes/db.php';

$basari = "";
$hata = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $mevcutSifre = $_POST['mevcut_sifre'] ?? '';
    $yeniSifre = $_POST['yeni_sifre'] ?? '';
    $yeniTekrar = $_POST['yeni_tekrar'] ?? '';

    if (empty($mevcutSifre) || empty($yeniSifre) || empty($yeniTekrar)) {
        $hata = "Lütfen tüm alanları doldurun.";
    } elseif (strlen($yeniSifre) < 6) {
        $hata = "Yeni şifreniz en az 6 karakter olmalıdır.";
    } elseif ($yeniSifre !== $yeniTekrar) {
        $hata = "Yeni şifreler birbiriyle eşleşmiyor.";
    } else {
        $sorgu = $pdo->prepare("SELECT sifre FROM admin_kullanicilar WHERE id = ?");
        $sorgu->execute([$_SESSION['admin_id']]);
        $admin = $sorgu->fetch(PDO::FETCH_ASSOC);

        if ($admin && hash_equals($admin['sifre'], hash('sha256', $mevcutSifre))) {
            $yeniHash = hash('sha256', $yeniSifre);
            $guncelle = $pdo->prepare("UPDATE admin_kullanicilar SET sifre = ? WHERE id = ?");
            if ($guncelle->execute([$yeniHash, $_SESSION['admin_id']])) {
                $basari = "Şifreniz başarıyla güncellendi!";
            } else {
                $hata = "Şifre güncellenirken bir hata oluştu.";
            }
        } else {
            $hata = "Mevcut şifrenizi yanlış girdiniz.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Şifre Değiştir | Alis Entegre</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="admin-bar">
        <div class="container header-icerik">
            <strong style="color: #f59e0b; font-size: 18px;">Alis Entegre | Yönetim Paneli</strong>
            <nav class="ana-menu">
                <a href="index.php" style="color: #d1d5db;">Özet</a>
                <a href="kategoriler.php" style="color: #d1d5db;">Kategoriler</a>
                <a href="urunler.php" style="color: #d1d5db;">Ürün Yönetimi</a>
                <a href="teklifler.php" style="color: #d1d5db;">Teklif Talepleri</a>
                <a href="maliyet.php" style="color: #d1d5db;">Maliyet Hesapla</a>
                <a href="sifre-degistir.php" style="color: #ffffff;">Şifre Değiştir</a>
                <a href="logout.php" style="color: #fca5a5;">Çıkış Yap</a>
            </nav>
        </div>
    </header>

    <main class="container" style="margin-top: 30px; max-width: 520px;">
        <div class="form-kutu">
            <h3>Yönetici Şifresini Güncelle</h3>

            <?php if ($basari): ?>
                <div class="mesaj-basari"><?php echo htmlspecialchars($basari); ?></div>
            <?php endif; ?>
            <?php if ($hata): ?>
                <div class="mesaj-hata"><?php echo htmlspecialchars($hata); ?></div>
            <?php endif; ?>

            <form method="POST" action="sifre-degistir.php">
                <div class="form-grup">
                    <label for="mevcut_sifre">Mevcut Şifre</label>
                    <input type="password" id="mevcut_sifre" name="mevcut_sifre" required>
                </div>
                <div class="form-grup">
                    <label for="yeni_sifre">Yeni Şifre (En az 6 karakter)</label>
                    <input type="password" id="yeni_sifre" name="yeni_sifre" required>
                </div>
                <div class="form-grup">
                    <label for="yeni_tekrar">Yeni Şifre (Tekrar)</label>
                    <input type="password" id="yeni_tekrar" name="yeni_tekrar" required>
                </div>
                <button type="submit" class="buton" style="border: none; cursor: pointer; width: 100%;">
                    Şifreyi Güncelle
                </button>
            </form>
        </div>
    </main>
</body>
</html>