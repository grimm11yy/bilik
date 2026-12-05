
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `bilik` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `bilik`;
DROP TABLE IF EXISTS `fasilitas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fasilitas` (
  `kodeFasilitas` varchar(10) NOT NULL,
  `namaFasilitas` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`kodeFasilitas`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `fasilitas` DISABLE KEYS */;
INSERT INTO `fasilitas` VALUES ('F01','AC','2026-12-04 20:54:44','2026-12-04 20:54:44');
INSERT INTO `fasilitas` VALUES ('F02','Kamar mandi dalam','2026-12-04 20:54:45','2026-12-04 20:54:45');
INSERT INTO `fasilitas` VALUES ('F03','Wi-Fi','2026-12-04 20:54:45','2026-12-04 20:54:45');
INSERT INTO `fasilitas` VALUES ('F04','Kasur & lemari','2026-12-04 20:54:45','2026-12-04 20:54:45');
INSERT INTO `fasilitas` VALUES ('F05','Meja belajar','2026-12-04 20:54:45','2026-12-04 20:54:45');
INSERT INTO `fasilitas` VALUES ('F06','Water heater','2026-12-04 20:54:45','2026-12-04 20:54:45');
/*!40000 ALTER TABLE `fasilitas` ENABLE KEYS */;
DROP TABLE IF EXISTS `kamar`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `kamar` (
  `noKamar` varchar(10) NOT NULL,
  `tipeKamar` varchar(50) NOT NULL,
  `hargaPerBulan` decimal(12,2) NOT NULL,
  `statusKamar` enum('tersedia','terisi') NOT NULL DEFAULT 'tersedia',
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`noKamar`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `kamar` DISABLE KEYS */;
INSERT INTO `kamar` VALUES ('A01','Standar',800000.00,'terisi','A01.jpg','2026-12-04 20:54:45','2026-12-04 20:54:47');
INSERT INTO `kamar` VALUES ('A02','Standar',800000.00,'tersedia','A02.jpg','2026-12-04 20:54:45','2026-12-04 20:54:45');
INSERT INTO `kamar` VALUES ('A03','Standar',850000.00,'tersedia','A03.jpg','2026-12-04 20:54:45','2026-12-04 20:54:45');
INSERT INTO `kamar` VALUES ('B01','Deluxe',1200000.00,'terisi','B01.jpg','2026-12-04 20:54:45','2026-12-04 20:54:47');
INSERT INTO `kamar` VALUES ('B02','Deluxe',1200000.00,'tersedia','B02.jpg','2026-12-04 20:54:45','2026-12-04 20:54:45');
INSERT INTO `kamar` VALUES ('C01','VIP',1750000.00,'tersedia','C01.jpg','2026-12-04 20:54:45','2026-12-04 20:54:45');
/*!40000 ALTER TABLE `kamar` ENABLE KEYS */;
DROP TABLE IF EXISTS `kamar_fasilitas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `kamar_fasilitas` (
  `noKamar` varchar(10) NOT NULL,
  `kodeFasilitas` varchar(10) NOT NULL,
  PRIMARY KEY (`noKamar`,`kodeFasilitas`),
  KEY `kamar_fasilitas_kodefasilitas_foreign` (`kodeFasilitas`),
  CONSTRAINT `kamar_fasilitas_kodefasilitas_foreign` FOREIGN KEY (`kodeFasilitas`) REFERENCES `fasilitas` (`kodeFasilitas`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `kamar_fasilitas_nokamar_foreign` FOREIGN KEY (`noKamar`) REFERENCES `kamar` (`noKamar`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `kamar_fasilitas` DISABLE KEYS */;
INSERT INTO `kamar_fasilitas` VALUES ('A01','F03');
INSERT INTO `kamar_fasilitas` VALUES ('A01','F04');
INSERT INTO `kamar_fasilitas` VALUES ('A02','F03');
INSERT INTO `kamar_fasilitas` VALUES ('A02','F04');
INSERT INTO `kamar_fasilitas` VALUES ('A03','F03');
INSERT INTO `kamar_fasilitas` VALUES ('A03','F04');
INSERT INTO `kamar_fasilitas` VALUES ('A03','F05');
INSERT INTO `kamar_fasilitas` VALUES ('B01','F01');
INSERT INTO `kamar_fasilitas` VALUES ('B01','F02');
INSERT INTO `kamar_fasilitas` VALUES ('B01','F03');
INSERT INTO `kamar_fasilitas` VALUES ('B01','F04');
INSERT INTO `kamar_fasilitas` VALUES ('B02','F01');
INSERT INTO `kamar_fasilitas` VALUES ('B02','F02');
INSERT INTO `kamar_fasilitas` VALUES ('B02','F03');
INSERT INTO `kamar_fasilitas` VALUES ('B02','F04');
INSERT INTO `kamar_fasilitas` VALUES ('C01','F01');
INSERT INTO `kamar_fasilitas` VALUES ('C01','F02');
INSERT INTO `kamar_fasilitas` VALUES ('C01','F03');
INSERT INTO `kamar_fasilitas` VALUES ('C01','F04');
INSERT INTO `kamar_fasilitas` VALUES ('C01','F05');
INSERT INTO `kamar_fasilitas` VALUES ('C01','F06');
/*!40000 ALTER TABLE `kamar_fasilitas` ENABLE KEYS */;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2026_11_28_000001_create_pemilik_table',1);
INSERT INTO `migrations` VALUES (2,'2026_11_28_000002_create_penyewa_table',1);
INSERT INTO `migrations` VALUES (3,'2026_11_28_000003_create_kamar_table',1);
INSERT INTO `migrations` VALUES (4,'2026_11_28_000004_create_fasilitas_table',1);
INSERT INTO `migrations` VALUES (5,'2026_11_28_000005_create_kamar_fasilitas_table',1);
INSERT INTO `migrations` VALUES (6,'2026_11_28_000006_create_penyewaan_table',1);
INSERT INTO `migrations` VALUES (7,'2026_11_28_000007_create_pembayaran_table',1);
INSERT INTO `migrations` VALUES (8,'2026_12_05_000001_add_foto_to_kamar_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
DROP TABLE IF EXISTS `pembayaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pembayaran` (
  `idPembayaran` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `idPenyewaan` bigint(20) unsigned NOT NULL,
  `tanggalBayar` date NOT NULL,
  `periodeBulan` varchar(7) NOT NULL,
  `jumlahBayar` decimal(12,2) NOT NULL,
  `metodeBayar` enum('tunai','transfer') NOT NULL,
  `status` enum('lunas','belum lunas') NOT NULL DEFAULT 'lunas',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`idPembayaran`),
  UNIQUE KEY `pembayaran_idpenyewaan_periodebulan_unique` (`idPenyewaan`,`periodeBulan`),
  CONSTRAINT `pembayaran_idpenyewaan_foreign` FOREIGN KEY (`idPenyewaan`) REFERENCES `penyewaan` (`idPenyewaan`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `pembayaran` DISABLE KEYS */;
INSERT INTO `pembayaran` VALUES (1,1,'2026-10-03','2026-10',1200000.00,'transfer','lunas','2026-12-04 20:54:47','2026-12-04 20:54:47');
INSERT INTO `pembayaran` VALUES (2,1,'2026-11-03','2026-11',1200000.00,'transfer','lunas','2026-12-04 20:54:47','2026-12-04 20:54:47');
INSERT INTO `pembayaran` VALUES (3,1,'2026-12-05','2026-12',1200000.00,'transfer','lunas','2026-12-04 20:54:47','2026-12-04 20:54:47');
INSERT INTO `pembayaran` VALUES (4,2,'2026-11-02','2026-11',800000.00,'tunai','lunas','2026-12-04 20:54:47','2026-12-04 20:54:47');
/*!40000 ALTER TABLE `pembayaran` ENABLE KEYS */;
DROP TABLE IF EXISTS `pemilik`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pemilik` (
  `idPemilik` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `namaLengkap` varchar(100) NOT NULL,
  `noTelpon` varchar(15) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`idPemilik`),
  UNIQUE KEY `pemilik_username_unique` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `pemilik` DISABLE KEYS */;
INSERT INTO `pemilik` VALUES (1,'Pak Haryanto','081234567890','admin','$2y$12$NtLor0xObTqpbxIQSPnzRewFKzNwZTULnEfilKOmKDor.WreltFU2',NULL,'2026-12-04 20:54:44','2026-12-04 20:54:44');
/*!40000 ALTER TABLE `pemilik` ENABLE KEYS */;
DROP TABLE IF EXISTS `penyewa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `penyewa` (
  `nik` varchar(16) NOT NULL,
  `namaLengkap` varchar(100) NOT NULL,
  `jenisKelamin` enum('L','P') NOT NULL,
  `noTelpon` varchar(15) NOT NULL,
  `alamatAsal` text NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`nik`),
  UNIQUE KEY `penyewa_username_unique` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `penyewa` DISABLE KEYS */;
INSERT INTO `penyewa` VALUES ('3273010101020001','Budi Santoso','L','081311112222','Jl. Merdeka No. 10, Garut','budi','$2y$12$ob.i23gMofw2cjCSu5hRdOmD6CqoerlQr7YlvveFoMXpYFrHLXKfK',NULL,'2026-12-04 20:54:45','2026-12-04 20:54:45');
INSERT INTO `penyewa` VALUES ('3273014505030002','Siti Aminah','P','085722223333','Jl. Pahlawan No. 5, Tasikmalaya','siti','$2y$12$zRaJiSe3I/Dy7WyYQctvqOP1fbH7.xholGZvRXEfXWG8cNtB.gxUe',NULL,'2026-12-04 20:54:46','2026-12-04 20:54:46');
INSERT INTO `penyewa` VALUES ('3273016607040003','Rina Kartika','P','089633334444','Jl. Sudirman No. 21, Cirebon','rina','$2y$12$.SHa5VH3jcidStxR52cv.OH6vyj.8FPdAAulWKvNfwWMdAdEiPEJq',NULL,'2026-12-04 20:54:47','2026-12-04 20:54:47');
/*!40000 ALTER TABLE `penyewa` ENABLE KEYS */;
DROP TABLE IF EXISTS `penyewaan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `penyewaan` (
  `idPenyewaan` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nik` varchar(16) NOT NULL,
  `noKamar` varchar(10) NOT NULL,
  `idPemilik` bigint(20) unsigned DEFAULT NULL,
  `tanggalSewa` date NOT NULL,
  `tanggalMasuk` date NOT NULL,
  `lamaSewa` tinyint(3) unsigned NOT NULL,
  `tanggalKeluar` date NOT NULL,
  `totalBiaya` decimal(12,2) NOT NULL,
  `status` enum('menunggu','dikonfirmasi','ditolak','selesai') NOT NULL DEFAULT 'menunggu',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`idPenyewaan`),
  KEY `penyewaan_nik_foreign` (`nik`),
  KEY `penyewaan_nokamar_foreign` (`noKamar`),
  KEY `penyewaan_idpemilik_foreign` (`idPemilik`),
  CONSTRAINT `penyewaan_idpemilik_foreign` FOREIGN KEY (`idPemilik`) REFERENCES `pemilik` (`idPemilik`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `penyewaan_nik_foreign` FOREIGN KEY (`nik`) REFERENCES `penyewa` (`nik`) ON UPDATE CASCADE,
  CONSTRAINT `penyewaan_nokamar_foreign` FOREIGN KEY (`noKamar`) REFERENCES `kamar` (`noKamar`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `penyewaan` DISABLE KEYS */;
INSERT INTO `penyewaan` VALUES (1,'3273010101020001','B01',1,'2026-09-26','2026-10-01',6,'2027-04-01',7200000.00,'dikonfirmasi','2026-12-04 20:54:47','2026-12-04 20:54:47');
INSERT INTO `penyewaan` VALUES (2,'3273014505030002','A01',1,'2026-10-27','2026-11-01',3,'2027-02-01',2400000.00,'dikonfirmasi','2026-12-04 20:54:47','2026-12-04 20:54:47');
INSERT INTO `penyewaan` VALUES (3,'3273016607040003','C01',NULL,'2026-12-05','2026-12-12',12,'2027-12-12',21000000.00,'menunggu','2026-12-04 20:54:47','2026-12-04 20:54:47');
/*!40000 ALTER TABLE `penyewaan` ENABLE KEYS */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

