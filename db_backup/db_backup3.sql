/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `klaster`
--

DROP TABLE IF EXISTS `klaster`;
CREATE TABLE `klaster` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_klaster` varchar(100) NOT NULL,
  `deskripsi` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

LOCK TABLES `klaster` WRITE;
/*!40000 ALTER TABLE `klaster` DISABLE KEYS */;
INSERT INTO `klaster` VALUES (1,'Klaster 1: Manajemen Puskesmas','Pelayanan manajemen Puskesmas.'),(2,'Klaster 2: Kesehatan Ibu dan Anak','Pelayanan kesehatan ibu dan anak.'),(3,'Klaster 3: Kesehatan Dewasa dan Lansia','Pelayanan kesehatan dewasa dan lansia.'),(4,'Klaster 4: Penanggulangan Penyakit','Pelayanan penanggulangan penyakit.'),(5,'Lintas Klaster','Pelayanan lintas kelompok klaster.');
/*!40000 ALTER TABLE `klaster` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `layanan`
--

DROP TABLE IF EXISTS `layanan`;
CREATE TABLE `layanan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `klaster_id` int(11) NOT NULL,
  `nama_layanan` varchar(150) NOT NULL,
  `deskripsi` text,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  PRIMARY KEY (`id`),
  KEY `klaster_id` (`klaster_id`),
  CONSTRAINT `layanan_ibfk_1` FOREIGN KEY (`klaster_id`) REFERENCES `klaster` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

LOCK TABLES `layanan` WRITE;
/*!40000 ALTER TABLE `layanan` DISABLE KEYS */;
INSERT INTO `layanan` VALUES (1,1,'Pendaftaran / Admisi','Loket pendaftaran umum pasien','aktif'),(2,2,'Pemeriksaan KIA & Imunisasi','Layanan ibu hamil dan anak','aktif'),(3,3,'Poli Umum & Lansia','Pemeriksaan kesehatan dewasa dan lanjut usia','aktif'),(4,4,'Poli P2P (Penyakit Menular)','Layanan penanggulangan penyakit','aktif');
/*!40000 ALTER TABLE `layanan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','petugas','warga') DEFAULT 'warga',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_expiry` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Moh Ilham','Mohilham234#','mohilham43836@gmail.com','$2y$12$LVehYyiHk1Nq6CRdY2hCYuRUVhgjSnj193ygQ1uM8YoHouno21o7.','warga','2026-11-11 09:24:20',NULL,NULL),(2,'Administrator','admin','admin@sipantas.local','123456','admin','2026-11-18 01:33:05',NULL,NULL),(3,'Muh Haikal','hekall2204','hekall2204@gmail.com','$2y$12$BII7sJwDVP6CSagMfCH6HeVs3iMtad365lJrRK5w3cOJPbGbaLgA2','warga','2026-11-18 01:52:02',NULL,NULL),(4,'Muhammad Agus Alamsyah','Agus Alamsyah','aguszalamsyah@gmail.com','$2y$12$3ZJQxGVkBAtd8582VLR5qukPIUGsU3hORB8ldRoluQ1C60sEFd4FG','warga','2026-11-18 01:57:38',NULL,NULL),(5,'Udin Mau Berobat','Udin Sehat','udinmelayang@gmail.com','$2y$12$urb0NTb6h4LAcQXVVRl/oe0fv.fKyhZGALLiwm0hUG4KdNPiFzWBe','warga','2026-11-18 02:18:23',NULL,NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `antrean`
--

DROP TABLE IF EXISTS `antrean`;
CREATE TABLE `antrean` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `layanan_id` int(11) NOT NULL,
  `jenis_kunjungan` enum('BPJS','Umum') NOT NULL DEFAULT 'Umum',
  `no_bpjs` varchar(30) DEFAULT NULL,
  `tanggal` date NOT NULL,
  `nomor_antrean` int(11) NOT NULL,
  `status` enum('menunggu','dipanggil','dilayani','selesai','dibatalkan') DEFAULT 'menunggu',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `layanan_id` (`layanan_id`,`tanggal`,`nomor_antrean`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `antrean_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `antrean_ibfk_2` FOREIGN KEY (`layanan_id`) REFERENCES `layanan` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

LOCK TABLES `antrean` WRITE;
/*!40000 ALTER TABLE `antrean` DISABLE KEYS */;
INSERT INTO `antrean` VALUES (4,1,1,'Umum',NULL,'2026-11-18',1,'menunggu','2026-11-18 01:43:59'),(5,1,2,'Umum',NULL,'2026-11-18',1,'menunggu','2026-11-18 01:45:04'),(6,4,1,'Umum',NULL,'2026-11-18',2,'menunggu','2026-11-18 02:04:14');
/*!40000 ALTER TABLE `antrean` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `petugas`
--

DROP TABLE IF EXISTS `petugas`;
CREATE TABLE `petugas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `nip` varchar(30) DEFAULT NULL,
  `jabatan` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  UNIQUE KEY `nip` (`nip`),
  CONSTRAINT `petugas_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Table structure for table `riwayat_antrean`
--

DROP TABLE IF EXISTS `riwayat_antrean`;
CREATE TABLE `riwayat_antrean` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `antrean_id` int(11) NOT NULL,
  `petugas_id` int(11) DEFAULT NULL,
  `keterangan` text,
  `waktu_pelayanan` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `antrean_id` (`antrean_id`),
  KEY `petugas_id` (`petugas_id`),
  CONSTRAINT `riwayat_antrean_ibfk_1` FOREIGN KEY (`antrean_id`) REFERENCES `antrean` (`id`),
  CONSTRAINT `riwayat_antrean_ibfk_2` FOREIGN KEY (`petugas_id`) REFERENCES `petugas` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Table structure for table `tim_klaster`
--

DROP TABLE IF EXISTS `tim_klaster`;
CREATE TABLE `tim_klaster` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `klaster_id` int(11) NOT NULL,
  `peran` enum('pj','anggota') NOT NULL,
  `jabatan` varchar(150) NOT NULL,
  `nama_petugas` varchar(150) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `klaster_id` (`klaster_id`),
  CONSTRAINT `tim_klaster_ibfk_1` FOREIGN KEY (`klaster_id`) REFERENCES `klaster` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Table structure for table `warga`
--

DROP TABLE IF EXISTS `warga`;
CREATE TABLE `warga` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `nik` char(16) NOT NULL,
  `telepon` varchar(20) NOT NULL,
  `alamat` text,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  UNIQUE KEY `nik` (`nik`),
  CONSTRAINT `warga_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

LOCK TABLES `warga` WRITE;
/*!40000 ALTER TABLE `warga` DISABLE KEYS */;
INSERT INTO `warga` VALUES (1,1,'-','-','-'),(2,3,'6405022204060003','085654509932','-'),(3,4,'6473022008050003','081385710174','-'),(4,5,'6473008877661123','085389870665','-');
/*!40000 ALTER TABLE `warga` ENABLE KEYS */;
UNLOCK TABLES;

/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;
/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;