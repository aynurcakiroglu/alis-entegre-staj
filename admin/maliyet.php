<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$projeAdi = trim($_POST['proje_adi'] ?? '');
$malzeme = (float)($_POST['malzeme'] ?? 0);
$aksesuar = (float)($_POST['aksesuar'] ?? 0);
$iscilik = (float)($_POST['iscilik'] ?? 0);
$nakliye = (float)($_POST['nakliye'] ?? 0);
$karOrani = (float)($_POST['kar_orani'] ?? 25);
$kdvOrani = (float)($_POST['kdv_orani'] ?? 20);

$toplamMaliyet = $malzeme +$aksesuar + $iscilik +$nakliye;
$karTutari =$toplamMaliyet * ($karOrani / 100);$kdvHaricFiyat = $toplamMaliyet +$karTutari;
$kdvTutari =$kdvHaricFiyat * ($kdvOrani / 100);$genelToplam = $kdvHaricFiyat +$kdvTutari;

// Excel (CSV) olarak indir butonuna basıldıysa
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['csv_indir'])) {$dosyaAdi = "maliyet-hesabi-" . date("Y-m-d") . ".csv";
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $dosyaAdi . '"');

    $cikti = fopen('php://output', 'w');
    // Excel'de Türkçe karakterlerin düzgün görünmesi için UTF-8 BOM
    fprintf($cikti, chr(0xEF).chr(0xBB).chr(0xBF));

    fputcsv($cikti, ['Alis Entegre - Proje Maliyet ve Teklif Tablosu'], ';');
    fputcsv($cikti, ['Proje / Ürün Adı', $projeAdi ?: 'Belirtilmedi'], ';');
    fputcsv($cikti, ['Tarih', date("d.m.Y H:i")], ';');
    fputcsv($cikti, [''], ';');
    fputcsv($cikti, ['Gider / Kalem', 'Tutar / Oran'], ';');
    fputcsv($cikti, ['Dışarıdan Alınan Malzeme (MDF / Suntalam / Lake)', number_format($malzeme, 2, ',', '.') . ' TL'], ';');
    fputcsv($cikti, ['Aksesuar / Hırdavat (Menteşe / Ray / Kulp)', number_format($aksesuar, 2, ',', '.') . ' TL'], ';');
    fputcsv($cikti, ['Atölye İşçiliği ve Montaj', number_format($iscilik, 2, ',', '.') . ' TL'], ';');
    fputcsv($cikti, ['Nakliye / Sevkiyat', number_format($nakliye, 2, ',', '.') . ' TL'], ';');
    fputcsv($cikti, ['Toplam Üretim Maliyeti', number_format($toplamMaliyet, 2, ',', '.') . ' TL'], ';');
    fputcsv($cikti, ['Kâr Marjı (%' . $karOrani . ')', number_format($karTutari, 2, ',', '.') . ' TL'], ';');
    fputcsv($cikti, ['KDV Hariç Teklif Fiyatı', number_format($kdvHaricFiyat, 2, ',', '.') . ' TL'], ';');
    fputcsv($cikti, ['KDV (%' . $kdvOrani . ')', number_format($kdvTutari, 2, ',', '.') . ' TL'], ';');
    fputcsv($cikti, ['KDV Dahil Genel Toplam', number_format($genelToplam, 2, ',', '.') . ' TL'], ';');

    fclose($cikti);
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maliyet Hesaplama | Alis Entegre</title>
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
                <a href="maliyet.php" style="color: #ffffff;">Maliyet Hesapla</a>
                <a href="sifre-degistir.php" style="color: #d1d5db;">Şifre Değiştir</a>
                <a href="../index.php" target="_blank" style="color: #d1d5db;">Siteyi Gör</a>
                <a href="logout.php" style="color: #fca5a5;">Çıkış Yap</a>
            </nav>
        </div>
    </header>

    <main class="container" style="margin-top: 30px; margin-bottom: 50px;">
        <div class="iletisim-izgara">
            <div class="form-kutu">
                <h3>Proje Maliyet &amp; Teklif Hesaplayıcı</h3>
                <form method="POST" action="maliyet.php">
                    <div class="form-grup">
                        <label for="proje_adi">Proje / Müşteri Adı</label>
                        <input type="text" id="proje_adi" name="proje_adi" value="<?php echo htmlspecialchars($projeAdi); ?>" placeholder="Örn: Ahmet Bey - Mutfak Dolabı">
                    </div>

                    <div class="admin-form-izgara">
                        <div class="form-grup">
                            <label for="malzeme">Dışarıdan Alınan Malzeme (TL)</label>
                            <input type="number" step="0.01" min="0" id="malzeme" name="malzeme" value="<?php echo $malzeme; ?>">
                        </div>
                        <div class="form-grup">
                            <label for="aksesuar">Aksesuar / Hırdavat (TL)</label>
                            <input type="number" step="0.01" min="0" id="aksesuar" name="aksesuar" value="<?php echo $aksesuar; ?>">
                        </div>
                        <div class="form-grup">
                            <label for="iscilik">Atölye İşçiliği ve Montaj (TL)</label>
                            <input type="number" step="0.01" min="0" id="iscilik" name="iscilik" value="<?php echo $iscilik; ?>">
                        </div>
                        <div class="form-grup">
                            <label for="nakliye">Nakliye / Sevkiyat (TL)</label>
                            <input type="number" step="0.01" min="0" id="nakliye" name="nakliye" value="<?php echo $nakliye; ?>">
                        </div>
                        <div class="form-grup">
                            <label for="kar_orani">Kâr Marjı (%)</label>
                            <input type="number" step="0.1" min="0" id="kar_orani" name="kar_orani" value="<?php echo $karOrani; ?>">
                        </div>
                        <div class="form-grup">
                            <label for="kdv_orani">KDV Oranı (%)</label>
                            <input type="number" step="0.1" min="0" id="kdv_orani" name="kdv_orani" value="<?php echo $kdvOrani; ?>">
                        </div>
                    </div>

                    <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 10px;">
                        <button type="submit" name="hesapla" class="buton" style="border: none; cursor: pointer; flex: 1;">
                            Hesapla
                        </button>
                        <button type="button" onclick="window.print()" class="buton" style="border: none; cursor: pointer; background-color: #1f2937; flex: 1;">
    Yazdır / PDF
</button>
                        <button type="submit" name="csv_indir" class="buton" style="border: none; cursor: pointer; background-color: #059669; flex: 1;">
                            Excel (CSV) İndir
                        </button>
                    </div>
                </form>
            </div>

            <div class="iletisim-bilgi-kutu">
                <div class="print-baslik">
    <img src="../assets/images/logo.png" alt="Alis Entegre" style="height: 50px; margin-bottom: 8px;">
    <p style="font-size: 13px; color: #4b5563;">Alis Entegre Ağaç Sanayi ve Ticaret Ltd. Şti. — Kavak / Samsun</p>
    <hr style="margin: 12px 0; border: none; border-top: 1px solid #e5e7eb;">
    <?php if (!empty($projeAdi)): ?>
        <p><strong>Proje / Müşteri:</strong> <?php echo htmlspecialchars($projeAdi); ?></p>
    <?php endif; ?>
</div>
                <h3>Hesaplama Özeti</h3>
                <p><strong>Toplam Üretim Maliyeti:</strong> <?php echo number_format($toplamMaliyet, 2, ',', '.'); ?> TL</p>
                <p><strong>Kâr Payı (%<?php echo $karOrani; ?>):</strong> <?php echo number_format($karTutari, 2, ',', '.'); ?> TL</p>
                <p><strong>KDV Hariç Teklif Fiyatı:</strong> <?php echo number_format($kdvHaricFiyat, 2, ',', '.');