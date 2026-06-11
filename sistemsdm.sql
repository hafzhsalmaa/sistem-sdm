-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table sistemsdm.absensis
CREATE TABLE IF NOT EXISTS `absensis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `karyawan_id` bigint unsigned NOT NULL,
  `periode` date NOT NULL,
  `hari_kerja` tinyint unsigned NOT NULL,
  `hadir` tinyint unsigned NOT NULL,
  `terlambat` tinyint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `absensis_karyawan_id_periode_unique` (`karyawan_id`,`periode`),
  CONSTRAINT `absensis_karyawan_id_foreign` FOREIGN KEY (`karyawan_id`) REFERENCES `karyawans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistemsdm.absensis: ~40 rows (approximately)
INSERT INTO `absensis` (`id`, `karyawan_id`, `periode`, `hari_kerja`, `hadir`, `terlambat`, `created_at`, `updated_at`) VALUES
	(1, 1, '2025-05-01', 26, 25, 2, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(2, 2, '2025-05-01', 26, 24, 1, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(3, 3, '2025-05-01', 26, 23, 4, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(4, 4, '2025-05-01', 26, 26, 0, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(5, 5, '2025-05-01', 26, 22, 5, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(6, 6, '2025-05-01', 26, 25, 1, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(7, 7, '2025-05-01', 26, 26, 0, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(8, 8, '2025-05-01', 26, 26, 0, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(9, 9, '2025-05-01', 26, 25, 1, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(10, 10, '2025-05-01', 26, 23, 3, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(11, 11, '2025-05-01', 26, 24, 2, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(12, 12, '2025-05-01', 26, 26, 0, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(13, 13, '2025-05-01', 26, 22, 4, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(14, 14, '2025-05-01', 26, 25, 1, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(15, 15, '2025-05-01', 26, 21, 6, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(16, 16, '2025-05-01', 26, 26, 0, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(17, 17, '2025-05-01', 26, 23, 3, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(18, 18, '2025-05-01', 26, 25, 1, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(19, 19, '2025-05-01', 26, 24, 2, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(20, 20, '2025-05-01', 26, 26, 0, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(21, 21, '2025-05-01', 26, 25, 1, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(22, 22, '2025-05-01', 26, 24, 2, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(23, 23, '2025-05-01', 26, 20, 5, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(24, 24, '2025-05-01', 26, 26, 0, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(25, 25, '2025-05-01', 26, 23, 3, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(26, 26, '2025-05-01', 26, 25, 1, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(27, 27, '2025-05-01', 26, 21, 6, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(28, 28, '2025-05-01', 26, 24, 2, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(29, 29, '2025-05-01', 26, 25, 0, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(30, 30, '2025-05-01', 26, 23, 2, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(31, 31, '2025-05-01', 26, 26, 0, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(32, 32, '2025-05-01', 26, 22, 4, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(33, 33, '2025-05-01', 26, 24, 2, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(34, 34, '2025-05-01', 26, 25, 1, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(35, 35, '2025-05-01', 26, 20, 7, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(36, 36, '2025-05-01', 26, 26, 0, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(37, 37, '2025-05-01', 26, 24, 3, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(38, 38, '2025-05-01', 26, 23, 2, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(39, 39, '2025-05-01', 26, 26, 0, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(40, 40, '2025-05-01', 26, 21, 5, '2026-06-11 01:29:15', '2026-06-11 01:29:15');

-- Dumping structure for table sistemsdm.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistemsdm.cache: ~0 rows (approximately)

-- Dumping structure for table sistemsdm.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistemsdm.cache_locks: ~0 rows (approximately)

-- Dumping structure for table sistemsdm.divisis
CREATE TABLE IF NOT EXISTS `divisis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `divisis_kode_unique` (`kode`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistemsdm.divisis: ~5 rows (approximately)
INSERT INTO `divisis` (`id`, `kode`, `nama`, `deskripsi`, `created_at`, `updated_at`) VALUES
	(1, 'D001', 'Human Resources Development', 'Pengelolaan sumber daya manusia', '2026-06-11 01:29:12', '2026-06-11 01:29:12'),
	(2, 'D002', 'Keuangan', 'Pengelolaan keuangan dan administrasi', '2026-06-11 01:29:12', '2026-06-11 01:29:12'),
	(3, 'D003', 'Produksi', 'Pelaksanaan proses produksi perusahaan', '2026-06-11 01:29:12', '2026-06-11 01:29:12'),
	(4, 'D004', 'Gudang', 'Pengelolaan penyimpanan dan distribusi barang', '2026-06-11 01:29:12', '2026-06-11 01:29:12');

-- Dumping structure for table sistemsdm.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistemsdm.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table sistemsdm.jabatans
CREATE TABLE IF NOT EXISTS `jabatans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `level` tinyint unsigned NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `jabatans_kode_unique` (`kode`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistemsdm.jabatans: ~5 rows (approximately)
INSERT INTO `jabatans` (`id`, `kode`, `nama`, `level`, `created_at`, `updated_at`) VALUES
	(1, 'J001', 'Manager', 5, '2026-06-11 01:29:12', '2026-06-11 01:29:12'),
	(2, 'J002', 'Staff HRD', 2, '2026-06-11 01:29:12', '2026-06-11 01:29:12'),
	(3, 'J003', 'Staff Keuangan', 2, '2026-06-11 01:29:12', '2026-06-11 01:29:12'),
	(4, 'J004', 'Staff Produksi', 2, '2026-06-11 01:29:12', '2026-06-11 01:29:12'),
	(5, 'J005', 'Operator', 1, '2026-06-11 01:29:12', '2026-06-11 01:29:12'),
	(6, 'J006', 'Kepala Gudang', 4, '2026-06-11 01:29:12', '2026-06-11 01:29:12'),
	(7, 'J007', 'Staff Gudang', 2, '2026-06-11 01:29:12', '2026-06-11 01:29:12');

-- Dumping structure for table sistemsdm.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistemsdm.jobs: ~0 rows (approximately)

-- Dumping structure for table sistemsdm.job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistemsdm.job_batches: ~0 rows (approximately)

-- Dumping structure for table sistemsdm.karyawans
CREATE TABLE IF NOT EXISTS `karyawans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL,
  `umur` tinyint unsigned NOT NULL,
  `tanggal_masuk` date NOT NULL,
  `status` enum('aktif','resign') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `status_kerja` enum('tetap','kontrak','percobaan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `divisi_id` bigint unsigned NOT NULL,
  `jabatan_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `karyawans_kode_unique` (`kode`),
  KEY `karyawans_divisi_id_foreign` (`divisi_id`),
  KEY `karyawans_jabatan_id_foreign` (`jabatan_id`),
  CONSTRAINT `karyawans_divisi_id_foreign` FOREIGN KEY (`divisi_id`) REFERENCES `divisis` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `karyawans_jabatan_id_foreign` FOREIGN KEY (`jabatan_id`) REFERENCES `jabatans` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistemsdm.karyawans: ~40 rows (approximately)
INSERT INTO `karyawans` (`id`, `kode`, `nama`, `jenis_kelamin`, `umur`, `tanggal_masuk`, `status`, `status_kerja`, `divisi_id`, `jabatan_id`, `created_at`, `updated_at`) VALUES
	(1, 'K001', 'Andi Pratama', 'L', 28, '2021-01-10', 'aktif', 'tetap', 3, 5, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(2, 'K002', 'Siti Aminah', 'P', 26, '2022-03-15', 'aktif', 'kontrak', 1, 2, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(3, 'K003', 'Budi Santoso', 'L', 30, '2020-06-20', 'aktif', 'tetap', 4, 7, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(4, 'K004', 'Rina Lestari', 'P', 27, '2021-09-01', 'aktif', 'tetap', 2, 3, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(5, 'K005', 'Dimas Saputra', 'L', 25, '2023-02-11', 'aktif', 'kontrak', 3, 5, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(6, 'K006', 'Fitri Handayani', 'P', 29, '2020-12-05', 'aktif', 'tetap', 3, 4, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(7, 'K007', 'Rudi Hartono', 'L', 35, '2019-04-18', 'aktif', 'tetap', 3, 5, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(8, 'K008', 'Maya Sari', 'P', 35, '2018-07-08', 'aktif', 'tetap', 3, 1, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(9, 'K009', 'Agus Wijaya', 'L', 33, '2018-11-22', 'aktif', 'tetap', 4, 6, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(10, 'K010', 'Nurul Hidayah', 'P', 25, '2022-08-14', 'aktif', 'kontrak', 1, 2, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(11, 'K011', 'Eko Prasetyo', 'L', 31, '2021-05-30', 'aktif', 'tetap', 3, 5, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(12, 'K012', 'Wulan Permata', 'P', 28, '2020-02-19', 'aktif', 'tetap', 2, 3, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(13, 'K013', 'Fajar Ramadhan', 'L', 27, '2022-10-10', 'aktif', 'kontrak', 3, 4, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(14, 'K014', 'Dewi Anggraini', 'P', 33, '2021-12-01', 'aktif', 'tetap', 4, 1, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(15, 'K015', 'Arif Setiawan', 'L', 29, '2023-01-21', 'aktif', 'kontrak', 3, 5, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(16, 'K016', 'Lina Marlina', 'P', 30, '2019-08-07', 'aktif', 'tetap', 1, 2, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(17, 'K017', 'Wahyu Nugroho', 'L', 24, '2023-04-12', 'aktif', 'kontrak', 4, 7, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(18, 'K018', 'Tiara Putri', 'P', 25, '2022-01-17', 'aktif', 'tetap', 2, 3, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(19, 'K019', 'Hendra Kusuma', 'L', 32, '2020-09-25', 'aktif', 'tetap', 3, 5, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(20, 'K020', 'Nabila Zahra', 'P', 34, '2020-06-09', 'aktif', 'tetap', 2, 1, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(21, 'K021', 'Yanto Firmansyah', 'L', 34, '2019-03-03', 'aktif', 'tetap', 3, 5, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(22, 'K022', 'Sri Wahyuni', 'P', 29, '2021-07-16', 'aktif', 'tetap', 3, 5, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(23, 'K023', 'Rizky Maulana', 'L', 26, '2022-11-23', 'resign', 'kontrak', 4, 7, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(24, 'K024', 'Ayu Kartika', 'P', 30, '2020-05-05', 'aktif', 'tetap', 1, 1, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(25, 'K025', 'Gilang Ramadhan', 'L', 28, '2021-10-13', 'aktif', 'tetap', 3, 4, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(26, 'K026', 'Citra Dewi', 'P', 31, '2018-12-20', 'aktif', 'tetap', 2, 3, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(27, 'K027', 'Bayu Saputra', 'L', 24, '2023-08-04', 'aktif', 'kontrak', 3, 5, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(28, 'K028', 'Melati Sari', 'P', 26, '2022-04-29', 'aktif', 'kontrak', 1, 2, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(29, 'K029', 'Teguh Prakoso', 'L', 35, '2019-01-12', 'aktif', 'tetap', 4, 7, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(30, 'K030', 'Intan Permatasari', 'P', 27, '2021-06-15', 'aktif', 'tetap', 3, 4, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(31, 'K031', 'Reza Fahlevi', 'L', 30, '2020-10-27', 'aktif', 'tetap', 3, 5, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(32, 'K032', 'Yuni Astuti', 'P', 25, '2023-03-19', 'aktif', 'kontrak', 1, 2, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(33, 'K033', 'Joko Susilo', 'L', 33, '2018-07-07', 'aktif', 'tetap', 4, 7, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(34, 'K034', 'Putri Maharani', 'P', 24, '2022-09-30', 'aktif', 'kontrak', 2, 3, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(35, 'K035', 'Farhan Akbar', 'L', 28, '2021-11-11', 'resign', 'tetap', 3, 5, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(36, 'K036', 'Riska Amalia', 'P', 29, '2020-04-14', 'aktif', 'tetap', 4, 7, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(37, 'K037', 'Doni Kurniawan', 'L', 31, '2019-09-09', 'aktif', 'tetap', 3, 5, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(38, 'K038', 'Anita Safitri', 'P', 26, '2022-06-22', 'aktif', 'kontrak', 4, 7, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(39, 'K039', 'Heru Setiawan', 'L', 36, '2017-02-01', 'aktif', 'tetap', 3, 5, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(40, 'K040', 'Salsa Nadhira', 'P', 25, '2023-05-18', 'aktif', 'kontrak', 2, 3, '2026-06-11 01:29:15', '2026-06-11 01:29:15');

-- Dumping structure for table sistemsdm.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistemsdm.migrations: ~9 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_06_11_000100_create_organization_master_tables', 1),
	(5, '2026_06_11_000200_normalize_user_roles_and_divisions', 1),
	(6, '2026_06_11_000300_create_karyawans_table', 1),
	(7, '2026_06_11_000400_create_absensis_table', 1),
	(8, '2026_06_11_000500_create_penilaian_kinerjas_table', 1),
	(9, '2026_06_11_000600_create_turnovers_table', 1),
	(10, '2026_06_11_000700_align_hrd_crud_fields', 1);

-- Dumping structure for table sistemsdm.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistemsdm.password_reset_tokens: ~0 rows (approximately)

-- Dumping structure for table sistemsdm.penilaian_kinerjas
CREATE TABLE IF NOT EXISTS `penilaian_kinerjas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `karyawan_id` bigint unsigned NOT NULL,
  `periode` date NOT NULL,
  `nilai_kinerja` decimal(5,2) NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `penilaian_kinerjas_karyawan_id_periode_unique` (`karyawan_id`,`periode`),
  CONSTRAINT `penilaian_kinerjas_karyawan_id_foreign` FOREIGN KEY (`karyawan_id`) REFERENCES `karyawans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistemsdm.penilaian_kinerjas: ~40 rows (approximately)
INSERT INTO `penilaian_kinerjas` (`id`, `karyawan_id`, `periode`, `nilai_kinerja`, `catatan`, `created_at`, `updated_at`) VALUES
	(1, 1, '2025-05-01', 85.00, NULL, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(2, 2, '2025-05-01', 82.00, NULL, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(3, 3, '2025-05-01', 78.00, NULL, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(4, 4, '2025-05-01', 90.00, NULL, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(5, 5, '2025-05-01', 75.00, NULL, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(6, 6, '2025-05-01', 88.00, NULL, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(7, 7, '2025-05-01', 92.00, NULL, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(8, 8, '2025-05-01', 90.00, NULL, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(9, 9, '2025-05-01', 89.00, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(10, 10, '2025-05-01', 79.00, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(11, 11, '2025-05-01', 81.00, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(12, 12, '2025-05-01', 87.00, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(13, 13, '2025-05-01', 76.00, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(14, 14, '2025-05-01', 90.00, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(15, 15, '2025-05-01', 72.00, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(16, 16, '2025-05-01', 91.00, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(17, 17, '2025-05-01', 77.00, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(18, 18, '2025-05-01', 86.00, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(19, 19, '2025-05-01', 83.00, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(20, 20, '2025-05-01', 92.00, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(21, 21, '2025-05-01', 88.00, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(22, 22, '2025-05-01', 82.00, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(23, 23, '2025-05-01', 70.00, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(24, 24, '2025-05-01', 93.00, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(25, 25, '2025-05-01', 78.00, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(26, 26, '2025-05-01', 90.00, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(27, 27, '2025-05-01', 73.00, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(28, 28, '2025-05-01', 81.00, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(29, 29, '2025-05-01', 86.00, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(30, 30, '2025-05-01', 80.00, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(31, 31, '2025-05-01', 87.00, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(32, 32, '2025-05-01', 76.00, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(33, 33, '2025-05-01', 84.00, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(34, 34, '2025-05-01', 83.00, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(35, 35, '2025-05-01', 69.00, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(36, 36, '2025-05-01', 88.00, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(37, 37, '2025-05-01', 82.00, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(38, 38, '2025-05-01', 79.00, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(39, 39, '2025-05-01', 93.00, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(40, 40, '2025-05-01', 74.00, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15');

-- Dumping structure for table sistemsdm.roles
CREATE TABLE IF NOT EXISTS `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_kode_unique` (`kode`),
  UNIQUE KEY `roles_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistemsdm.roles: ~3 rows (approximately)
INSERT INTO `roles` (`id`, `kode`, `nama`, `slug`, `deskripsi`, `created_at`, `updated_at`) VALUES
	(1, 'R001', 'Pimpinan Perusahaan', 'pimpinan', 'Akses ringkasan eksekutif perusahaan', '2026-06-11 01:29:11', '2026-06-11 01:29:11'),
	(2, 'R002', 'Manajer Divisi', 'manajer', 'Akses data dan analitik divisi', '2026-06-11 01:29:11', '2026-06-11 01:29:11'),
	(3, 'R003', 'Admin HRD', 'hrd', 'Akses administrasi dan pengelolaan SDM', '2026-06-11 01:29:11', '2026-06-11 01:29:11');

-- Dumping structure for table sistemsdm.sessions
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistemsdm.sessions: ~1 rows (approximately)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('hCkijkOuvcfRQ5sXSIak5AYngnqNX8KsPRhBu0lw', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJ4Uk1kNm5IT3VWRmRrb1VpWnZ3OEJaMEJleFFPcVV2TVRGYVN6N0V0IiwidXJsIjpbXSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9tYW5hamVyXC9sYXBvcmFuIiwicm91dGUiOiJtYW5hamVyLmxhcG9yYW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6Mn0=', 1781171276),
	('tok9BTEyA1MR9DcFiTKt7F7dwdGc2Ff6r3dxHO5Y', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJMT004aVI1YXJJc0VNcmF0RnRYeVpKWERMamdka2NhbVpFak9YVUhSIiwidXJsIjpbXSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9waW1waW5hblwvZGFzaGJvYXJkIiwicm91dGUiOiJwaW1waW5hbi5kYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0=', 1781171276),
	('UhctjdbK184yeIayzDqF08UUxu9aIxJ52QbqKENg', 6, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJRUW5tQ2JhWGp5aHpwYmZSNk43VE42R21kczByZG5WczVOUTdXdXpTIiwidXJsIjpbXSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9ocmRcL2Rhc2hib2FyZCIsInJvdXRlIjoiaHJkLmRhc2hib2FyZCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjo2fQ==', 1781171275);

-- Dumping structure for table sistemsdm.turnovers
CREATE TABLE IF NOT EXISTS `turnovers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `karyawan_id` bigint unsigned NOT NULL,
  `status_kerja` enum('aktif','resign') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `tanggal_resign` date DEFAULT NULL,
  `keterangan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `turnovers_karyawan_id_unique` (`karyawan_id`),
  CONSTRAINT `turnovers_karyawan_id_foreign` FOREIGN KEY (`karyawan_id`) REFERENCES `karyawans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistemsdm.turnovers: ~40 rows (approximately)
INSERT INTO `turnovers` (`id`, `karyawan_id`, `status_kerja`, `tanggal_resign`, `keterangan`, `created_at`, `updated_at`) VALUES
	(1, 1, 'aktif', NULL, NULL, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(2, 2, 'aktif', NULL, NULL, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(3, 3, 'aktif', NULL, NULL, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(4, 4, 'aktif', NULL, NULL, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(5, 5, 'aktif', NULL, NULL, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(6, 6, 'aktif', NULL, NULL, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(7, 7, 'aktif', NULL, NULL, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(8, 8, 'aktif', NULL, NULL, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(9, 9, 'aktif', NULL, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(10, 10, 'aktif', NULL, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(11, 11, 'aktif', NULL, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(12, 12, 'aktif', NULL, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(13, 13, 'aktif', NULL, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(14, 14, 'aktif', NULL, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(15, 15, 'aktif', NULL, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(16, 16, 'aktif', NULL, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(17, 17, 'aktif', NULL, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(18, 18, 'aktif', NULL, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(19, 19, 'aktif', NULL, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(20, 20, 'aktif', NULL, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(21, 21, 'aktif', NULL, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(22, 22, 'aktif', NULL, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(23, 23, 'resign', NULL, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(24, 24, 'aktif', NULL, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(25, 25, 'aktif', NULL, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(26, 26, 'aktif', NULL, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(27, 27, 'aktif', NULL, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(28, 28, 'aktif', NULL, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(29, 29, 'aktif', NULL, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(30, 30, 'aktif', NULL, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(31, 31, 'aktif', NULL, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(32, 32, 'aktif', NULL, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(33, 33, 'aktif', NULL, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(34, 34, 'aktif', NULL, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(35, 35, 'resign', NULL, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(36, 36, 'aktif', NULL, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(37, 37, 'aktif', NULL, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(38, 38, 'aktif', NULL, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(39, 39, 'aktif', NULL, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15'),
	(40, 40, 'aktif', NULL, NULL, '2026-06-11 01:29:15', '2026-06-11 01:29:15');

-- Dumping structure for table sistemsdm.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role_id` bigint unsigned DEFAULT NULL,
  `divisi_id` bigint unsigned DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_id_foreign` (`role_id`),
  KEY `users_divisi_id_foreign` (`divisi_id`),
  CONSTRAINT `users_divisi_id_foreign` FOREIGN KEY (`divisi_id`) REFERENCES `divisis` (`id`) ON DELETE SET NULL,
  CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistemsdm.users: ~6 rows (approximately)
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role_id`, `divisi_id`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'Budi Santoso', 'pimpinan@triosukses.co.id', NULL, '$2y$12$VQ5.ogI3Ms64U3FoE2UOP.vERatogdiKH.y1B3LrbPHt3J85WJCta', 1, NULL, NULL, '2026-06-11 01:29:13', '2026-06-11 01:29:13'),
	(2, 'Ayu Kartika', 'manajer.hrd@triosukses.co.id', NULL, '$2y$12$oWhKVj1WRIk7NKHNmxt82u/ahCfu/xAwN6sw7SUozZcgVT.RMzw5a', 2, 1, NULL, '2026-06-11 01:29:13', '2026-06-11 01:29:13'),
	(3, 'Nabila Zahra', 'manajer.keuangan@triosukses.co.id', NULL, '$2y$12$llnvRrpQ5hnCvSMqUM8nxunpKAG3C1GWWT8ZY3FlZYU1P6T3HAy8G', 2, 2, NULL, '2026-06-11 01:29:13', '2026-06-11 01:29:13'),
	(4, 'Maya Sari', 'manajer.produksi@triosukses.co.id', NULL, '$2y$12$y/G1KazK/tPSUmcHBKG1yuwYQ2jrFhDHq4hcpeAlCPdGUQIRK/leC', 2, 3, NULL, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(5, 'Dewi Anggraini', 'manajer.gudang@triosukses.co.id', NULL, '$2y$12$xwsDEWAf.fs2.uoMdl0AHe6SR8MtcCrV2TOnCDDvB7Qpwnobazylm', 2, 4, NULL, '2026-06-11 01:29:14', '2026-06-11 01:29:14'),
	(6, 'Melati Sari', 'hrd@triosukses.co.id', NULL, '$2y$12$M.AS56c0Aowao7gdBZ5jG.KrI7F28/Qo6sLxSpiBAA6qv1FfTjz06', 3, NULL, NULL, '2026-06-11 01:29:14', '2026-06-11 01:29:14');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
