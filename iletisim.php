<?php
session_start();
require_once 'includes/db.php';
$sayfaBasligi = "İletişim ve Teklif Al | Alis Entegre";
$sayfaAciklama = "Ölçüye özel mobilya tasarımlarımız için Alis Entegre ile iletişime geçin ve fiyat teklifi alın.";
require_once 'includes/header.php';

// CSRF güvenlik anahtarı oluştur
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$basariMesaji = "";
$hataMesaji = "";

// Ürün detay sayfasından gelindiyse ürün adını otomatik al
$seciliUrun = isset($_GET['urun']) ? trim($_GET['urun']) : "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $gelenToken = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $gelenToken)) {
        $hataMesaji = "Güvenlik doğrulaması başarısız oldu. Lütfen sayfayı yenileyip tekrar deneyin.";
    } else {
        $adSoyad = trim($_POST['ad_soyad'] ?? '');
        $telefon = trim($_POST['telefon'] ?? '');
        $eposta = trim($_POST['eposta'] ?? '');
        $urunIlgisi = trim($_POST['urun_ilgisi'] ?? '');
        $mesaj = trim($_POST['mesaj'] ?? '');

        // Telefon içindeki sadece rakamları say
        $sadeceRakam = preg_replace('/[^0-9]/', '', $telefon);

        if (mb_strlen($adSoyad) < 3) {
            $hataMesaji = "Lütfen geçerli bir Ad Soyad girin (en az 3 karakter).";
        } elseif (strlen($sadeceRakam) < 10 || strlen($sadeceRakam) > 13) {
            $hataMesaji = "Lütfen geçerli bir telefon numarası girin (ör. 05XX XXX XX XX).";
        } elseif (!empty($eposta) && !filter_var($eposta, FILTER_VALIDATE_EMAIL)) {
            $hataMesaji = "Lütfen geçerli bir e-posta adresi girin.";
        } elseif (mb_strlen($mesaj) < 10) {
            $hataMesaji = "Lütfen mesajınızı veya ölçü detaylarınızı en az 10 karakter olacak şekilde yazın.";
        } else {
            $ekle = $pdo->prepare("
                INSERT INTO teklif_talepleri (ad_soyad, telefon, eposta, urun_ilgisi, mesaj) 
                VALUES (?, ?, ?, ?, ?)
            ");
            $sonuc = $ekle->execute([$adSoyad, $telefon, $eposta, $urunIlgisi, $mesaj]);

            if ($sonuc) {
                $basariMesaji = "Teklif talebiniz başarıyla alındı! Alis Entegre ekibimiz en kısa sürede size dönüş yapacaktır.";
                $seciliUrun = "";
                // Başarılı gönderim sonrası token'ı yenile
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            } else {
                $hataMesaji = "Kayıt sırasında bir sorun oluştu, lütfen tekrar deneyin.";
            }
        }
    }
}
?>

<div class="bolum-baslik">
    <h2>İletişim ve Teklif Al</h2>
    <p>Ölçüye özel mobilya tasarımlarımız için bizimle iletişime geçin veya hemen teklif isteyin.</p>
</div>

<div class="iletisim-izgara">
    <div class="form-kutu">
        <h3>Teklif &amp; İletişim Formu</h3>

        <?php if ($basariMesaji): ?>
            <div class="mesaj-basari"><?php echo htmlspecialchars($basariMesaji); ?></div>
        <?php endif; ?>

        <?php if ($hataMesaji): ?>
            <div class="mesaj-hata"><?php echo htmlspecialchars($hataMesaji); ?></div>
        <?php endif; ?>

        <form method="POST" action="iletisim.php" id="teklifFormu">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

            <div class="form-grup">
                <label for="ad_soyad">Ad Soyad *</label>
                <input type="text" id="ad_soyad" name="ad_soyad" required placeholder="Örn: Ahmet Yılmaz">
            </div>

            <div class="form-grup">
                <label for="telefon">Telefon Numarası *</label>
                <input type="text" id="telefon" name="telefon" required placeholder="Örn: 05XX XXX XX XX">
            </div>

            <div class="form-grup">
                <label for="eposta">E-posta Adresi</label>
                <input type="email" id="eposta" name="eposta" placeholder="ornek@mail.com">
            </div>

            <div class="form-grup">
                <label for="urun_ilgisi">İlgilendiğiniz Ürün / Konu</label>
                <input type="text" id="urun_ilgisi" name="urun_ilgisi" 
                       value="<?php echo htmlspecialchars($seciliUrun); ?>" 
                       placeholder="Örn: Mutfak Dolabı, Kahve Köşesi...">
            </div>

            <div class="form-grup">
                <label for="mesaj">Ölçü, Malzeme Tercihi ve Mesajınız *</label>
                <textarea id="mesaj" name="mesaj" rows="4" required placeholder="İstediğiniz ölçüleri veya detayları kısaca yazabilirsiniz..."></textarea>
            </div>

            <button type="submit" class="buton" style="border: none; cursor: pointer; width: 100%;">
                Teklif Talebi Gönder
            </button>
        </form>
    </div>

    <div class="iletisim-bilgi-kutu">
        <h3>Alis Entegre İletişim</h3>
        <p><strong>Ünvan:</strong> Alis Entegre Ağaç Sanayi ve Ticaret Limited Şirketi</p>
        <p><strong>Adres:</strong> Yaşar Doğu Mahallesi Şerif Karagöz Sokak No: 118, 55850 Kavak / Samsun</p>
        <p><strong>E-posta:</strong> alisentegre@gmail.com</p>
        <p><strong>Hizmet Yapısı:</strong> Banyo, Mutfak ve Özel Tasarım — Toptan &amp; Perakende Satış</p>
        <div class="bilgi-notu">
            Standart modellerimizin yanı sıra kahve köşesi, vestiyer, gömme dolap, yemek/genç odası ve mekana özel üretim talepleriniz için yan taraftaki formdan bize ulaşabilirsiniz.
        </div>
    </div>
</div>

<section class="harita-kutu">
    <h3>Atölye ve Konumumuz (Kavak / Samsun)</h3>
    <iframe 
        src="https://maps.google.com/maps?q=Ya%C5%9Far%20Do%C4%9Fu%20Mahallesi%20%C5%9Eerif%20Karag%C3%B6z%20Sokak%20No%3A118%20Kavak%20Samsun&t=&z=15&ie=UTF8&iwloc=&output=embed"
        width="100%" 
        height="340" 
        style="border:0; border-radius: 8px;" 
        allowfullscreen="" 
        loading="lazy">
    </iframe>
</section>

<?php
require_once 'includes/footer.php';
?>