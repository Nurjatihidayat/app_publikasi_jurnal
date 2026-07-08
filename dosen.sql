-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 08, 2026 at 11:36 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dosen`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_log`
--

CREATE TABLE `activity_log` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `log_name` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `subject_type` varchar(255) DEFAULT NULL,
  `event` varchar(255) DEFAULT NULL,
  `subject_id` bigint(20) UNSIGNED DEFAULT NULL,
  `causer_type` varchar(255) DEFAULT NULL,
  `causer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `properties` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`properties`)),
  `batch_uuid` char(36) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_log`
--

INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES
(1, 'default', 'created', 'App\\Models\\ProgramStudi', 'created', 1, NULL, NULL, '{\"attributes\":{\"nama_prodi\":\"Informatika\",\"fakultas\":\"Fakultas Ilmu Komputer\"}}', NULL, '2026-07-08 01:34:28', '2026-07-08 01:34:28'),
(2, 'default', 'created', 'App\\Models\\ProgramStudi', 'created', 2, NULL, NULL, '{\"attributes\":{\"nama_prodi\":\"Sistem Informasi\",\"fakultas\":\"Fakultas Ilmu Komputer\"}}', NULL, '2026-07-08 01:34:28', '2026-07-08 01:34:28'),
(3, 'default', 'created', 'App\\Models\\ProgramStudi', 'created', 3, NULL, NULL, '{\"attributes\":{\"nama_prodi\":\"Teknologi Informasi\",\"fakultas\":\"Fakultas Ilmu Komputer\"}}', NULL, '2026-07-08 01:34:28', '2026-07-08 01:34:28'),
(4, 'default', 'created', 'App\\Models\\User', 'created', 1, NULL, NULL, '{\"attributes\":{\"nama\":\"Super Admin\",\"email\":\"admin@univ.ac.id\",\"password\":\"$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC\\/.og\\/at2.uheWG\\/igi\",\"role\":\"admin\",\"status\":true}}', NULL, '2026-07-08 01:34:29', '2026-07-08 01:34:29'),
(5, 'default', 'created', 'App\\Models\\User', 'created', 2, NULL, NULL, '{\"attributes\":{\"nama\":\"Dr. Ahmad Subarjo, M.T.\",\"email\":\"ahmad@univ.ac.id\",\"password\":\"$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC\\/.og\\/at2.uheWG\\/igi\",\"role\":\"dosen\",\"status\":true}}', NULL, '2026-07-08 01:34:29', '2026-07-08 01:34:29'),
(6, 'default', 'created', 'App\\Models\\Dosen', 'created', 1, NULL, NULL, '{\"attributes\":{\"user_id\":2,\"nama\":\"Dr. Ahmad Subarjo, M.T.\",\"nidn\":\"0412345601\",\"prodi_id\":1,\"email\":\"ahmad@univ.ac.id\",\"foto\":null,\"google_scholar_id\":\"eR7X_wIAAAAJ\",\"sinta_id\":\"6012345\",\"no_hp\":\"081234567890\",\"alamat\":\"Jl. Merdeka No. 1, Kota Raya\"}}', NULL, '2026-07-08 01:34:29', '2026-07-08 01:34:29'),
(7, 'default', 'created', 'App\\Models\\Penelitian', 'created', 1, NULL, NULL, '{\"attributes\":{\"dosen_id\":1,\"judul\":\"Penerapan Deep Learning Untuk Klasifikasi Kanker Kulit Menggunakan Convolutional Neural Network\",\"tahun\":2024,\"jenis_publikasi\":\"Jurnal Internasional Bereputasi\",\"nama_jurnal\":\"International Journal of Health Sciences\",\"penulis\":\"Ahmad Subarjo, Budi Hartono\",\"abstrak\":\"Penelitian ini membahas tentang pemanfaatan arsitektur CNN ResNet-50 untuk mengidentifikasi lesi kulit dengan akurasi hingga 94.5%. Hasil penelitian diharapkan dapat membantu diagnosa dini kanker kulit.\",\"kata_kunci\":\"Deep Learning, CNN, Kanker Kulit\",\"link_publikasi\":\"https:\\/\\/doi.org\\/10.1016\\/j.ijhs.2024.01\"}}', NULL, '2026-07-08 01:34:29', '2026-07-08 01:34:29'),
(8, 'default', 'created', 'App\\Models\\Pengabdian', 'created', 1, NULL, NULL, '{\"attributes\":{\"dosen_id\":1,\"judul\":\"Peningkatan Keterampilan Coding Siswa SMK 1 Kota Raya Melalui Pelatihan Framework Laravel 11\",\"tahun\":2024,\"lokasi\":\"SMK Negeri 1 Kota Raya\",\"skema\":\"Pemberdayaan Kemitraan Masyarakat\",\"ketua\":\"Ahmad Subarjo\",\"anggota\":\"Budi Hartono\",\"deskripsi\":\"Pengabdian berupa workshop 3 hari pembuatan web CRUD menggunakan Laravel, bertujuan mempersiapkan siswa untuk sertifikasi industri.\",\"link_dokumentasi\":\"https:\\/\\/smkn1kotaraya.sch.id\\/kegiatan-pelatihan-laravel\"}}', NULL, '2026-07-08 01:34:29', '2026-07-08 01:34:29'),
(9, 'default', 'created', 'App\\Models\\User', 'created', 3, NULL, NULL, '{\"attributes\":{\"nama\":\"Prof. Budi Hartono, Ph.D.\",\"email\":\"budi@univ.ac.id\",\"password\":\"$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC\\/.og\\/at2.uheWG\\/igi\",\"role\":\"dosen\",\"status\":true}}', NULL, '2026-07-08 01:34:29', '2026-07-08 01:34:29'),
(10, 'default', 'created', 'App\\Models\\Dosen', 'created', 2, NULL, NULL, '{\"attributes\":{\"user_id\":3,\"nama\":\"Prof. Budi Hartono, Ph.D.\",\"nidn\":\"0412345602\",\"prodi_id\":2,\"email\":\"budi@univ.ac.id\",\"foto\":null,\"google_scholar_id\":\"YsQhCg0AAAAJ\",\"sinta_id\":\"6012346\",\"no_hp\":\"082345678901\",\"alamat\":\"Jl. Pahlawan No. 2, Kota Raya\"}}', NULL, '2026-07-08 01:34:29', '2026-07-08 01:34:29'),
(11, 'default', 'created', 'App\\Models\\Penelitian', 'created', 2, NULL, NULL, '{\"attributes\":{\"dosen_id\":2,\"judul\":\"Audit Tata Kelola Keamanan Informasi Instansi Pemerintah Daerah Berbasis ISO 27001\",\"tahun\":2023,\"jenis_publikasi\":\"Jurnal Internasional Bereputasi\",\"nama_jurnal\":\"Journal of Information Security Research\",\"penulis\":\"Budi Hartono\",\"abstrak\":\"Melakukan asesmen keamanan sistem informasi dan memberikan usulan framework tata kelola keamanan yang efisien.\",\"kata_kunci\":\"Audit, Keamanan Informasi, ISO 27001\",\"link_publikasi\":\"https:\\/\\/scholar.google.com\\/citations?user=YsQhCg0AAAAJ\"}}', NULL, '2026-07-08 01:34:29', '2026-07-08 01:34:29'),
(12, 'default', 'created', 'App\\Models\\Pengabdian', 'created', 2, NULL, NULL, '{\"attributes\":{\"dosen_id\":2,\"judul\":\"Sosialisasi Keamanan Transaksi Digital (Cyber Security) Untuk Pelaku UMKM Desa Makmur\",\"tahun\":2023,\"lokasi\":\"Balai Desa Makmur\",\"skema\":\"Pemberdayaan Masyarakat Wilayah\",\"ketua\":\"Budi Hartono\",\"anggota\":\"Ahmad Subarjo\",\"deskripsi\":\"Mengedukasi pemilik toko kelontong dan industri kreatif lokal tentang perlindungan akun e-commerce dan deteksi penipuan online.\",\"link_dokumentasi\":\"https:\\/\\/desamakmur.go.id\\/sosialisasi-umkm-cyber-security\"}}', NULL, '2026-07-08 01:34:29', '2026-07-08 01:34:29'),
(13, 'default', 'created', 'App\\Models\\User', 'created', 4, 'App\\Models\\User', 1, '{\"attributes\":{\"nama\":\"iya\",\"email\":\"gudang@gmail.com\",\"password\":\"$2y$12$CkNVvrKOwtxV.rTKnV3VXurOLE.peTVa\\/o3uTlP6\\/C4vruByHXDj2\",\"role\":\"dosen\",\"status\":true}}', NULL, '2026-07-08 01:42:05', '2026-07-08 01:42:05'),
(14, 'default', 'updated', 'App\\Models\\User', 'updated', 4, 'App\\Models\\User', 1, '{\"attributes\":{\"nama\":\"coba\",\"email\":\"gudang@gmail.com\",\"password\":\"$2y$12$xanLJyQlGQLEELWtTWG0w.z1I9tdLIC6X8Nj0lINBk.Ums5OZ6FD6\",\"role\":\"dosen\",\"status\":false},\"old\":{\"nama\":\"iya\",\"email\":\"gudang@gmail.com\",\"password\":\"$2y$12$CkNVvrKOwtxV.rTKnV3VXurOLE.peTVa\\/o3uTlP6\\/C4vruByHXDj2\",\"role\":\"dosen\",\"status\":true}}', NULL, '2026-07-08 01:43:13', '2026-07-08 01:43:13'),
(15, 'default', 'updated', 'App\\Models\\User', 'updated', 4, 'App\\Models\\User', 1, '{\"attributes\":{\"nama\":\"coba\",\"email\":\"gudang@gmail.com\",\"password\":\"$2y$12$kWyy8QLcJeNykyeKNM\\/RJeIx5drqmo5zKrY4SMhptEk\\/aohXquTeS\",\"role\":\"dosen\",\"status\":true},\"old\":{\"nama\":\"coba\",\"email\":\"gudang@gmail.com\",\"password\":\"$2y$12$xanLJyQlGQLEELWtTWG0w.z1I9tdLIC6X8Nj0lINBk.Ums5OZ6FD6\",\"role\":\"dosen\",\"status\":false}}', NULL, '2026-07-08 01:43:29', '2026-07-08 01:43:29');

-- --------------------------------------------------------

--
-- Table structure for table `dosen`
--

CREATE TABLE `dosen` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `nidn` varchar(255) DEFAULT NULL,
  `prodi_id` bigint(20) UNSIGNED DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `google_scholar_id` varchar(255) DEFAULT NULL,
  `sinta_id` varchar(255) DEFAULT NULL,
  `no_hp` varchar(255) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dosen`
--

INSERT INTO `dosen` (`id`, `user_id`, `nama`, `nidn`, `prodi_id`, `email`, `foto`, `google_scholar_id`, `sinta_id`, `no_hp`, `alamat`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 2, 'Dr. Ahmad Subarjo, M.T.', '0412345601', 1, 'ahmad@univ.ac.id', NULL, 'eR7X_wIAAAAJ', '6012345', '081234567890', 'Jl. Merdeka No. 1, Kota Raya', '2026-07-08 01:34:29', '2026-07-08 01:34:29', NULL),
(2, 3, 'Prof. Budi Hartono, Ph.D.', '0412345602', 2, 'budi@univ.ac.id', NULL, 'YsQhCg0AAAAJ', '6012346', '082345678901', 'Jl. Pahlawan No. 2, Kota Raya', '2026-07-08 01:34:29', '2026-07-08 01:34:29', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_07_05_000000_create_program_studi_table', 1),
(6, '2026_07_05_000001_create_dosen_table', 1),
(7, '2026_07_06_000001_create_penelitian_table', 1),
(8, '2026_07_06_000002_create_pengabdian_table', 1),
(9, '2026_07_06_080801_create_activity_log_table', 1),
(10, '2026_07_06_080802_add_event_column_to_activity_log_table', 1),
(11, '2026_07_06_080803_add_batch_uuid_column_to_activity_log_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `penelitian`
--

CREATE TABLE `penelitian` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `dosen_id` bigint(20) UNSIGNED NOT NULL,
  `judul` text NOT NULL,
  `tahun` int(11) NOT NULL,
  `jenis_publikasi` varchar(255) NOT NULL,
  `nama_jurnal` varchar(255) NOT NULL,
  `penulis` varchar(255) NOT NULL,
  `abstrak` text DEFAULT NULL,
  `kata_kunci` varchar(255) DEFAULT NULL,
  `link_publikasi` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penelitian`
--

INSERT INTO `penelitian` (`id`, `dosen_id`, `judul`, `tahun`, `jenis_publikasi`, `nama_jurnal`, `penulis`, `abstrak`, `kata_kunci`, `link_publikasi`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'Penerapan Deep Learning Untuk Klasifikasi Kanker Kulit Menggunakan Convolutional Neural Network', 2024, 'Jurnal Internasional Bereputasi', 'International Journal of Health Sciences', 'Ahmad Subarjo, Budi Hartono', 'Penelitian ini membahas tentang pemanfaatan arsitektur CNN ResNet-50 untuk mengidentifikasi lesi kulit dengan akurasi hingga 94.5%. Hasil penelitian diharapkan dapat membantu diagnosa dini kanker kulit.', 'Deep Learning, CNN, Kanker Kulit', 'https://doi.org/10.1016/j.ijhs.2024.01', '2026-07-08 01:34:29', '2026-07-08 01:34:29', NULL),
(2, 2, 'Audit Tata Kelola Keamanan Informasi Instansi Pemerintah Daerah Berbasis ISO 27001', 2023, 'Jurnal Internasional Bereputasi', 'Journal of Information Security Research', 'Budi Hartono', 'Melakukan asesmen keamanan sistem informasi dan memberikan usulan framework tata kelola keamanan yang efisien.', 'Audit, Keamanan Informasi, ISO 27001', 'https://scholar.google.com/citations?user=YsQhCg0AAAAJ', '2026-07-08 01:34:29', '2026-07-08 01:34:29', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pengabdian`
--

CREATE TABLE `pengabdian` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `dosen_id` bigint(20) UNSIGNED NOT NULL,
  `judul` text NOT NULL,
  `tahun` int(11) NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `skema` varchar(255) NOT NULL,
  `ketua` varchar(255) DEFAULT NULL,
  `anggota` varchar(255) DEFAULT NULL,
  `deskripsi` text NOT NULL,
  `link_dokumentasi` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengabdian`
--

INSERT INTO `pengabdian` (`id`, `dosen_id`, `judul`, `tahun`, `lokasi`, `skema`, `ketua`, `anggota`, `deskripsi`, `link_dokumentasi`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'Peningkatan Keterampilan Coding Siswa SMK 1 Kota Raya Melalui Pelatihan Framework Laravel 11', 2024, 'SMK Negeri 1 Kota Raya', 'Pemberdayaan Kemitraan Masyarakat', 'Ahmad Subarjo', 'Budi Hartono', 'Pengabdian berupa workshop 3 hari pembuatan web CRUD menggunakan Laravel, bertujuan mempersiapkan siswa untuk sertifikasi industri.', 'https://smkn1kotaraya.sch.id/kegiatan-pelatihan-laravel', '2026-07-08 01:34:29', '2026-07-08 01:34:29', NULL),
(2, 2, 'Sosialisasi Keamanan Transaksi Digital (Cyber Security) Untuk Pelaku UMKM Desa Makmur', 2023, 'Balai Desa Makmur', 'Pemberdayaan Masyarakat Wilayah', 'Budi Hartono', 'Ahmad Subarjo', 'Mengedukasi pemilik toko kelontong dan industri kreatif lokal tentang perlindungan akun e-commerce dan deteksi penipuan online.', 'https://desamakmur.go.id/sosialisasi-umkm-cyber-security', '2026-07-08 01:34:29', '2026-07-08 01:34:29', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `program_studi`
--

CREATE TABLE `program_studi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_prodi` varchar(255) NOT NULL,
  `fakultas` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `program_studi`
--

INSERT INTO `program_studi` (`id`, `nama_prodi`, `fakultas`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Informatika', 'Fakultas Ilmu Komputer', '2026-07-08 01:34:24', '2026-07-08 01:34:24', NULL),
(2, 'Sistem Informasi', 'Fakultas Ilmu Komputer', '2026-07-08 01:34:28', '2026-07-08 01:34:28', NULL),
(3, 'Teknologi Informasi', 'Fakultas Ilmu Komputer', '2026-07-08 01:34:28', '2026-07-08 01:34:28', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'dosen',
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `status`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Super Admin', 'admin@univ.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1, NULL, '2026-07-08 01:34:29', '2026-07-08 01:34:29', NULL),
(2, 'Dr. Ahmad Subarjo, M.T.', 'ahmad@univ.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'dosen', 1, NULL, '2026-07-08 01:34:29', '2026-07-08 01:34:29', NULL),
(3, 'Prof. Budi Hartono, Ph.D.', 'budi@univ.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'dosen', 1, NULL, '2026-07-08 01:34:29', '2026-07-08 01:34:29', NULL),
(4, 'coba', 'gudang@gmail.com', '$2y$12$kWyy8QLcJeNykyeKNM/RJeIx5drqmo5zKrY4SMhptEk/aohXquTeS', 'dosen', 1, NULL, '2026-07-08 01:42:05', '2026-07-08 01:43:29', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subject` (`subject_type`,`subject_id`),
  ADD KEY `causer` (`causer_type`,`causer_id`),
  ADD KEY `activity_log_log_name_index` (`log_name`);

--
-- Indexes for table `dosen`
--
ALTER TABLE `dosen`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `dosen_email_unique` (`email`),
  ADD KEY `dosen_user_id_foreign` (`user_id`),
  ADD KEY `dosen_prodi_id_foreign` (`prodi_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `penelitian`
--
ALTER TABLE `penelitian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `penelitian_dosen_id_foreign` (`dosen_id`);

--
-- Indexes for table `pengabdian`
--
ALTER TABLE `pengabdian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pengabdian_dosen_id_foreign` (`dosen_id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `program_studi`
--
ALTER TABLE `program_studi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `dosen`
--
ALTER TABLE `dosen`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `penelitian`
--
ALTER TABLE `penelitian`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pengabdian`
--
ALTER TABLE `pengabdian`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `program_studi`
--
ALTER TABLE `program_studi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `dosen`
--
ALTER TABLE `dosen`
  ADD CONSTRAINT `dosen_prodi_id_foreign` FOREIGN KEY (`prodi_id`) REFERENCES `program_studi` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `dosen_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `penelitian`
--
ALTER TABLE `penelitian`
  ADD CONSTRAINT `penelitian_dosen_id_foreign` FOREIGN KEY (`dosen_id`) REFERENCES `dosen` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pengabdian`
--
ALTER TABLE `pengabdian`
  ADD CONSTRAINT `pengabdian_dosen_id_foreign` FOREIGN KEY (`dosen_id`) REFERENCES `dosen` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
