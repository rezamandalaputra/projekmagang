-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sep 24, 2025 at 03:46 PM
-- Server version: 8.0.30
-- PHP Version: 8.3.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `projekmagang`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` bigint UNSIGNED NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$12$2EhEMoYVBd8uS.exIobd7uJpiBs.GC5Naz6jSny9qaqk0j9WX7KLy', '2025-09-22 11:30:10', '2025-09-22 11:30:10');

-- --------------------------------------------------------

--
-- Table structure for table `approval_cuti`
--

CREATE TABLE `approval_cuti` (
  `id` bigint UNSIGNED NOT NULL,
  `cuti_id` bigint UNSIGNED NOT NULL,
  `nip_approver` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `level` enum('petugas_cuti','atasan','ketua') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','disetujui','ditolak','ditangguhkan','waiting') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cuti`
--

CREATE TABLE `cuti` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nip` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_pengajuan` date NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `lama_cuti` int NOT NULL,
  `jenis_cuti` enum('tahunan','besar','sakit','melahirkan','alasan_penting','diluar_tanggungan_negara') COLLATE utf8mb4_unicode_ci NOT NULL,
  `alasan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','disetujui','ditolak','dibatalkan','menunggu_pembatalan','disesuaikan','ditangguhkan') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `nomor_surat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jatah_dikurangi` tinyint(1) NOT NULL DEFAULT '0',
  `pengurangan_detail` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jatah_cuti`
--

CREATE TABLE `jatah_cuti` (
  `id` bigint UNSIGNED NOT NULL,
  `nip` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun` year NOT NULL,
  `jatah_cuti_tahunan` int NOT NULL DEFAULT '12',
  `sisa_cuti` int NOT NULL DEFAULT '12',
  `sisa_cuti_N1` int NOT NULL DEFAULT '0',
  `sisa_cuti_N2` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jatah_cuti`
--

INSERT INTO `jatah_cuti` (`id`, `nip`, `tahun`, `jatah_cuti_tahunan`, `sisa_cuti`, `sisa_cuti_N1`, `sisa_cuti_N2`, `created_at`, `updated_at`) VALUES
(425, '197011261996031002', 2025, 12, 12, 2, 0, '2025-09-23 21:11:38', '2025-09-24 00:42:04'),
(426, '196907061996031002', 2025, 12, 12, 11, 0, '2025-09-23 21:11:38', '2025-09-24 00:42:29'),
(427, '196106211986121001', 2025, 12, 12, 0, 0, '2025-09-23 21:11:39', '2025-09-23 21:11:39'),
(428, '196008241988031002', 2025, 12, 0, 0, 0, '2025-09-23 21:11:39', '2025-09-23 21:33:51'),
(429, '196109121988031002', 2025, 12, 3, 0, 0, '2025-09-23 21:11:39', '2025-09-24 00:15:11'),
(430, '196112211992122001', 2025, 12, 11, 0, 0, '2025-09-23 21:11:40', '2025-09-23 21:34:42'),
(431, '196307201992121001', 2025, 12, 12, 6, 0, '2025-09-23 21:11:40', '2025-09-23 21:35:25'),
(432, '196811181992121001', 2025, 12, 12, 2, 0, '2025-09-23 21:11:40', '2025-09-24 00:42:46'),
(433, '196205081993031002', 2025, 12, 12, 0, 0, '2025-09-23 21:11:41', '2025-09-23 21:11:41'),
(434, '196506051990031001', 2025, 12, 3, 0, 0, '2025-09-23 21:11:41', '2025-09-23 21:37:04'),
(435, '196410231989031002', 2025, 12, 12, 0, 0, '2025-09-23 21:11:42', '2025-09-23 21:11:42'),
(436, '196502171986051002', 2025, 12, 6, 0, 0, '2025-09-23 21:11:42', '2025-09-23 21:39:06'),
(437, '196607191996031001', 2025, 12, 12, 5, 0, '2025-09-23 21:11:42', '2025-09-23 21:39:39'),
(438, '196512111996031002', 2025, 12, 12, 9, 0, '2025-09-23 21:11:43', '2025-09-23 21:40:02'),
(439, '196704041996031001', 2025, 12, 11, 0, 0, '2025-09-23 21:11:43', '2025-09-24 00:10:28'),
(440, '196904201996031003', 2025, 12, 11, 0, 0, '2025-09-23 21:11:43', '2025-09-23 22:49:15'),
(441, '196609011996031002', 2025, 12, 11, 0, 0, '2025-09-23 21:11:44', '2025-09-24 00:43:02'),
(442, '196210051996031001', 2025, 12, 12, 0, 0, '2025-09-23 21:11:44', '2025-09-23 21:11:44'),
(443, '196807121996031002', 2025, 12, 9, 0, 0, '2025-09-23 21:11:44', '2025-09-23 21:41:21'),
(444, '196507061988031007', 2025, 12, 12, 6, 0, '2025-09-23 21:11:45', '2025-09-24 00:43:15'),
(445, '197412041999032006', 2025, 12, 9, 0, 0, '2025-09-23 21:11:45', '2025-09-24 00:15:32'),
(446, '197301071997121001', 2025, 12, 8, 0, 0, '2025-09-23 21:11:45', '2025-09-23 21:41:46'),
(447, '197202261998031003', 2025, 12, 12, 0, 0, '2025-09-23 21:11:46', '2025-09-23 21:11:46'),
(448, '197004241999031002', 2025, 12, 12, 0, 0, '2025-09-23 21:11:46', '2025-09-23 21:11:46'),
(449, '197204091994031004', 2025, 12, 12, 0, 0, '2025-09-23 21:11:46', '2025-09-23 21:11:46'),
(450, '197806052000121003', 2025, 12, 8, 0, 0, '2025-09-23 21:11:47', '2025-09-24 00:03:26'),
(451, '197704152000122001', 2025, 12, 12, 3, 0, '2025-09-23 21:11:47', '2025-09-23 21:43:58'),
(452, '197608062001121009', 2025, 12, 11, 0, 0, '2025-09-23 21:11:47', '2025-09-24 00:05:23'),
(453, '197811242001121002', 2025, 12, 12, 2, 0, '2025-09-23 21:11:48', '2025-09-23 21:45:12'),
(454, '197906072002121001', 2025, 12, 10, 0, 0, '2025-09-23 21:11:48', '2025-09-23 21:44:50'),
(455, '197604092002121004', 2025, 12, 6, 0, 0, '2025-09-23 21:11:48', '2025-09-24 00:13:38'),
(456, '197703052002121003', 2025, 12, 12, 0, 0, '2025-09-23 21:11:49', '2025-09-23 21:11:49'),
(457, '197510142002121002', 2025, 12, 8, 0, 0, '2025-09-23 21:11:49', '2025-09-24 00:14:21'),
(458, '197006222006041001', 2025, 12, 12, 11, 0, '2025-09-23 21:11:49', '2025-09-24 00:16:18'),
(459, '197009231999031001', 2025, 12, 7, 0, 0, '2025-09-23 21:11:50', '2025-09-24 00:15:54'),
(460, '197804172001122003', 2025, 12, 12, 4, 0, '2025-09-23 21:11:50', '2025-09-24 00:24:05'),
(461, '198203132007042001', 2025, 12, 7, 0, 0, '2025-09-23 21:11:50', '2025-09-24 00:24:40'),
(462, '197601281998032001', 2025, 12, 4, 0, 0, '2025-09-23 21:11:51', '2025-09-24 00:25:18'),
(463, '196611301991031003', 2025, 12, 12, 0, 0, '2025-09-23 21:11:51', '2025-09-23 21:11:51'),
(464, '197503282000031002', 2025, 12, 12, 6, 0, '2025-09-23 21:11:51', '2025-09-24 00:26:00'),
(465, '197110251994032003', 2025, 12, 12, 2, 0, '2025-09-23 21:11:52', '2025-09-24 00:26:28'),
(466, '197012081993031003', 2025, 12, 12, 0, 0, '2025-09-23 21:11:52', '2025-09-23 21:11:52'),
(467, '197708122006042001', 2025, 12, 12, 1, 0, '2025-09-23 21:11:52', '2025-09-24 00:27:17'),
(468, '197510302002121003', 2025, 12, 12, 6, 0, '2025-09-23 21:11:53', '2025-09-24 00:27:55'),
(469, '198307272008051001', 2025, 12, 12, 5, 0, '2025-09-23 21:11:53', '2025-09-24 00:28:12'),
(470, '198312222009042006', 2025, 12, 12, 5, 0, '2025-09-23 21:11:53', '2025-09-24 00:28:27'),
(471, '198403042009041004', 2025, 12, 12, 0, 0, '2025-09-23 21:11:54', '2025-09-23 21:11:54'),
(472, '198106192006042005', 2025, 12, 5, 0, 0, '2025-09-23 21:11:54', '2025-09-24 00:29:06'),
(473, '198110232006042002', 2025, 12, 9, 0, 0, '2025-09-23 21:11:54', '2025-09-24 00:29:24'),
(474, '199103162014032001', 2025, 12, 9, 0, 0, '2025-09-23 21:11:55', '2025-09-24 00:30:16'),
(475, '198704212006041003', 2025, 12, 8, 0, 0, '2025-09-23 21:11:55', '2025-09-24 00:29:55'),
(476, '196903121993031003', 2025, 12, 12, 0, 0, '2025-09-23 21:11:55', '2025-09-23 21:11:55'),
(477, '197008301989031001', 2025, 12, 12, 0, 0, '2025-09-23 21:11:56', '2025-09-23 21:11:56'),
(478, '197311161994031004', 2025, 12, 12, 0, 0, '2025-09-23 21:11:56', '2025-09-23 21:11:56'),
(479, '197705012005021002', 2025, 12, 12, 5, 0, '2025-09-23 21:11:56', '2025-09-24 00:31:17'),
(480, '197506281994032001', 2025, 12, 12, 4, 0, '2025-09-23 21:11:57', '2025-09-24 00:18:09'),
(481, '198905252020121006', 2025, 12, 7, 0, 0, '2025-09-23 21:11:57', '2025-09-24 00:40:49'),
(482, '199603032024051001', 2025, 12, 9, 0, 0, '2025-09-23 21:11:57', '2025-09-24 00:39:09'),
(483, '199406192025061004', 2025, 12, 12, 0, 0, '2025-09-23 21:11:58', '2025-09-23 21:11:58'),
(484, '196905221993031003', 2025, 12, 3, 0, 0, '2025-09-23 21:11:58', '2025-09-24 00:18:30'),
(485, '198707172011011008', 2025, 12, 7, 0, 0, '2025-09-23 21:11:58', '2025-09-24 00:32:39'),
(486, '199906172024052001', 2025, 12, 9, 0, 0, '2025-09-23 21:11:59', '2025-09-24 00:39:56'),
(487, '199705282025061006', 2025, 12, 12, 0, 0, '2025-09-23 21:11:59', '2025-09-23 21:11:59'),
(488, '197207051997032004', 2025, 12, 2, 0, 0, '2025-09-23 21:11:59', '2025-09-24 00:17:44'),
(489, '198109302009122002', 2025, 12, 3, 0, 0, '2025-09-23 21:12:00', '2025-09-24 00:31:47'),
(490, '198109192014081004', 2025, 12, 12, 1, 0, '2025-09-23 21:12:00', '2025-09-24 00:34:12'),
(491, '200007032024052001', 2025, 12, 9, 0, 0, '2025-09-23 21:12:00', '2025-09-24 00:40:31'),
(492, '199812132024052003', 2025, 12, 9, 0, 0, '2025-09-23 21:12:01', '2025-09-24 00:40:12'),
(493, '200103202025061010', 2025, 12, 12, 0, 0, '2025-09-23 21:12:01', '2025-09-23 21:12:01'),
(494, '199311122025062008', 2025, 12, 12, 0, 0, '2025-09-23 21:12:01', '2025-09-23 21:12:01'),
(495, '198206272009122002', 2025, 12, 5, 0, 0, '2025-09-23 21:12:02', '2025-09-24 00:21:28'),
(496, '199011192020122006', 2025, 12, 4, 0, 0, '2025-09-23 21:12:02', '2025-09-24 00:33:17'),
(497, '199308272020122008', 2025, 12, 8, 0, 0, '2025-09-23 21:12:02', '2025-09-24 00:33:36'),
(498, '197711212006041002', 2025, 12, 12, 0, 0, '2025-09-23 21:12:03', '2025-09-23 21:12:03'),
(499, '197103021993032001', 2025, 12, 12, 0, 0, '2025-09-23 21:12:03', '2025-09-23 21:12:03'),
(500, '199004082019032007', 2025, 12, 11, 0, 0, '2025-09-23 21:12:03', '2025-09-24 00:33:01'),
(501, '198804062022032001', 2025, 12, 10, 0, 0, '2025-09-23 21:12:04', '2025-09-24 00:41:45'),
(502, '197011102014081001', 2025, 12, 12, 0, 0, '2025-09-23 21:12:04', '2025-09-23 21:12:04'),
(503, '197809212006041004', 2025, 12, 5, 0, 0, '2025-09-23 21:12:04', '2025-09-24 00:20:53'),
(504, '199412192020122005', 2025, 12, 12, 1, 0, '2025-09-23 21:12:05', '2025-09-24 00:33:55'),
(505, '199802112020122002', 2025, 12, 9, 0, 0, '2025-09-23 21:12:05', '2025-09-24 00:41:04'),
(506, '200011262022032001', 2025, 12, 11, 0, 0, '2025-09-23 21:12:05', '2025-09-24 00:38:27');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(33, '2025_08_20_084635_create_user_table', 1),
(34, '2025_08_20_084638_create_admins_table', 1),
(35, '2025_08_20_084642_create_cuti_table', 1),
(36, '2025_08_20_084645_create_jatah_cuti_table', 1),
(37, '2025_08_26_012522_create_approval_cuti_table', 1),
(38, '2025_08_26_012931_create_riwayat_cuti_table', 1),
(39, '2025_09_19_041255_create_sessions_table', 1),
(40, '2025_09_22_032046_add_cancellation_status_to_cuti_table', 1),
(41, '2025_09_22_060400_add_atasan_nip_to_user_table', 1),
(43, '2025_09_22_110323_add_adjusted_status_to_cuti_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_cuti`
--

CREATE TABLE `riwayat_cuti` (
  `id` bigint UNSIGNED NOT NULL,
  `cuti_id` bigint UNSIGNED NOT NULL,
  `nip_approver` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `level` enum('petugas_cuti','atasan','ketua') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','disetujui','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `waktu_aksi` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('n9oz7XYnUYkNXivoB3K6wCA1zJAMK9sGs6xlYPaH', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:143.0) Gecko/20100101 Firefox/143.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiWEJTVmJwazBWNGppenFUWVhkb1Nia0REdjJKanhwb0t3TTE4dXpmSSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO31zOjUyOiJsb2dpbl9hZG1pbl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1758728727);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `nip` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('pegawai','petugas_cuti','atasan','ketua') COLLATE utf8mb4_unicode_ci NOT NULL,
  `atasan_nip` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jabatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `unit_kerja` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pengadilan Negeri Sidoarjo Kelas 1A Khusus',
  `gol_ruang` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `masa_kerja` int DEFAULT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_telp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`nip`, `nama`, `password`, `role`, `atasan_nip`, `jabatan`, `unit_kerja`, `gol_ruang`, `masa_kerja`, `alamat`, `no_telp`, `created_at`, `updated_at`) VALUES
('196008241988031002', 'AGUS PAMBUDI, S.H.', '$2y$12$VWr7lz24XQ.Ya2ekoTR3lO0tHp0HLJMBnrb489MHrC8S91MILmVs2', 'pegawai', NULL, 'HAKIM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, NULL, NULL, NULL, '2025-09-23 21:11:39', '2025-09-23 21:33:51'),
('196106211986121001', 'MOCH. TAUFIK TATAS PRIHYANTONO, S.H.', '$2y$12$EJ8aCVL9oCqWxTe.L8kD8uxr78uLeRJ5MAbq6DTFeEBeoy9FjhUgu', 'pegawai', NULL, 'HAKIM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, 38, '', '', '2025-09-23 21:11:39', '2025-09-23 21:11:39'),
('196109121988031002', 'SUPRAYOGI, S.H., M.H.', '$2y$12$ZrGtwkMvHN4szBQsNEnXne/zixj5.y9E659mCul5j.aRSiYYepFJK', 'pegawai', NULL, 'HAKIM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, 37, NULL, NULL, '2025-09-23 21:11:39', '2025-09-24 00:15:11'),
('196112211992122001', 'DEWI ISWANI, S.H., M.H.', '$2y$12$oLnkk3vgr53U8WMBwVpgkOYuC2h3RVQsJ9aJk2n/T5nrcoSTZiu.e', 'pegawai', NULL, 'HAKIM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, 32, NULL, NULL, '2025-09-23 21:11:40', '2025-09-23 21:34:42'),
('196205081993031002', 'HARTO PANCONO, S.H., M.H.', '$2y$12$Wh0f6BZ8KmZhnfM4tjYGZOQzAuheDiCrEVnNYAO5GdsLN/qzuqecK', 'pegawai', NULL, 'HAKIM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, 32, '', '', '2025-09-23 21:11:41', '2025-09-23 21:11:41'),
('196210051996031001', 'H. BAWONO EFFENDI, S.H., M.H.', '$2y$12$jTxL4mLKoiQdqUfzIGovheuRdb3ngvsNF8eG9aU0Ha5KCSt/gMKuu', 'pegawai', NULL, 'HAKIM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, 29, '', '', '2025-09-23 21:11:44', '2025-09-23 21:11:44'),
('196307201992121001', 'YULI EFFENDI, S.H., M.Hum.', '$2y$12$Ggguqtc6D6R0aXx5jrCQ3./enis2Eo0qg52W10Pn81exdrrimACci', 'pegawai', NULL, 'HAKIM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, 32, NULL, NULL, '2025-09-23 21:11:40', '2025-09-23 21:35:25'),
('196410231989031002', 'MOH. FATKAN, S.H., M.Hum.', '$2y$12$zlGCBkqYyuDdCXGA9pl.tuIEz4vjVuPxxE39K7z/mEr.L7KoMEtO6', 'pegawai', NULL, 'HAKIM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, 36, NULL, NULL, '2025-09-23 21:11:42', '2025-09-23 21:37:47'),
('196502171986051002', 'ARKANU, S.H., M.Hum.', '$2y$12$jnsQngCEHGrUNQoeDslkruD/Mb2H/nx7vle64XXQOJDK23R74Z/T.', 'pegawai', NULL, 'HAKIM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, 39, NULL, NULL, '2025-09-23 21:11:42', '2025-09-23 21:38:35'),
('196506051990031001', 'BAMBANG TRENGGONO, S.H., M.H.', '$2y$12$Rw32TGTCngg6a2.Gx21CTeLqt1wuEwm2dEAwie8R2gA5RJoZUjt1G', 'pegawai', NULL, 'HAKIM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, 35, NULL, NULL, '2025-09-23 21:11:41', '2025-09-23 21:37:04'),
('196507061988031007', 'NYOMAN SUHARTA, S.H.', '$2y$12$UH/Hq3icr0WwoduHbAqeMubPZmHFSqu6OTJ7X3s87C8/kkTjK2PVG', 'pegawai', NULL, 'HAKIM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, 37, NULL, NULL, '2025-09-23 21:11:45', '2025-09-24 00:43:15'),
('196512111996031002', 'SLAMET SETIO UTOMO, S.H.', '$2y$12$S9pWEgN1PADeBgN8LKTTvOYKdDk74L3idb0eH.fzh0aKCDD5Zq8ha', 'pegawai', NULL, 'HAKIM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, 29, NULL, NULL, '2025-09-23 21:11:43', '2025-09-23 21:40:02'),
('196607191996031001', 'HERU DINARTO, S.H., M.H.', '$2y$12$5HxmLodT1.2aaIqEnqsduusUAdrL9XMavq3neRCJXoUJ9yBMr9DBi', 'pegawai', NULL, 'HAKIM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, 29, NULL, NULL, '2025-09-23 21:11:42', '2025-09-23 21:39:39'),
('196609011996031002', 'RIYONO, S.H., M.H.', '$2y$12$Gya07IL6mb.cKKfYha6fwO23h4mnx9IxCHDrRE.iAz.9FU2DUGYiq', 'pegawai', NULL, 'HAKIM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, 29, NULL, NULL, '2025-09-23 21:11:44', '2025-09-24 00:43:02'),
('196611301991031003', 'BOENGAH HARJANTO, S.H.', '$2y$12$8TbFVep.nyuRTzvk93yCBO9WLk0pf4bDYUjwWbvXc1lM5.qZdZh3a', 'pegawai', NULL, 'PANITERA PENGGANTI', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Tingkat I - III/d', 34, NULL, NULL, '2025-09-23 21:11:51', '2025-09-24 00:25:35'),
('196704041996031001', 'SYAFRIL P. BATUBARA, S.H., M.H.', '$2y$12$TOXL/avF56wmM9piOFIQauqVtcpO4yVK48LEZ5ZZRXBsoztbDt7du', 'pegawai', NULL, 'HAKIM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, 29, NULL, NULL, '2025-09-23 21:11:43', '2025-09-23 21:40:27'),
('196807121996031002', 'KADARWOKO, S.H., M.Hum.', '$2y$12$YYEu8hkQJutZz4VHCJHKu.GDOG5w5RZuzWAhKnh/TjLeeRxWXiTEm', 'pegawai', NULL, 'HAKIM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, 29, NULL, NULL, '2025-09-23 21:11:44', '2025-09-23 21:41:21'),
('196811181992121001', 'RIANTO ADAM PONTOH, S.H., M.Hum.', '$2y$12$WBpXg1p9Bb8WdeK44ufWPupWMokcArkvPKps5.91Q5Pej0cPG9dyy', 'pegawai', NULL, 'HAKIM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, 32, NULL, NULL, '2025-09-23 21:11:40', '2025-09-24 00:42:46'),
('196903121993031003', 'ANANG ACHMAD FITHON, S.H.', '$2y$12$BPTZvZ2kq6H7dJ33goSLAuwLgGjtme6gyxA5WyS.lBt0.1cXkjKAO', 'pegawai', NULL, 'JURU SITA', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Tingkat I - III/d', 32, NULL, NULL, '2025-09-23 21:11:55', '2025-09-24 00:30:33'),
('196904201996031003', 'DODDY HENDRASAKTI, S.H.', '$2y$12$BmwMI7x0vYntDgREik8VU.OMI1uqNO0OC2jRjflPvArbm8KwnrXdO', 'pegawai', NULL, 'HAKIM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, 29, NULL, NULL, '2025-09-23 21:11:43', '2025-09-24 00:43:32'),
('196905221993031003', 'SUPARMAN, S.H.', '$2y$12$ubVjbUSZZ9m.Or3pXFtbqO4am/EVeGcTt3H5gVXvM4sQLy2Zm5R8u', 'atasan', NULL, 'PANMUD HUKUM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Tingkat I - III/d', 32, NULL, NULL, '2025-09-23 21:11:58', '2025-09-24 00:18:30'),
('196907061996031002', 'H. RIDWAN, S.H., M.H. (WKPN)', '$2y$12$37K4oql2JfPbtZBE6YHsk.2i7fJrUj7vClDwN28/umuN8anpo/SWu', 'atasan', NULL, 'HAKIM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, 29, NULL, NULL, '2025-09-23 21:11:38', '2025-09-24 00:42:29'),
('197004241999031002', 'HENENG PUJADI, S.H., M.H', '$2y$12$inqEM4HjAw10sN0dKVWsZuC8TL.3D8mTCbgsGS5mJ382ShWFg2HcO', 'pegawai', NULL, 'HAKIM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, 26, '', '', '2025-09-23 21:11:46', '2025-09-23 21:11:46'),
('197006222006041001', 'SYAHRIR, S.T., S.H.', '$2y$12$6921A88.8516yBqqkGZ9pO.dH.hrWD2bYerj2sAiDAQOmMiZnp3Zm', 'atasan', NULL, 'SEKRETARIS', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Pembina - IV/a', 19, NULL, NULL, '2025-09-23 21:11:49', '2025-09-24 00:16:18'),
('197008301989031001', 'SAMBODO RAHARDJO, S.H.', '$2y$12$/fplkCliELv4o212ji1IYu/kpBseW08AjhnmumRXda4WXSVoSVlma', 'pegawai', NULL, 'JURU SITA', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Tingkat I - III/d', 36, NULL, NULL, '2025-09-23 21:11:56', '2025-09-24 00:30:45'),
('197009231999031001', 'H. RUDY HARTONO, S.H, M.H.', '$2y$12$ArnrSjA9lJ7d.tVtjUjh/ukQmuCHP7JfWefN8k.l9Cu2v.MGEBJt2', 'atasan', NULL, 'PANITERA', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Pembina Tingkat I - IV/b', 26, NULL, NULL, '2025-09-23 21:11:50', '2025-09-24 00:15:54'),
('197011102014081001', 'KHUSYAIRI', '$2y$12$6UN9s9rxnecBRgXzYpzCY.hsrNquvV8MCDapPllWPaUHa9uTaOgce', 'pegawai', NULL, 'PENGADMINISTRASI PERKANTORAN', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Pengatur - II/c', 11, NULL, NULL, '2025-09-23 21:12:04', '2025-09-24 00:41:31'),
('197011261996031002', 'DARIUS NAFTALI, S.H., M.H. (KPN)', '$2y$12$5M8zZwRzMaOnIHfemIRGIuLDGOlRLdfcc.0LeNW6p5aMVj0LM8Nk.', 'ketua', NULL, 'KETUA', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, 29, NULL, NULL, '2025-09-23 21:11:38', '2025-09-24 00:42:04'),
('197012081993031003', 'DENDY PRASETIJO, S.H.', '$2y$12$YhDYS5cgYMfDBLwQ68KvwO7xZ8jBT/miyopGav3ngsr9pq2Bnh72m', 'pegawai', NULL, 'PANITERA PENGGANTI', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Tingkat I - III/d', 32, '', '', '2025-09-23 21:11:52', '2025-09-23 21:11:52'),
('197103021993032001', 'SOETJI RELAWATI, S.H.', '$2y$12$QgJiAc25R0AC1Cwq7JOD5e8MqX8lD7A7jg11XZq.Z9Ufr7MZh8aDi', 'pegawai', NULL, 'PENGOLAH DATA DAN INFORMASI', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Tingkat I - III/d', 32, NULL, NULL, '2025-09-23 21:12:03', '2025-09-24 00:32:10'),
('197110251994032003', 'ENDANG KUSRINI, S.H.', '$2y$12$.MK24lr3wICy30yfrH4AeOq71UmJZ3y.8fJrpaZldOWQY.5Qx6Pke', 'pegawai', NULL, 'PANITERA PENGGANTI', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Tingkat I - III/d', 31, NULL, NULL, '2025-09-23 21:11:52', '2025-09-24 00:26:28'),
('197202261998031003', 'JONI KONDOLELE, S.H., M.M', '$2y$12$KTUqgOMbLswxbADly8ewfuUHkXxgWfimITNBOlCwRdfew.5HTewQu', 'pegawai', NULL, 'HAKIM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, 27, '', '', '2025-09-23 21:11:46', '2025-09-23 21:11:46'),
('197204091994031004', 'IRIANTO PRIJATNA UTAMA, S.H., M.Hum.', '$2y$12$RGrR8A9grVhrdYWPRfQDyOQp/RHqYpRmwbPKeHUw4qFkffLW1DMdu', 'pegawai', NULL, 'HAKIM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, 31, NULL, NULL, '2025-09-23 21:11:46', '2025-09-23 21:42:06'),
('197207051997032004', 'ADE YULIANTI WAHYUNI, S.H., M.H.', '$2y$12$bv9e.m3UzzGkGBN9Nre.SOVFJRlgfM2Pjrzg9OzfY98J1xZME99LK', 'atasan', NULL, 'PANMUD PERDATA', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Pembina - IV/a', 28, NULL, NULL, '2025-09-23 21:11:59', '2025-09-24 00:17:44'),
('197301071997121001', 'SYORS MAMBRASAR, S.H., M.H', '$2y$12$J4c7eaMfAKJhlJmZx4JyNuM3kIaixomSoMXH/BZbxvNv4rnpxpcjG', 'pegawai', NULL, 'HAKIM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, 27, NULL, NULL, '2025-09-23 21:11:45', '2025-09-23 21:41:46'),
('197311161994031004', 'MOCH. SYAIFUL, S.H.', '$2y$12$Mxm4sGCyQpHSHY/u0xttiOn5FTPctNM0laDzqUkHPwg2ZCzObDGXC', 'pegawai', NULL, 'JURU SITA', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Tingkat I - III/d', 31, NULL, NULL, '2025-09-23 21:11:56', '2025-09-24 00:30:59'),
('197412041999032006', 'BERLINDA URSULA MAYOR, S.H., L.L.M.', '$2y$12$oY0YQ0g7iaxESinknC8dYehP9nEI4LWKBpY3gCovzKN47h7/n4k1y', 'pegawai', NULL, 'HAKIM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, 26, NULL, NULL, '2025-09-23 21:11:45', '2025-09-24 00:15:32'),
('197503282000031002', 'IFAN SALAFI, S.H.', '$2y$12$S4lT1KuN.7iA07d8Ar7oZ.TMyi1Tez8qlPDr0sY1ts3LYnFTkIntO', 'pegawai', NULL, 'PANITERA PENGGANTI', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Tingkat I - III/d', 25, NULL, NULL, '2025-09-23 21:11:51', '2025-09-24 00:26:00'),
('197506281994032001', 'KUS TRIA PALUPI, S.H., M.H.', '$2y$12$rf47RBhGhiVSabS6k4kuPek3o6aJYLSqgH5lr1C/foTyLQ/wi/0lW', 'atasan', NULL, 'PANMUD PIDANA', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Pembina - IV/a', 31, NULL, NULL, '2025-09-23 21:11:57', '2025-09-24 00:18:09'),
('197510142002121002', 'ROSYADI, S.H., M.H.', '$2y$12$pr4AtSE0QCelNujxFAGzkeaXlRPxP0nZYCFOeY9mOO0fIDn.RcvcC', 'pegawai', NULL, 'HAKIM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, 22, NULL, NULL, '2025-09-23 21:11:49', '2025-09-24 00:14:21'),
('197510302002121003', 'ANDHIKA RAHATMA SURYA, S.H.', '$2y$12$okCvFDY62j6jRiIogWcR6ebZKtMRahLgz/9h8GA5gh/viHPQQyKRq', 'pegawai', NULL, 'PANITERA PENGGANTI', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Tingkat I - III/d', 22, NULL, NULL, '2025-09-23 21:11:53', '2025-09-24 00:27:55'),
('197601281998032001', 'MULIA SRI WIDIYANTI, S.H.', '$2y$12$.rPViBsLwN9AclhkvbGPs.QHjBeElYGzdgbw2rxPVyDBI3dqhieVS', 'pegawai', NULL, 'PANITERA PENGGANTI', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Tingkat I - III/d', 27, NULL, NULL, '2025-09-23 21:11:51', '2025-09-24 00:25:18'),
('197604092002121004', 'AHMAD NUR HIDAYAT, S.H., M.H.', '$2y$12$ypNX/4NhRUoNFe8k346iOeWxfJS8cxPbHPc3AvcoNGtz26nC.EW12', 'pegawai', NULL, 'HAKIM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, 22, NULL, NULL, '2025-09-23 21:11:48', '2025-09-23 21:45:29'),
('197608062001121009', 'DECKY ARIANTO SAFE NITBANI, S.H., M.H.', '$2y$12$ixgy0r/eBd3yWi6NAYeWnug6zwiM3OduG6zeN1WV8wr/8s.iJOKni', 'pegawai', NULL, 'HAKIM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, 23, NULL, NULL, '2025-09-23 21:11:47', '2025-09-23 21:44:30'),
('197703052002121003', 'D HERJUNA WISNU GAUTAMA, S.H., M.Kn.', '$2y$12$P1UpvQ3k26RZl7mAuAVChebcWENGOueWkQIh1nqfVPTVRImxHiyzW', 'pegawai', NULL, 'HAKIM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, 22, NULL, NULL, '2025-09-23 21:11:49', '2025-09-23 21:45:44'),
('197704152000122001', 'YENI EKO PURWANINGSIH, S.H., M.Hum.', '$2y$12$reCORfj49VV9AxkvSoXUB.rP35eC3CwC0uNAv6lyyjZD1gGvgMjrW', 'pegawai', NULL, 'HAKIM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, 24, NULL, NULL, '2025-09-23 21:11:47', '2025-09-23 21:43:58'),
('197705012005021002', 'MUHAMMAD AMRUN', '$2y$12$btMimoGmBL2XMwzXzS2Sv.E29HMKDkSbfin/R1ijl.SW30x6ACHia', 'pegawai', NULL, 'JURU SITA', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Muda Tingkat I - III/b', 20, NULL, NULL, '2025-09-23 21:11:56', '2025-09-24 00:31:17'),
('197708122006042001', 'NOLLY KURNIAWATI, S.T., S.H.', '$2y$12$CGHNHpPVNphuF4pn.v7S5.l0TYNqnF7MUGLrc4qRIdNbFYzvD0D/C', 'pegawai', NULL, 'PANITERA PENGGANTI', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Tingkat I - III/d', 19, NULL, NULL, '2025-09-23 21:11:52', '2025-09-24 00:27:17'),
('197711212006041002', 'HERU SUBROTO, S.T., S.H.', '$2y$12$earpkgJHY40walfHlo2W6.D8YBACnIpKwPcWxxQRg8ovU4Des2qES', 'atasan', NULL, 'KABAG UMUM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Tingkat I - III/d', 19, NULL, NULL, '2025-09-23 21:12:03', '2025-09-24 00:20:01'),
('197804172001122003', 'LINA NURWIDIYATI, S.H., M.H.', '$2y$12$5W6PVUQT5J54OMn5jc27l.cfNvkcTqORR5Zv90a3GsFPCyOZK9fZu', 'pegawai', NULL, 'PANITERA PENGGANTI', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Pembina - IV/a', 23, NULL, NULL, '2025-09-23 21:11:50', '2025-09-24 00:24:05'),
('197806052000121003', 'Dr. I PUTU GEDE ASTAWA, S.H., M.H.', '$2y$12$LDojvyqOGE0.szhogg7YE.pU2ZdK3ui2w5FXWWF8UTYVcJGV2DBYK', 'pegawai', NULL, 'HAKIM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, 24, NULL, NULL, '2025-09-23 21:11:47', '2025-09-23 21:43:32'),
('197809212006041004', 'RIJAL JAFRULLOH SUTAWIJAYA, S.E.', '$2y$12$3Nuc9GOKvIzMcSpRvHe.xu90o3KrHNZ3SZHVPxD5AXvYkGJgDsrKG', 'atasan', '197006222006041001', 'BAG PTIP', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Tingkat I - III/d', 19, NULL, NULL, '2025-09-23 21:12:04', '2025-09-24 00:20:53'),
('197811242001121002', 'PAUL BELMANDO PANE, S.H., M.H.', '$2y$12$dbJ813jCfESlnjEDdnoMOOSUycmScLQlVGLU9VWRgZAW/PMmePm3W', 'pegawai', NULL, 'HAKIM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, 23, NULL, NULL, '2025-09-23 21:11:48', '2025-09-23 21:45:12'),
('197906072002121001', 'RUDY SETYAWAN, S.H.', '$2y$12$94aPSfk8ZAQC1pudYjpeBed3InxkgmyfIu.un5X/Oo5ScwEuYtgfu', 'pegawai', NULL, 'HAKIM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', NULL, 22, NULL, NULL, '2025-09-23 21:11:48', '2025-09-23 21:44:50'),
('198106192006042005', 'IKA YUNIA RATNAWATI, S.H., M.H.', '$2y$12$ATxCgmu6rLfjIKTn4QhQRuyZ.O4f1N8kqx3/i4vSbDKZeLNEMaBnO', 'pegawai', NULL, 'PANITERA PENGGANTI', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Tingkat I - III/d', 19, NULL, NULL, '2025-09-23 21:11:54', '2025-09-24 00:29:06'),
('198109192014081004', 'MOCHAMMAD ASMUDIN, S.H.', '$2y$12$tlu2Yz1sY94KlasKx6/32.krqZS9xQGIZJa6G0LIprJQBxXN3Pzmy', 'pegawai', NULL, 'PENGOLAH DATA DAN INFORMASI', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Muda - III/a', 11, NULL, NULL, '2025-09-23 21:12:00', '2025-09-24 00:34:12'),
('198109302009122002', 'RADEN AJENG NINA YUSTIKARINI E, S.E.', '$2y$12$o5Jn2TFwdMNontxkm/XaKeD/0jmep4qiu8tMsI3quSyiFmHbofRbW', 'pegawai', NULL, 'JURU SITA PENGGANTI', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Tingkat I - III/d', 15, NULL, NULL, '2025-09-23 21:12:00', '2025-09-24 00:31:47'),
('198110232006042002', 'NIKEN DAMAYANTI, S.H.', '$2y$12$9BPlXnwrnPijtgV3VLQe4.cNio3HPHP/o5QDzELXfuOS/vxoEy2O2', 'pegawai', NULL, 'PANITERA PENGGANTI', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata - III/c', 19, NULL, NULL, '2025-09-23 21:11:54', '2025-09-24 00:29:24'),
('198203132007042001', 'DYAH ROSDIANTI, S.H., M.H.', '$2y$12$qdYv7agw714dWRrj8Ld28.0xdL25KWyrtkSx0kLPQ27geYuwnoOV2', 'pegawai', NULL, 'PANITERA PENGGANTI', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Pembina - IV/a', 18, NULL, NULL, '2025-09-23 21:11:50', '2025-09-24 00:24:40'),
('198206272009122002', 'NINA DWI INDRAWATI, S.Si.', '$2y$12$JchvAOJ7wBnfeMoRVhF6f.CjZwCsvxCU8aNHZQsYrU/NwJn9.Z7mS', 'atasan', NULL, 'KASUBAG KEPEGAWAIAN', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Tingkat I - III/d', 15, NULL, NULL, '2025-09-23 21:12:02', '2025-09-24 00:21:28'),
('198307272008051001', 'YUSRIL NASRULLAH, S.H.', '$2y$12$etGTwkAZpQTNU8rekWfacuIM/xnq8Tv9B1kwK2UoLeS3MLWmVVNfi', 'pegawai', NULL, 'PANITERA PENGGANTI', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Tingkat I - III/d', 17, NULL, NULL, '2025-09-23 21:11:53', '2025-09-24 00:28:12'),
('198312222009042006', 'ERNA PUJI LESTARI, S.H.', '$2y$12$yJinY5WKKGKgB0WtBmRvx.TLPaOeKgZePh7jeTi54OE/zKGq5PX9W', 'pegawai', NULL, 'PANITERA PENGGANTI', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Tingkat I - III/d', 16, NULL, NULL, '2025-09-23 21:11:53', '2025-09-24 00:28:27'),
('198403042009041004', 'YUDHA ARRAHMAN, S.Kom., S.T.', '$2y$12$Nx0547UtHBH5yI0InVoqJ.SnZMSZU9pa/8J9jxGZQTt668Y82mtea', 'pegawai', NULL, 'PANITERA PENGGANTI', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Tingkat I - III/d', 16, NULL, NULL, '2025-09-23 21:11:54', '2025-09-24 00:28:45'),
('198704212006041003', 'FERRY ADI JAYA, S.H., M.H.', '$2y$12$qJ4qTGS8YMnCXomLTmzo6OYkjgNSd0YZ5E.T968Gv9kRMxVJzouTW', 'pegawai', NULL, 'PANITERA PENGGANTI', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata - III/c', 19, NULL, NULL, '2025-09-23 21:11:55', '2025-09-24 00:29:55'),
('198707172011011008', 'SATRIO FERMANSYAH, S.E.', '$2y$12$G0eS2iu/x//eEIHCsV.U8evap0nuYLZewtc5mTkfFFYRKz60w1sQ2', 'pegawai', NULL, 'OPERATOR - PENATA LAYANAN OPERASIONAL', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata - III/c', 14, NULL, NULL, '2025-09-23 21:11:58', '2025-09-24 00:32:39'),
('198804062022032001', 'INGRID ROSINTA MIARNY ROLASIA BR. TAMBUN, A.Md.', '$2y$12$/9/ijrhckuvdQDeQkpa/aeAGlI/.VP/8ljm61eO6/UlhyRzCqw6f.', 'pegawai', NULL, 'PENGELOLA PENANGANAN PERKARA', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Pengatur - II/c', 3, NULL, NULL, '2025-09-23 21:12:04', '2025-09-24 00:41:45'),
('198905252020121006', 'DIOR ASNING KOSYU, A.Md.', '$2y$12$oqMosMQV.T/q7njWxJ26L.Igxkr.Cnwu/ReSin.p9uGIJVosXZMCK', 'pegawai', NULL, 'JURU SITA', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Tingkat I - III/d', 4, NULL, NULL, '2025-09-23 21:11:57', '2025-09-24 00:40:49'),
('199004082019032007', 'LAILI MUSTIKAWATI, S.E.', '$2y$12$hZogjtZahZokNuWxRFFJsuORNrtQrKB.3wiXHEOcBSmZTK5rTFXKy', 'pegawai', NULL, 'OPERATOR - PENATA LAYANAN OPERASIONAL', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Muda Tingkat I - III/b', 6, NULL, NULL, '2025-09-23 21:12:03', '2025-09-24 00:33:01'),
('199011192020122006', 'LYDIA SIAGIAN, S.H.Int., M.M.', '$2y$12$H5Ukk2iZ57IeuY3Lg2eZZe8MHQVqCyb9HDRWatucfOoIV0BeXrh2u', 'petugas_cuti', '197809212006041004', 'PENATA LAYANAN OPERASIONAL', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Muda Tingkat I - III/b', 4, NULL, NULL, '2025-09-23 21:12:02', '2025-09-24 00:33:17'),
('199103162014032001', 'DIANA SYAHBANI, S.H., M.H.', '$2y$12$4gEDd4jSba4Po8Ygv0YIkuR1SPcWTMnSZeIX1qb74qPV1iBLOYo7W', 'pegawai', NULL, 'PANITERA PENGGANTI', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata - III/c', 11, NULL, NULL, '2025-09-23 21:11:55', '2025-09-24 00:30:16'),
('199308272020122008', 'BELLA RAHMA DEWI, S.Sos.', '$2y$12$tIidIro3bEAbM3WOYwDene8mRKM/ZNYFfADRNwwa79VCZoLNdOJmm', 'petugas_cuti', NULL, 'PENATA LAYANAN OPERASIONAL', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Muda Tingkat I - III/b', NULL, NULL, NULL, '2025-09-23 21:12:02', '2025-09-24 00:33:36'),
('199311122025062008', 'NOVILIANA ARWINDA SARI, A.Md.', '$2y$12$E6wd./QtTuWORU.B0.wPTO33lutX9UTaXw4E//sbiupDdg.6tDFga', 'pegawai', NULL, 'DOKUMENTALIS HUKUM', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Pengatur - II/c', NULL, '', '', '2025-09-23 21:12:01', '2025-09-23 21:12:01'),
('199406192025061004', 'M. SYAFIQ AFIF ADANI, S.H.', '$2y$12$kIHvZ/3Ll5AxKOZp.PAuM.n8PJ0zW.QTaQNdXCMM8HEqMqMB/9xVa', 'pegawai', NULL, 'ANALIS PERKARA PERADILAN', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Muda - III/a', NULL, '', '', '2025-09-23 21:11:58', '2025-09-23 21:11:58'),
('199412192020122005', 'LAILLY SYIFA\'UL QOLBY, S.KOM.', '$2y$12$jcOiMJbnZph9wGMm8AYVJuzcpL.JzOo31/p5891JKpUuu24/207ta', 'pegawai', '197809212006041004', 'PRANATA KOMPUTER AHLI PERTAMA', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Muda - III/a', 4, NULL, NULL, '2025-09-23 21:12:05', '2025-09-24 00:33:55'),
('199603032024051001', 'RIKZA TEGUH DWI MARZA, S.H.', '$2y$12$deVjsSdeombiSRhZz3qyZ.KXRAAi7ulNtVd0gN1TJKbLI9H.0JU2y', 'pegawai', NULL, 'ANALIS PERKARA PERADILAN', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Muda - III/a', 1, NULL, NULL, '2025-09-23 21:11:57', '2025-09-24 00:39:09'),
('199705282025061006', 'MUFID RIDHWAN, S.H.', '$2y$12$jqFRbzdwj9CYL4bwoal5xuDg4xrhU0gNatJMrYvsNgdHDiDMSrTeO', 'pegawai', NULL, 'ANALIS PERKARA PERADILAN', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Muda - III/a', NULL, '', '', '2025-09-23 21:11:59', '2025-09-23 21:11:59'),
('199802112020122002', 'DIVYA IGANING SEFRIHADI, A.Md.', '$2y$12$kJNWoVgbDU7w2vx8ADuNhO7tSXe7R07F7ah.9bvya1DGaaDFlU9mC', 'pegawai', NULL, 'OPERATOR - TEKNISI SARANA DAN PRASARANA', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Pengatur Tingkat I - II/d', 4, NULL, NULL, '2025-09-23 21:12:05', '2025-09-24 00:41:04'),
('199812132024052003', 'DESYA ANNISA ANANDITA, S.H.', '$2y$12$6SF/fN0WGtKjgQkAuLYpNee3UcC3WWJb/YLQ8G3qKsMCkL7cxH/yi', 'pegawai', NULL, 'ANALIS PERKARA PERADILAN', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Muda - III/a', 1, NULL, NULL, '2025-09-23 21:12:01', '2025-09-24 00:40:12'),
('199906172024052001', 'AGATHA GERALDINE, S.H.', '$2y$12$ivqIBg7jxsj8jh4uI5vuuOnhyDQ0FHJrvOdh6/mHNbpxD/oAQPdrW', 'pegawai', NULL, 'ANALIS PERKARA PERADILAN', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Muda - III/a', 1, NULL, NULL, '2025-09-23 21:11:59', '2025-09-24 00:39:56'),
('200007032024052001', 'NI NYOMAN RYAN TIARNI, S.H..', '$2y$12$DoGoRSFD0B5odGoY4/532OwfZG879Oitf.oPMjLTsOP0/QGR5czPa', 'pegawai', NULL, 'ANALIS PERKARA PERADILAN', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Muda - III/a', 1, NULL, NULL, '2025-09-23 21:12:00', '2025-09-24 00:40:31'),
('200011262022032001', 'ANNISA GISTA ELFAZA, S.H', '$2y$12$93Isps5oUEBjqL2bSCLj8.7hv1VxaYcB0lsTR6NoQyMrBuzxY6vWi', 'pegawai', NULL, 'ANALIS PERKARA PERADILAN', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Muda - III/a', 3, NULL, NULL, '2025-09-23 21:12:05', '2025-09-24 00:38:27'),
('200103202025061010', 'RIO DIRGANTARA PAKAYA, S.H.', '$2y$12$9cttxB5UYASimjXIbNjPW.cI/tjxgpPJL8xOtOT7HTgAkYXSFTaeO', 'pegawai', NULL, 'ANALIS PERKARA PERADILAN', 'Pengadilan Negri Sidoarjo Kelas A1 Khusus', 'Penata Muda - III/a', NULL, '', '', '2025-09-23 21:12:01', '2025-09-23 21:12:01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admin_username_unique` (`username`);

--
-- Indexes for table `approval_cuti`
--
ALTER TABLE `approval_cuti`
  ADD PRIMARY KEY (`id`),
  ADD KEY `approval_cuti_cuti_id_foreign` (`cuti_id`),
  ADD KEY `approval_cuti_nip_approver_foreign` (`nip_approver`);

--
-- Indexes for table `cuti`
--
ALTER TABLE `cuti`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cuti_uuid_unique` (`uuid`),
  ADD KEY `cuti_nip_foreign` (`nip`);

--
-- Indexes for table `jatah_cuti`
--
ALTER TABLE `jatah_cuti`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jatah_cuti_nip_foreign` (`nip`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `riwayat_cuti`
--
ALTER TABLE `riwayat_cuti`
  ADD PRIMARY KEY (`id`),
  ADD KEY `riwayat_cuti_cuti_id_foreign` (`cuti_id`),
  ADD KEY `riwayat_cuti_nip_approver_foreign` (`nip_approver`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`nip`),
  ADD KEY `user_atasan_nip_foreign` (`atasan_nip`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `approval_cuti`
--
ALTER TABLE `approval_cuti`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=97;

--
-- AUTO_INCREMENT for table `cuti`
--
ALTER TABLE `cuti`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `jatah_cuti`
--
ALTER TABLE `jatah_cuti`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=507;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `riwayat_cuti`
--
ALTER TABLE `riwayat_cuti`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `approval_cuti`
--
ALTER TABLE `approval_cuti`
  ADD CONSTRAINT `approval_cuti_cuti_id_foreign` FOREIGN KEY (`cuti_id`) REFERENCES `cuti` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `approval_cuti_nip_approver_foreign` FOREIGN KEY (`nip_approver`) REFERENCES `user` (`nip`) ON DELETE CASCADE;

--
-- Constraints for table `cuti`
--
ALTER TABLE `cuti`
  ADD CONSTRAINT `cuti_nip_foreign` FOREIGN KEY (`nip`) REFERENCES `user` (`nip`) ON DELETE CASCADE;

--
-- Constraints for table `jatah_cuti`
--
ALTER TABLE `jatah_cuti`
  ADD CONSTRAINT `jatah_cuti_nip_foreign` FOREIGN KEY (`nip`) REFERENCES `user` (`nip`) ON DELETE CASCADE;

--
-- Constraints for table `riwayat_cuti`
--
ALTER TABLE `riwayat_cuti`
  ADD CONSTRAINT `riwayat_cuti_cuti_id_foreign` FOREIGN KEY (`cuti_id`) REFERENCES `cuti` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `riwayat_cuti_nip_approver_foreign` FOREIGN KEY (`nip_approver`) REFERENCES `user` (`nip`) ON DELETE CASCADE;

--
-- Constraints for table `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `user_atasan_nip_foreign` FOREIGN KEY (`atasan_nip`) REFERENCES `user` (`nip`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
