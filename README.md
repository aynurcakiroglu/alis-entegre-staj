# Alis Entegre Kurumsal Web Sitesi ve Yönetim Paneli

**Alis Entegre Ağaç Sanayi ve Ticaret Limited Şirketi** (Kavak / Samsun) için geliştirilmiş dinamik ürün kataloğu, teklif toplama ve yönetim paneli sistemi.

## Kullanılan Teknolojiler
- **Ön Yüz (Frontend):** HTML5, CSS3 (Responsive & Print CSS), JavaScript (Mobil Menü, SSS Akordiyon, Lightbox, Canlı Form Doğrulama)
- **Arka Yüz (Backend):** PHP 8+ (PDO)
- **Veritabanı:** MySQL (`alis_entegre_db`)

## Veritabanı Tabloları
1. `kategoriler`: Ürün grupları (Mutfak Dolabı, Banyo Dolabı, Yatak Odası Gardırobu, TV Ünitesi, Özel Tasarım Üretimler)
2. `urunler`: Ürün bilgileri ve görseller (`kategori_id` ile `kategoriler` tablosuna bağlı)
3. `teklif_talepleri`: Müşteri iletişim ve fiyat teklifi talepleri (`durum` takibi dahil)
4. `admin_kullanicilar`: SHA-256 şifreli yönetici hesapları

## Ziyaretçi Sayfaları
- `index.php`: Karşılama alanı, kategoriler, son eklenen modeller, 4 adımlı üretim süreci
- `urunler.php`: Kategoriye göre filtreleme, canlı arama ve PDF katalog erişimi
- `urun-detay.php`: Ürün detayları, görsel büyütme (Lightbox), teklif/WhatsApp butonları ve benzer modeller
- `hakkimizda.php`: Firma tanıtımı, vizyon-misyon ve akordiyonlu SSS bölümü
- `iletisim.php`: CSRF korumalı ve doğrulamalı teklif formu, Kavak/Samsun Google Haritası
- `404.php`: Özel sayfa bulunamadı ekranı

## Yönetim Paneli (`admin/`)
- `login.php` & `logout.php`: Oturum yönetimi ve 5 hatalı denemede 60 saniye kilitleme
- `index.php`: Özet istatistikler ve son 5 teklif
- `kategoriler.php`: Kategori ekleme, düzenleme ve güvenli silme
- `urunler.php` & `urun-duzenle.php`: Fotoğraflı ürün CRUD, arama/filtre ve görsel temizliği
- `teklifler.php`: Durum filtreleme, durum güncelleme ve Excel (CSV) dışa aktarma
- `maliyet.php`: Proje maliyet/teklif hesaplayıcı, Excel (CSV) ve Yazdır/PDF çıktısı
- `sifre-degistir.php`: Yönetici şifre güncelleme

## Güvenlik ve SEO
- PDO Prepared Statements (SQL Injection koruması)
- `htmlspecialchars()` çıktıları (XSS koruması)
- İletişim formunda CSRF token doğrulaması
- `.htaccess` ile dizin listeleme engeli (`Options -Indexes`) ve özel 404 yönlendirmesi
- `robots.txt`, `sitemap.xml` ve sayfa bazlı dinamik SEO meta etiketleri