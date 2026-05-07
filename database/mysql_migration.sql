-- MySQL Migration Script for SIMKESPP
-- Converted from SQLite backup

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- Disable foreign key checks temporarily
SET FOREIGN_KEY_CHECKS = 0;

-- Create migrations table
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert migrations data
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_10_000001_create_permission_requests_table', 2),
(5, '2026_01_10_000002_create_health_records_table', 2),
(6, '2026_01_10_100000_add_role_to_users_table', 2),
(7, '2026_01_10_100001_create_santris_table', 2),
(8, '2026_01_10_100002_create_izin_kesehatans_table', 2),
(9, '2026_01_10_100003_create_surat_rekomendasis_table', 2),
(10, '2026_01_10_100004_create_hasil_pemeriksaans_table', 2),
(11, '2026_01_10_100005_create_lampirans_table', 2),
(12, '2026_01_10_100006_create_log_activities_table', 2),
(13, '2026_02_07_082518_add_phone_to_users_table', 3),
(14, '2026_02_07_082541_add_phone_to_users_table', 3),
(15, '2026_02_07_091726_add_upload_count_to_lampirans_table', 4);

-- Create users table
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` enum('pengurus','ortu') NOT NULL DEFAULT 'ortu',
  `phone` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert users data
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`, `phone`) VALUES
(1, 'Admin', 'admin@admin.test', '2026-01-16 15:08:23', '$2y$12$QP.MGl.Q5Oi2IHgL2gRtauSHoHWcJdStuKAVhZZBgRVb6jmbl7Sbi', 'IxaNru4beo8SqlQzxqVbuOOQKDakJUP76ReCcZaAvaHBokebU9Wfa4jtpZTk', '2026-01-10 15:37:41', '2026-01-16 15:08:23', 'pengurus', NULL),
(102, 'Gusti Pramugara', 'gusti@gmail.com', NULL, '$2y$12$oT6k3Imveh6ViQxuc5PZ8.qcJlCB6pOYUSyChM9lx62QxUZ6OAXDm', NULL, '2026-02-05 11:12:22', '2026-02-07 08:38:25', 'ortu', '083181238239');

-- Create password reset tokens table
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create sessions table
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sessions data
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('KmsURnldlq8Pj7XLYRXqG8oIrY8HlSfucTYK6gSH', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiS0VyMHEzcmFPeHAzbGx5Zmdickt6RUViUnptSUtQdTd3c3NXQU9QRyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9tYW5hamVtZW4tc2FudHJpIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1770457477);

-- Create cache tables
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create jobs tables
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create application tables
CREATE TABLE IF NOT EXISTS `permission_requests` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'izin',
  `reason` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `permission_requests_user_id_foreign` (`user_id`),
  CONSTRAINT `permission_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `health_records` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `recorded_at` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `health_records_user_id_foreign` (`user_id`),
  CONSTRAINT `health_records_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `santris` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nis` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `kelas` varchar(255) DEFAULT NULL,
  `asrama` varchar(255) DEFAULT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `orangtua_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `santris_nis_unique` (`nis`),
  KEY `santris_orangtua_id_foreign` (`orangtua_id`),
  CONSTRAINT `santris_orangtua_id_foreign` FOREIGN KEY (`orangtua_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert santris data
INSERT INTO `santris` (`id`, `nis`, `nama`, `kelas`, `asrama`, `jenis_kelamin`, `orangtua_id`, `created_at`, `updated_at`) VALUES
(61, '34748324', 'Ahmad Nah Rowi', 'UNWAHA', 'Sunan Ampel', 'L', 102, '2026-02-05 11:21:40', '2026-02-05 11:21:40');

-- Create izin_kesehatans table
CREATE TABLE IF NOT EXISTS `izin_kesehatans` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `santri_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal_izin` date NOT NULL,
  `keluhan` text DEFAULT NULL,
  `pengurus_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `izin_kesehatans_santri_id_foreign` (`santri_id`),
  KEY `izin_kesehatans_pengurus_id_foreign` (`pengurus_id`),
  CONSTRAINT `izin_kesehatans_pengurus_id_foreign` FOREIGN KEY (`pengurus_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `izin_kesehatans_santri_id_foreign` FOREIGN KEY (`santri_id`) REFERENCES `santris` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert izin_kesehatans data
INSERT INTO `izin_kesehatans` (`id`, `santri_id`, `tanggal_izin`, `keluhan`, `pengurus_id`, `created_at`, `updated_at`) VALUES
(81, 61, '2026-02-05', 'Badan Kurang Enak, Mual', 1, '2026-02-05 11:43:18', '2026-02-05 11:43:18'),
(82, 61, '2026-02-07', 'Sakit Kepala', 1, '2026-02-07 08:39:09', '2026-02-07 08:39:09'),
(83, 61, '2026-02-07', 'sakit kepala', 1, '2026-02-07 09:30:05', '2026-02-07 09:30:05'),
(84, 61, '2026-02-07', 'sakit kepala', 1, '2026-02-07 09:30:08', '2026-02-07 09:30:08');

-- Create surat_rekomendasis table
CREATE TABLE IF NOT EXISTS `surat_rekomendasis` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `izin_id` bigint(20) UNSIGNED NOT NULL,
  `nomor_surat` varchar(255) DEFAULT NULL,
  `nama_faskes` varchar(255) DEFAULT NULL,
  `tanggal_surat` date DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `surat_rekomendasis_izin_id_foreign` (`izin_id`),
  CONSTRAINT `surat_rekomendasis_izin_id_foreign` FOREIGN KEY (`izin_id`) REFERENCES `izin_kesehatans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert surat_rekomendasis data
INSERT INTO `surat_rekomendasis` (`id`, `izin_id`, `nomor_surat`, `nama_faskes`, `tanggal_surat`, `catatan`, `created_at`, `updated_at`) VALUES
(41, 81, 'SRK/02/II/2026', 'PUSKESMAS Tambakrejo', '2026-02-05', 'Badan Kurang Enak, Mual', '2026-02-05 11:43:18', '2026-02-05 11:43:18'),
(42, 82, '002/SRP/II/2026', 'RSUD Jombang', '2026-02-07', 'Sakit Kepala', '2026-02-07 08:39:09', '2026-02-07 08:39:09'),
(43, 83, NULL, 'RSUD Jombang', '2026-02-07', 'sakit kepala', '2026-02-07 09:30:05', '2026-02-07 09:30:05'),
(44, 84, NULL, 'RSUD Jombang', '2026-02-07', 'sakit kepala', '2026-02-07 09:30:08', '2026-02-07 09:30:08');

-- Create hasil_pemeriksaans table
CREATE TABLE IF NOT EXISTS `hasil_pemeriksaans` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `izin_id` bigint(20) UNSIGNED NOT NULL,
  `diagnosa` text DEFAULT NULL,
  `tindakan` text DEFAULT NULL,
  `obat` text DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `hasil_pemeriksaans_izin_id_foreign` (`izin_id`),
  CONSTRAINT `hasil_pemeriksaans_izin_id_foreign` FOREIGN KEY (`izin_id`) REFERENCES `izin_kesehatans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert hasil_pemeriksaans data
INSERT INTO `hasil_pemeriksaans` (`id`, `izin_id`, `diagnosa`, `tindakan`, `obat`, `keterangan`, `created_at`, `updated_at`) VALUES
(50, 81, NULL, NULL, NULL, 'Baik', '2026-02-07 08:40:00', '2026-02-07 08:40:00'),
(51, 81, NULL, NULL, NULL, 'Butuh Istirahat Yang Cukup', '2026-02-07 08:47:15', '2026-02-07 08:47:15'),
(52, 81, NULL, NULL, NULL, 'Butuh Istirahat yang cukup', '2026-02-07 08:56:58', '2026-02-07 08:56:58'),
(53, 81, NULL, NULL, NULL, 'Butuh Istirahat Yang Cukup', '2026-02-07 09:01:21', '2026-02-07 09:01:21'),
(54, 81, NULL, NULL, NULL, 'Baik', '2026-02-07 09:02:32', '2026-02-07 09:02:32'),
(55, 81, NULL, NULL, NULL, 'Baik Sekali', '2026-02-07 09:05:54', '2026-02-07 09:05:54'),
(56, 81, NULL, NULL, NULL, 'Baik Sekali', '2026-02-07 09:06:14', '2026-02-07 09:06:14'),
(57, 81, NULL, NULL, NULL, 'Baik Sekali', '2026-02-07 09:07:38', '2026-02-07 09:07:38'),
(58, 81, NULL, NULL, NULL, 'Baik Sekali', '2026-02-07 09:11:21', '2026-02-07 09:11:21');

-- Create lampirans table
CREATE TABLE IF NOT EXISTS `lampirans` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `izin_id` bigint(20) UNSIGNED NOT NULL,
  `jenis_lampiran` enum('bukti_pembayaran','dokumentasi_lain') NOT NULL,
  `file_lampiran` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `upload_count` int(11) NOT NULL DEFAULT 1,
  `last_uploaded_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lampirans_izin_id_foreign` (`izin_id`),
  CONSTRAINT `lampirans_izin_id_foreign` FOREIGN KEY (`izin_id`) REFERENCES `izin_kesehatans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert lampirans data
INSERT INTO `lampirans` (`id`, `izin_id`, `jenis_lampiran`, `file_lampiran`, `keterangan`, `created_at`, `updated_at`, `upload_count`, `last_uploaded_at`) VALUES
(38, 81, 'dokumentasi_lain', 'hasil_pemeriksaan/1770456213_Tugas Akhir Rowi.docx', 'Baik Sekali', '2026-02-07 09:14:27', '2026-02-07 09:23:33', 3, '2026-02-07 09:23:33'),
(39, 82, 'dokumentasi_lain', 'hasil_pemeriksaan/1770457161_Surat_Rekomendasi_SK_43.pdf', NULL, '2026-02-07 09:39:21', '2026-02-07 09:39:21', 1, '2026-02-07 09:39:21');

-- Create log_activities table
CREATE TABLE IF NOT EXISTS `log_activities` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `izin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `aksi` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `log_activities_izin_id_foreign` (`izin_id`),
  KEY `log_activities_user_id_foreign` (`user_id`),
  CONSTRAINT `log_activities_izin_id_foreign` FOREIGN KEY (`izin_id`) REFERENCES `izin_kesehatans` (`id`) ON DELETE SET NULL,
  CONSTRAINT `log_activities_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert log_activities data
INSERT INTO `log_activities` (`id`, `izin_id`, `user_id`, `aksi`, `created_at`, `updated_at`) VALUES
(40, NULL, 1, 'update', '2026-01-10 15:50:06', '2026-01-10 15:50:06');

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;

-- Set auto increment values to match SQLite sequence
ALTER TABLE `migrations` AUTO_INCREMENT = 16;
ALTER TABLE `users` AUTO_INCREMENT = 103;
ALTER TABLE `permission_requests` AUTO_INCREMENT = 40;
ALTER TABLE `health_records` AUTO_INCREMENT = 61;
ALTER TABLE `santris` AUTO_INCREMENT = 62;
ALTER TABLE `izin_kesehatans` AUTO_INCREMENT = 85;
ALTER TABLE `lampirans` AUTO_INCREMENT = 40;
ALTER TABLE `log_activities` AUTO_INCREMENT = 132;
ALTER TABLE `hasil_pemeriksaans` AUTO_INCREMENT = 59;
ALTER TABLE `surat_rekomendasis` AUTO_INCREMENT = 45;

COMMIT;