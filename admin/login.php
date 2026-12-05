<?php
session_start();
require_once '../includes/db.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit;
}

$hata = "";

$hataliSayisi = $_SESSION['hatali_giris'] ?? 0;
$kilitBitis = $_SESSION['kilit_bitis'] ?? 0;

if (time() < $kilitBitis) {
    $kalan = $kilitBitis - time();
    $hata = "Çok fazla hatalı deneme yaptınız. Lütfen $kalan saniye sonra tekrar deneyin.";
} elseif ($_SERVER["REQUEST_METHOD"] === "POST") {
    $kullaniciAdi = trim($_POST['kullanici_adi'] ?? '');
    $sifre = $_POST['sifre'] ?? '';

    if (empty($kullaniciAdi) || empty($sifre)) {
        $hata = "Lütfen kullanıcı adı ve şifrenizi girin.";
    } else {
        $sorgu = $pdo->prepare("SELECT * FROM admin_kullanicilar WHERE kullanici_adi = ?");
        $sorgu->execute([$kullaniciAdi]);
        $admin = $sorgu->fetch(PDO::FETCH_ASSOC);

        if ($admin && hash_equals($admin['sifre'], hash('sha256', $sifre))) {
            unset($_SESSION['hatali_giris'], $_SESSION['kilit_bitis']);
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_ad'] = $admin['ad_soyad'];
            header("Location: index.php");
            exit;
        } else {
            $hataliSayisi++;
            $_SESSION['hatali_giris'] = $hataliSayisi;
            if ($hataliSayisi >= 5) {
                $_SESSION['kilit_bitis'] = time() + 60;
                $_SESSION['hatali_giris'] = 0;
                $hata = "5 kez hatalı giriş yaptınız. Güvenlik nedeniyle 60 saniye beklemelisiniz.";
            } else {
                $kalanHak = 5 - $hataliSayisi;
                $hata = "Kullanıcı adı veya şifre hatalı! (Kalan deneme hakkı: $kalanHak)";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetici Girişi | Alis Entegre</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="login-kapsayici">
        <div class="login-kutu">
            <img src="../assets/images/logo.png" alt="Alis Entegre" style="height: 55px; margin-bottom: 15px;">
            <h2>Yönetim Paneli Girişi</h2>

            <?php if ($hata): ?>
                <div class="mesaj-hata"><?php echo htmlspecialchars($hata); ?></div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="form-grup" style="text-align: left;">
                    <label for="kullanici_adi">Kullanıcı Adı</label>
                    <input type="text" id="kullanici_adi" name="kullanici_adi" required>
                </div>
                <div class="form-grup" style="text-align: left;">
                    <label for="sifre">Şifre</label>
                    <input type="password" id="sifre" name="sifre" required>
                </div>
                <button type="submit" class="buton" style="width: 100%; border: none; cursor: pointer;">
                    Giriş Yap
                </button>
            </form>

            <p style="margin-top: 18px; font-size: 13px;">
                <a href="../index.php" style="color: #6b7280; text-decoration: none;">&larr; Ana Siteye Dön</a>
            </p>
        </div>
    </div>
</body>
</html>