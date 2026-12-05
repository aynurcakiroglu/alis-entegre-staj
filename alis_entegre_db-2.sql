-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Anamakine: localhost
-- Üretim Zamanı: 03 Ara 2026, 17:13:48
-- Sunucu sürümü: 10.11.19-MariaDB
-- PHP Sürümü: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `alis_entegre_db`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `admin_kullanicilar`
--

CREATE TABLE `admin_kullanicilar` (
  `id` int(11) NOT NULL,
  `kullanici_adi` varchar(50) NOT NULL,
  `sifre` varchar(255) NOT NULL,
  `ad_soyad` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

--
-- Tablo döküm verisi `admin_kullanicilar`
--

INSERT INTO `admin_kullanicilar` (`id`, `kullanici_adi`, `sifre`, `ad_soyad`) VALUES
(1, 'admin', '8ff77aeddcf47d5ceea8af5700a1ab24db0e07703e5f497977baeb17548f5b3a', 'Alis Entegre Yönetici');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `kategoriler`
--

CREATE TABLE `kategoriler` (
  `id` int(11) NOT NULL,
  `kategori_adi` varchar(100) NOT NULL,
  `aciklama` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

--
-- Tablo döküm verisi `kategoriler`
--

INSERT INTO `kategoriler` (`id`, `kategori_adi`, `aciklama`) VALUES
(1, 'Mutfak Dolabı', 'Ölçüye özel, modern ve kullanışlı mutfak dolabı tasarımları.'),
(2, 'Banyo Dolabı', 'Neme dayanıklı, modern ve fonksiyonel banyo dolabı modelleri.'),
(3, 'Yatak Odası Gardırobu', 'Sürgülü ve kapaklı, geniş depolama alanlı gardırop sistemleri.'),
(4, 'TV Ünitesi', 'Oturma odalarına özel şık ve modüler TV ünitesi tasarımları.'),
(5, 'Özel Tasarım Üretimler', 'Kahve köşesi, vestiyer, kitaplık gibi müşteri isteğine ve mekana göre özel tasarlanan mobilyalar.');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `teklif_talepleri`
--

CREATE TABLE `teklif_talepleri` (
  `id` int(11) NOT NULL,
  `ad_soyad` varchar(100) NOT NULL,
  `telefon` varchar(20) NOT NULL,
  `eposta` varchar(100) DEFAULT NULL,
  `urun_ilgisi` varchar(150) DEFAULT NULL,
  `mesaj` text NOT NULL,
  `tarih` timestamp NULL DEFAULT current_timestamp(),
  `durum` varchar(30) DEFAULT 'Yeni'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `urunler`
--

CREATE TABLE `urunler` (
  `id` int(11) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `urun_adi` varchar(150) NOT NULL,
  `olculer` varchar(100) DEFAULT NULL,
  `malzeme` varchar(100) DEFAULT NULL,
  `aciklama` text DEFAULT NULL,
  `gorsel` varchar(255) DEFAULT NULL,
  `eklenme_tarihi` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

--
-- Tablo döküm verisi `urunler`
--

INSERT INTO `urunler` (`id`, `kategori_id`, `urun_adi`, `olculer`, `malzeme`, `aciklama`, `gorsel`, `eklenme_tarihi`) VALUES
(6, 2, 'Sofya', '', '', 'Ölçülerinize uygun hazırlanır.', 'urun_1796250118.png', '2026-12-02 22:21:58'),
(7, 2, 'Sofya - Beyaz', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796309347.png', '2026-12-03 14:49:07'),
(8, 2, 'Paris - Beyaz', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796309394.png', '2026-12-03 14:49:54'),
(9, 2, 'Paris - Antrasit', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796309429.png', '2026-12-03 14:50:29'),
(10, 2, 'Lida - Vizon', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796309520.png', '2026-12-03 14:52:00'),
(11, 2, 'Lida - Beyaz', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796309591.png', '2026-12-03 14:53:11'),
(12, 2, 'Bakü - Vizon', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796309630.png', '2026-12-03 14:53:50'),
(13, 2, 'Bakü - Antrasit', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796309659.png', '2026-12-03 14:54:19'),
(14, 2, 'Bakü - Beyaz', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796309684.png', '2026-12-03 14:54:44'),
(15, 2, 'Sidney - Beyaz', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796309712.png', '2026-12-03 14:55:12'),
(16, 2, 'Sidney - Antrasit', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796309740.png', '2026-12-03 14:55:40'),
(17, 2, 'Montana - Beyaz', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796309827.png', '2026-12-03 14:57:07'),
(18, 2, 'Montane - Vizon', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796309856.png', '2026-12-03 14:57:36'),
(19, 2, 'Montana - Antrasit', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796309884.png', '2026-12-03 14:58:04'),
(20, 2, 'Dubai - Beyaz', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796309912.png', '2026-12-03 14:58:32'),
(21, 2, 'Dubai - Beyaz', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796309937.png', '2026-12-03 14:58:57'),
(22, 2, 'Kansas - Antrasit', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796310063.png', '2026-12-03 15:01:03'),
(23, 2, 'Aydos - Bej', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796310103.png', '2026-12-03 15:01:43'),
(24, 2, 'Florida', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796310124.png', '2026-12-03 15:02:04'),
(25, 2, 'Alberta - Antrasit', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796310146.png', '2026-12-03 15:02:26'),
(26, 2, 'Olivet - Antrasit', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796310175.png', '2026-12-03 15:02:55'),
(27, 2, 'Dublin - Antrasit', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796310209.png', '2026-12-03 15:03:29'),
(28, 2, 'Aral - Beyaz', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796310235.png', '2026-12-03 15:03:55'),
(29, 2, 'Galler - Antrasit', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796310268.png', '2026-12-03 15:04:28'),
(30, 2, 'Oslo- Beyaz', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796310299.png', '2026-12-03 15:04:59'),
(31, 2, 'Astara - Beyaz', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796310327.png', '2026-12-03 15:05:27'),
(32, 2, 'Alaska - Vizon', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796310353.png', '2026-12-03 15:05:53'),
(33, 2, 'Alaska - Beyaz', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796310372.png', '2026-12-03 15:06:12'),
(34, 2, 'Alaska - Antrasit', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796310402.png', '2026-12-03 15:06:42'),
(35, 2, 'Versay - Antrasit', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796310434.png', '2026-12-03 15:07:14'),
(36, 2, 'Versay - Beyaz', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796310454.png', '2026-12-03 15:07:34'),
(37, 2, 'Atina - Beyaz', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796310485.png', '2026-12-03 15:08:05'),
(38, 2, 'Riga - Beyaz', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796310504.png', '2026-12-03 15:08:24'),
(39, 2, 'Tokyo - Beyaz', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796310539.png', '2026-12-03 15:08:59'),
(40, 2, 'Berlin - Antrasit', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796310564.png', '2026-12-03 15:09:24'),
(41, 2, 'Berlin - Beyaz', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796310585.png', '2026-12-03 15:09:45'),
(42, 2, 'Hawaii - Antrasit', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796310765.png', '2026-12-03 15:12:45'),
(43, 2, 'Hawaii - Beyaz', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796310785.png', '2026-12-03 15:13:05'),
(44, 2, 'Münih - Beyaz', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796310806.png', '2026-12-03 15:13:26'),
(45, 2, 'Münih - Antrasit', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796310829.png', '2026-12-03 15:13:49'),
(46, 2, 'Milot - Beyaz', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796310852.png', '2026-12-03 15:14:12'),
(47, 2, 'Milot - Vizon', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796310881.png', '2026-12-03 15:14:41'),
(48, 2, 'Bristol - Beyaz', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796310905.png', '2026-12-03 15:15:05'),
(49, 2, 'Bristol - Vizon', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796310928.png', '2026-12-03 15:15:28'),
(50, 2, 'Baden - Beyaz', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796310964.png', '2026-12-03 15:16:04'),
(51, 2, 'Baden - Vizon', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796310995.png', '2026-12-03 15:16:35'),
(52, 2, 'Tiran - Beyaz', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796311022.png', '2026-12-03 15:17:02'),
(53, 2, 'Tiran - Antrasit', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796311041.png', '2026-12-03 15:17:21'),
(54, 2, 'Sevilla - Beyaz', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796311065.png', '2026-12-03 15:17:45'),
(55, 2, 'Nokia - Beyaz', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796311091.png', '2026-12-03 15:18:11'),
(56, 2, 'Köln - Antrasit', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796311123.png', '2026-12-03 15:18:43'),
(57, 2, 'Köln - Vizon', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796311148.png', '2026-12-03 15:19:08'),
(58, 2, 'Floransa - Yeşil', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796311188.png', '2026-12-03 15:19:48'),
(59, 2, 'Selanik - Beyaz', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796311212.png', '2026-12-03 15:20:12'),
(60, 2, 'Selanik - Gri', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796311239.png', '2026-12-03 15:20:39'),
(61, 2, 'Aries - Beyaz', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796311268.png', '2026-12-03 15:21:08'),
(62, 2, 'Nevada - Beyaz', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796311297.png', '2026-12-03 15:21:37'),
(63, 2, 'Londra - Beyaz', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796311320.png', '2026-12-03 15:22:00'),
(64, 2, 'Londra - Haki', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796311341.png', '2026-12-03 15:22:21'),
(65, 2, 'Roma - Antrasit', '', '', 'Ölçülerinize özel olarak hazırlanır.', 'urun_1796311371.png', '2026-12-03 15:22:51'),
(66, 2, 'Roma - Beyaz', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796311454.png', '2026-12-03 15:24:14'),
(67, 2, 'Napoli - Beyaz', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796311481.png', '2026-12-03 15:24:41'),
(68, 2, 'Napoli - Antrasit', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796311501.png', '2026-12-03 15:25:01'),
(69, 2, 'Roma 2 - Beyaz', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796311546.png', '2026-12-03 15:25:46'),
(70, 2, 'İzmir - Antrasit', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796311579.png', '2026-12-03 15:26:19'),
(71, 2, 'İzmir - Beyaz', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796311600.png', '2026-12-03 15:26:40'),
(72, 2, 'Astana - Antrasit', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796311626.png', '2026-12-03 15:27:06'),
(73, 2, 'Teksas - Beyaz', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796311650.png', '2026-12-03 15:27:30'),
(74, 2, 'Dakota - Vizon', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796311678.png', '2026-12-03 15:27:58'),
(75, 2, 'Venedik - Antrasit', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796311704.png', '2026-12-03 15:28:24'),
(76, 2, 'Venedik - Beyaz', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796311725.png', '2026-12-03 15:28:45'),
(77, 2, 'Arizona - Antrasit', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796311751.png', '2026-12-03 15:29:11'),
(78, 2, 'Arizona - Beyaz', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796311772.png', '2026-12-03 15:29:32'),
(79, 2, 'Arizona 2 - Beyaz', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796311796.png', '2026-12-03 15:29:56'),
(80, 2, 'Kaliforniya - Beyaz', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796311821.png', '2026-12-03 15:30:21'),
(81, 2, 'Milano - Antrasit', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796311849.png', '2026-12-03 15:30:49'),
(82, 2, 'Milano - Beyaz', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796311871.png', '2026-12-03 15:31:11'),
(83, 2, 'Victorya - Vizon', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796311895.png', '2026-12-03 15:31:35'),
(84, 2, 'İndiana - Beyaz', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796311931.png', '2026-12-03 15:32:11'),
(85, 2, 'İstanbul - Beyaz', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796311955.png', '2026-12-03 15:32:35'),
(86, 2, 'İstanbul - Antrasit', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796311976.png', '2026-12-03 15:32:56'),
(87, 2, 'Bulut - Beyaz', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796311999.png', '2026-12-03 15:33:19'),
(88, 2, 'Bulut - Antrasit', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796312034.png', '2026-12-03 15:33:54'),
(89, 2, 'Arte - Antrasit', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796312059.png', '2026-12-03 15:34:19'),
(90, 2, 'Arte - Beyaz', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796312081.png', '2026-12-03 15:34:41'),
(91, 2, 'Arte - Vizon', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796312099.png', '2026-12-03 15:34:59'),
(92, 2, 'Anka - Vizon', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796312121.png', '2026-12-03 15:35:21'),
(93, 2, 'Anka - Beyaz', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796312144.png', '2026-12-03 15:35:44'),
(94, 1, 'Bella - Beyaz', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796312204.png', '2026-12-03 15:36:44'),
(95, 1, 'Bella - Antrasit', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796312223.png', '2026-12-03 15:37:03'),
(96, 5, 'Çamaşır Makinesi Dolabı - Vizon', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796312275.png', '2026-12-03 15:37:55'),
(97, 5, 'Çamaşır Makinesi Dolabı - Vizon', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796312344.png', '2026-12-03 15:39:04'),
(98, 5, 'Çamaşır Makinesi Dolabı - Antrasit', '', '', 'Ölçülerinize göre özel olarak hazırlanır.', 'urun_1796312380.png', '2026-12-03 15:39:40');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `admin_kullanicilar`
--
ALTER TABLE `admin_kullanicilar`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kullanici_adi` (`kullanici_adi`);

--
-- Tablo için indeksler `kategoriler`
--
ALTER TABLE `kategoriler`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `teklif_talepleri`
--
ALTER TABLE `teklif_talepleri`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `urunler`
--
ALTER TABLE `urunler`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `admin_kullanicilar`
--
ALTER TABLE `admin_kullanicilar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `kategoriler`
--
ALTER TABLE `kategoriler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Tablo için AUTO_INCREMENT değeri `teklif_talepleri`
--
ALTER TABLE `teklif_talepleri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `urunler`
--
ALTER TABLE `urunler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=99;

--
-- Dökümü yapılmış tablolar için kısıtlamalar
--

--
-- Tablo kısıtlamaları `urunler`
--
ALTER TABLE `urunler`
  ADD CONSTRAINT `urunler_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategoriler` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
