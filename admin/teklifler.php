<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

require_once '../includes/db.php';

$basari = "";

// Durumu "Dönüş Yapıldı" olarak güncelle
if (isset($_GET['tamamla']) && is_numeric($_GET['tamamla'])) {
    $id = (int)$_GET['tamamla'];
    $guncelle = $pdo->prepare("UPDATE teklif_talepleri SET durum = 'Dönüş Yapıldı' WHERE id = ?");
    if ($guncelle->execute([$id])) {
        $basari = "Talep 'Dönüş Yapıldı' olarak işaretlendi.";
    }
}

// Talebi sil
if (isset($_GET['sil']) && is_numeric($_GET['sil'])) {
    $silId = (int)$_GET['sil'];
    $sil = $pdo->prepare("DELETE FROM teklif_talepleri WHERE id = ?");
    if ($sil->execute([$silId])) {
        $basari = "Teklif talebi silindi.";
    }
}

// Excel (CSV) Dışa Aktarma
if (isset($_GET['indir']) && $_GET['indir'] === 'csv') {
    $tumTalepler = $pdo->query("SELECT * FROM teklif_talepleri ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
    $dosyaAdi = "teklif-talepleri-" . date("Y-m-d") . ".csv";

    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $dosyaAdi . '"');

    $cikti = fopen('php://output', 'w');
    fprintf($cikti, chr(0xEF).chr(0xBB).chr(0xBF));

    fputcsv($cikti, ['Tarih', 'Ad Soyad', 'Telefon', 'E-posta', 'Ürün / Konu', 'Mesaj', 'Durum'], ';');
    foreach ($tumTalepler as $satir) {
        fputcsv($cikti, [
            date("d.m.Y H:i", strtotime($satir['tarih'])),
            $satir['ad_soyad'],
            $satir['telefon'],
            $satir['eposta'],
            $satir['urun_ilgisi'] ?: '-',
            $satir['mesaj'],
            $satir['durum'] ?: 'Yeni'
        ], ';');
    }
    fclose($cikti);
    exit;
}

// Durum Filtresi
$durumFiltre = $_GET['durum'] ?? 'tumu';

if ($durumFiltre === 'yeni') {
    $talepler = $pdo->query("SELECT * FROM teklif_talepleri WHERE durum != 'Dönüş Yapıldı' OR durum IS NULL ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
} elseif ($durumFiltre === 'tamam') {
    $talepler = $pdo->query("SELECT * FROM teklif_talepleri WHERE durum = 'Dönüş Yapıldı' ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
} else {
    $durumFiltre = 'tumu';
    $talepler = $pdo->query("SELECT * FROM teklif_talepleri ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teklif Talepleri | Alis Entegre</title>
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
                <a href="teklifler.php" style="color: #ffffff;">Teklif Talepleri</a>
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

        <div class="form-kutu">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 18px;">
                <h3 style="margin-bottom: 0;">Gelen Teklif ve İletişim Talepleri (<?php echo count($talepler); ?>)</h3>
                <a href="teklifler.php?indir=csv" class="buton" style="background-color: #059669; padding: 9px 16px; font-size: 14px;">
                    Excel (CSV) İndir
                </a>
            </div>

            <div class="filtre-alani" style="justify-content: flex-start; margin-bottom: 20px;">
                <a href="teklifler.php" class="filtre-buton <?php echo $durumFiltre === 'tumu' ? 'aktif' : ''; ?>">Tümü</a>
                <a href="teklifler.php?durum=yeni" class="filtre-buton <?php echo $durumFiltre === 'yeni' ? 'aktif' : ''; ?>">Bekleyen (Yeni)</a>
                <a href="teklifler.php?durum=tamam" class="filtre-buton <?php echo $durumFiltre === 'tamam' ? 'aktif' : ''; ?>">Dönüş Yapıldı</a>
            </div>

            <?php if (count($talepler) > 0): ?>
                <div style="overflow-x: auto;">
                    <table class="admin-tablo">
                        <thead>
                            <tr>
                                <th>Tarih</th>
                                <th>Müşteri</th>
                                <th>İletişim</th>
                                <th>Ürün / Konu</th>
                                <th>Mesaj</th>
                                <th>Durum</th>
                                <th>İşlem</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($talepler as $t): ?>
                                <tr>
                                    <td style="white-space: nowrap; font-size: 12px; color: #6b7280;">
                                        <?php echo date("d.m.Y H:i", strtotime($t['tarih'])); ?>
                                    </td>
                                    <td><strong><?php echo htmlspecialchars($t['ad_soyad']); ?></strong></td>
                                    <td>
                                        <?php echo htmlspecialchars($t['telefon']); ?><br>
                                        <span style="font-size: 12px; color: #6b7280;"><?php echo htmlspecialchars($t['eposta']); ?></span>
                                    </td>
                                    <td><?php echo htmlspecialchars($t['urun_ilgisi'] ?: '-'); ?></td>
                                    <td style="max-width: 240px;"><?php echo nl2br(htmlspecialchars($t['mesaj'])); ?></td>
                                    <td>
                                        <?php if ($t['durum'] === 'Dönüş Yapıldı'): ?>
                                            <span class="durum-tamam">Dönüş Yapıldı</span>
                                        <?php else: ?>
                                            <span class="durum-yeni">Yeni</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="white-space: nowrap;">
                                        <?php if ($t['durum'] !== 'Dönüş Yapıldı'): ?>
                                            <a href="teklifler.php?tamamla=<?php echo $t['id']; ?>" class="onay-link">Dönüş Yapıldı</a> |
                                        <?php endif; ?>
                                        <a href="teklifler.php?sil=<?php echo $t['id']; ?>" 
                                           class="sil-link" 
                                           onclick="return confirm('Bu talebi silmek istediğinize emin misiniz?');">Sil</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p style="color: #6b7280; margin-top: 10px;">Bu filtrede gösterilecek teklif talebi bulunmuyor.</p>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>