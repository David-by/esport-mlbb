-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 02 Jul 2026 pada 07.12
-- Versi server: 8.0.30
-- Versi PHP: 8.2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `esport_mlbb`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `announcements`
--

CREATE TABLE `announcements` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `publish_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `content`, `publish_date`, `created_at`, `updated_at`) VALUES
(1, 'Jadwal pertandingan', 'pertandingan hari ini  akan di laksanakan pada jam 15.00 WIB', '2026-07-02', '2026-07-01 20:48:00', '2026-07-01 20:48:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-peserta@cahayaplalar.com|127.0.0.1', 'i:1;', 1782964200),
('laravel-cache-peserta@cahayaplalar.com|127.0.0.1:timer', 'i:1782964200;', 1782964200);

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_06_29_060446_create_teams_table', 1),
(5, '2026_06_29_060447_create_team_members_table', 1),
(6, '2026_06_29_060448_create_payments_table', 1),
(7, '2026_06_29_060449_create_tournament_matches_table', 1),
(8, '2026_06_29_060450_create_announcements_table', 1),
(9, '2026_06_29_060451_create_tournament_settings_table', 1),
(10, '2026_07_02_000001_fix_tournament_settings_table', 2),
(11, '2026_07_02_000002_fix_payments_table', 2),
(12, '2026_07_02_000003_fix_tournament_matches_table', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `payments`
--

CREATE TABLE `payments` (
  `id` bigint UNSIGNED NOT NULL,
  `team_id` bigint UNSIGNED NOT NULL,
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sender_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `proof_image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Menunggu Verifikasi',
  `admin_note` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `payments`
--

INSERT INTO `payments` (`id`, `team_id`, `payment_method`, `sender_name`, `amount`, `proof_image`, `status`, `admin_note`, `created_at`, `updated_at`) VALUES
(1, 2, 'GoPay / DANA', 'DIO', 150000.00, 'payments/TFzTcrIOZgdIwsrCIGYTOvXcbEa6OQe24YFc3XkP.png', 'Diterima', NULL, '2026-07-01 21:24:12', '2026-07-01 21:25:17');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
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
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('SkNiyE9MMjkSQpd4EsL710JQ22o5qz59WHLrNUw6', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiV1ZqSmJVbHljVW5kaGgzeEdoU2RkaTJmMFBja0hYeE9MVGFvbmRIRiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9tYXRjaGVzIjtzOjU6InJvdXRlIjtzOjE5OiJhZG1pbi5tYXRjaGVzLmluZGV4Ijt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1782968371);

-- --------------------------------------------------------

--
-- Struktur dari tabel `teams`
--

CREATE TABLE `teams` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `captain_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `captain_whatsapp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Menunggu Verifikasi',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `teams`
--

INSERT INTO `teams` (`id`, `user_id`, `name`, `logo`, `captain_name`, `captain_whatsapp`, `city`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 4, 'UNSA', 'logos/hFnz49sNWbrZGNTLKaPyi6j6czTvcyDlb1xE9IaA.png', 'David', '081215956688', 'Solo', NULL, 'Diterima', '2026-07-01 20:40:21', '2026-07-01 21:18:07'),
(2, 2, 'Nothing Door', 'logos/JGQyN6PznVis7w0bMh1r7hcdAjjximYd462bb4RP.png', 'DIO', '081234565789', 'Solo', 'hahah', 'Diterima', '2026-07-01 21:21:18', '2026-07-01 21:25:30'),
(3, 6, 'RRQ Hoshi', NULL, 'Rizky Pradana', '081234567801', 'Jakarta', 'Tim kebanggaan Indonesia dengan roster terbaik.', 'Diterima', '2026-07-01 21:51:35', '2026-07-01 21:51:35'),
(4, 7, 'EVOS Legends', NULL, 'Winda Gustiani', '081234567802', 'Bandung', 'Macan hitam siap menggebrak turnamen.', 'Diterima', '2026-07-01 21:51:35', '2026-07-01 21:51:35'),
(5, 8, 'ONIC Esports', NULL, 'Michael Jordan', '081234567803', 'Surabaya', 'Tim berbahaya dengan strategi mematikan.', 'Diterima', '2026-07-01 21:51:36', '2026-07-01 21:51:36'),
(6, 9, 'ALTER EGO', NULL, 'Jonathan Christie', '081234567804', 'Yogyakarta', 'Kuda hitam yang layak diperhitungkan.', 'Diterima', '2026-07-01 21:51:36', '2026-07-01 21:51:36'),
(7, 10, 'BIGETRON ALPHA', NULL, 'Fajar Ardiansyah', '081234567805', 'Semarang', 'Tim robot siap menghancurkan lawan.', 'Diterima', '2026-07-01 21:51:37', '2026-07-01 21:51:37'),
(8, 11, 'AURA FIRE', NULL, 'Dimas Prayoga', '081234567806', 'Medan', 'Api semangat yang tak pernah padam.', 'Diterima', '2026-07-01 21:51:37', '2026-07-01 21:51:37'),
(9, 12, 'REBELLION SIN', NULL, 'Aditya Nugraha', '081234567807', 'Makassar', 'Pemberontak yang haus kemenangan.', 'Diterima', '2026-07-01 21:51:37', '2026-07-01 21:51:37'),
(10, 13, 'DEWA UNITED', NULL, 'Arya Wiguna', '081234567808', 'Denpasar', 'Dewa-dewa MLBB turun ke arena.', 'Diterima', '2026-07-01 21:51:38', '2026-07-01 21:51:38'),
(11, 14, 'ARCHANGEL', NULL, 'Rafi Ahmad', '081234567809', 'Palembang', 'Malaikat pelindung siap bertempur.', 'Diterima', '2026-07-01 21:51:38', '2026-07-01 21:51:38'),
(12, 15, 'KING OF KINGS', NULL, 'Sultan Malik', '081234567810', 'Aceh', 'Raja sejati tak kenal takut.', 'Diterima', '2026-07-01 21:51:39', '2026-07-01 21:51:39'),
(13, 16, 'BALI UNITED ESPORT', NULL, 'Wayan Sudarma', '081234567811', 'Bali', 'Semangat pulau dewata dalam setiap pertempuran.', 'Diterima', '2026-07-01 21:51:39', '2026-07-01 21:51:39'),
(14, 17, 'PHOENIX GG', NULL, 'Rendra Pratama', '081234567812', 'Lampung', 'Bangkit dari abu dan terbang tinggi.', 'Diterima', '2026-07-01 21:51:39', '2026-07-01 21:51:39'),
(15, 18, 'STARGAZER', NULL, 'Andromeda Bintang', '081234567813', 'Malang', 'Melihat bintang, meraih kemenangan.', 'Diterima', '2026-07-01 21:51:40', '2026-07-01 21:51:40'),
(16, 19, 'THUNDER DRAGON', NULL, 'Petir Naga', '081234567814', 'Samarinda', 'Kekuatan petir dan keganasan naga menyatu.', 'Diterima', '2026-07-01 21:51:40', '2026-07-01 21:51:40');

-- --------------------------------------------------------

--
-- Struktur dari tabel `team_members`
--

CREATE TABLE `team_members` (
  `id` bigint UNSIGNED NOT NULL,
  `team_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ml_nickname` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ml_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `team_members`
--

INSERT INTO `team_members` (`id`, `team_id`, `name`, `ml_nickname`, `ml_id`, `role`, `created_at`, `updated_at`) VALUES
(1, 1, 'Adha', 'Noeru', '107828972', 'EXP Lane', '2026-07-01 20:40:55', '2026-07-01 20:40:55'),
(2, 1, 'David', 'Yantoo', '123456789', 'Jungler', '2026-07-01 20:41:15', '2026-07-01 20:41:15'),
(3, 2, 'DIO', 'DIOOOO', '123456789', 'Mid Lane', '2026-07-01 21:21:44', '2026-07-01 21:21:44'),
(4, 2, 'DITO', 'BUDI PEKERTI', '1234556789', 'Jungler', '2026-07-01 21:22:05', '2026-07-01 21:22:05'),
(5, 2, 'SURYA', 'AYRuzz', '1234567890', 'EXP Lane', '2026-07-01 21:22:53', '2026-07-01 21:22:53'),
(6, 3, 'Rizky Pradana', 'Lemon', '123456001', 'EXP Lane', '2026-07-01 21:51:35', '2026-07-01 21:51:35'),
(7, 3, 'Muhammad Fikri', 'Albertt', '123456002', 'Jungler', '2026-07-01 21:51:35', '2026-07-01 21:51:35'),
(8, 3, 'Deden Surya', 'Skylar', '123456003', 'Mid Lane', '2026-07-01 21:51:35', '2026-07-01 21:51:35'),
(9, 3, 'Gilang Saputra', 'Kiboy', '123456004', 'Gold Lane', '2026-07-01 21:51:35', '2026-07-01 21:51:35'),
(10, 3, 'Farhan Akbar', 'R7', '123456005', 'Roamer', '2026-07-01 21:51:35', '2026-07-01 21:51:35'),
(11, 4, 'Winda Gustiani', 'Wannn', '223456001', 'EXP Lane', '2026-07-01 21:51:35', '2026-07-01 21:51:35'),
(12, 4, 'Rizki Ramadan', 'Tzy', '223456002', 'Jungler', '2026-07-01 21:51:35', '2026-07-01 21:51:35'),
(13, 4, 'Ahmad Fauzi', 'Hijum', '223456003', 'Mid Lane', '2026-07-01 21:51:35', '2026-07-01 21:51:35'),
(14, 4, 'Siti Nurhaliza', 'Sxn', '223456004', 'Gold Lane', '2026-07-01 21:51:35', '2026-07-01 21:51:35'),
(15, 4, 'Budi Santoso', 'Pai', '223456005', 'Roamer', '2026-07-01 21:51:35', '2026-07-01 21:51:35'),
(16, 4, 'Dewi Lestari', 'DewiRR', '223456006', 'Cadangan', '2026-07-01 21:51:35', '2026-07-01 21:51:35'),
(17, 5, 'Michael Jordan', 'MJ23', '323456001', 'Jungler', '2026-07-01 21:51:36', '2026-07-01 21:51:36'),
(18, 5, 'Kevin Sanjaya', 'Kevs', '323456002', 'EXP Lane', '2026-07-01 21:51:36', '2026-07-01 21:51:36'),
(19, 5, 'Nathania Jasmine', 'NathJ', '323456003', 'Mid Lane', '2026-07-01 21:51:36', '2026-07-01 21:51:36'),
(20, 5, 'Richard Alexander', 'Richie', '323456004', 'Gold Lane', '2026-07-01 21:51:36', '2026-07-01 21:51:36'),
(21, 5, 'Catherine Wijaya', 'CathW', '323456005', 'Roamer', '2026-07-01 21:51:36', '2026-07-01 21:51:36'),
(22, 6, 'Jonathan Christie', 'Jojo', '423456001', 'EXP Lane', '2026-07-01 21:51:36', '2026-07-01 21:51:36'),
(23, 6, 'Priskilla Paramitha', 'Priss', '423456002', 'Jungler', '2026-07-01 21:51:36', '2026-07-01 21:51:36'),
(24, 6, 'Vincent Tanoto', 'VincT', '423456003', 'Mid Lane', '2026-07-01 21:51:36', '2026-07-01 21:51:36'),
(25, 6, 'Angelina Sondakh', 'Angell', '423456004', 'Gold Lane', '2026-07-01 21:51:36', '2026-07-01 21:51:36'),
(26, 6, 'Fernando Hutapea', 'Nando', '423456005', 'Roamer', '2026-07-01 21:51:36', '2026-07-01 21:51:36'),
(27, 6, 'Yuniarti Kusuma', 'Yunik', '423456006', 'Cadangan', '2026-07-01 21:51:36', '2026-07-01 21:51:36'),
(28, 7, 'Fajar Ardiansyah', 'Fajarr', '523456001', 'Roamer', '2026-07-01 21:51:37', '2026-07-01 21:51:37'),
(29, 7, 'Rina Marlina', 'RinML', '523456002', 'EXP Lane', '2026-07-01 21:51:37', '2026-07-01 21:51:37'),
(30, 7, 'Indra Permana', 'IndraP', '523456003', 'Jungler', '2026-07-01 21:51:37', '2026-07-01 21:51:37'),
(31, 7, 'Siska Dewi', 'SisDew', '523456004', 'Mid Lane', '2026-07-01 21:51:37', '2026-07-01 21:51:37'),
(32, 7, 'Tomi Gunawan', 'TomGun', '523456005', 'Gold Lane', '2026-07-01 21:51:37', '2026-07-01 21:51:37'),
(33, 7, 'Putri Ayu', 'PutAy', '523456006', 'Cadangan', '2026-07-01 21:51:37', '2026-07-01 21:51:37'),
(34, 7, 'Agus Salim', 'AGSlm', '523456007', 'Cadangan', '2026-07-01 21:51:37', '2026-07-01 21:51:37'),
(35, 8, 'Dimas Prayoga', 'Dimz', '623456001', 'Mid Lane', '2026-07-01 21:51:37', '2026-07-01 21:51:37'),
(36, 8, 'Citra Kirana', 'Citry', '623456002', 'EXP Lane', '2026-07-01 21:51:37', '2026-07-01 21:51:37'),
(37, 8, 'Eko Prasetyo', 'Ekops', '623456003', 'Jungler', '2026-07-01 21:51:37', '2026-07-01 21:51:37'),
(38, 8, 'Maya Indah', 'MayInd', '623456004', 'Gold Lane', '2026-07-01 21:51:37', '2026-07-01 21:51:37'),
(39, 8, 'Bambang Sutopo', 'Bams', '623456005', 'Roamer', '2026-07-01 21:51:37', '2026-07-01 21:51:37'),
(40, 9, 'Aditya Nugraha', 'AditN', '723456001', 'Gold Lane', '2026-07-01 21:51:37', '2026-07-01 21:51:37'),
(41, 9, 'Sari Wijaya', 'SariW', '723456002', 'Roamer', '2026-07-01 21:51:37', '2026-07-01 21:51:37'),
(42, 9, 'Hendra Lesmana', 'HenL', '723456003', 'EXP Lane', '2026-07-01 21:51:37', '2026-07-01 21:51:37'),
(43, 9, 'Vania Aurelia', 'VanAur', '723456004', 'Jungler', '2026-07-01 21:51:37', '2026-07-01 21:51:37'),
(44, 9, 'Doni Hartono', 'DonH', '723456005', 'Mid Lane', '2026-07-01 21:51:37', '2026-07-01 21:51:37'),
(45, 10, 'Arya Wiguna', 'AryaW', '823456001', 'Jungler', '2026-07-01 21:51:38', '2026-07-01 21:51:38'),
(46, 10, 'Made Suteja', 'MadSut', '823456002', 'EXP Lane', '2026-07-01 21:51:38', '2026-07-01 21:51:38'),
(47, 10, 'Komang Ayu', 'KomAy', '823456003', 'Mid Lane', '2026-07-01 21:51:38', '2026-07-01 21:51:38'),
(48, 10, 'Ketut Adi', 'KetAdi', '823456004', 'Gold Lane', '2026-07-01 21:51:38', '2026-07-01 21:51:38'),
(49, 10, 'Gede Putra', 'GedeP', '823456005', 'Roamer', '2026-07-01 21:51:38', '2026-07-01 21:51:38'),
(50, 10, 'Putu Widi', 'PutWid', '823456006', 'Cadangan', '2026-07-01 21:51:38', '2026-07-01 21:51:38'),
(51, 11, 'Rafi Ahmad', 'RafAhm', '923456001', 'EXP Lane', '2026-07-01 21:51:38', '2026-07-01 21:51:38'),
(52, 11, 'Nadia Putri', 'NadPut', '923456002', 'Roamer', '2026-07-01 21:51:38', '2026-07-01 21:51:38'),
(53, 11, 'Irfan Hakim', 'IrHak', '923456003', 'Jungler', '2026-07-01 21:51:38', '2026-07-01 21:51:38'),
(54, 11, 'Dian Pelangi', 'DianP', '923456004', 'Mid Lane', '2026-07-01 21:51:38', '2026-07-01 21:51:38'),
(55, 11, 'Hafiz Ramadhan', 'HafRmd', '923456005', 'Gold Lane', '2026-07-01 21:51:38', '2026-07-01 21:51:38'),
(56, 12, 'Sultan Malik', 'SultanM', '103456001', 'Mid Lane', '2026-07-01 21:51:39', '2026-07-01 21:51:39'),
(57, 12, 'Tengku Umar', 'TengUmar', '103456002', 'EXP Lane', '2026-07-01 21:51:39', '2026-07-01 21:51:39'),
(58, 12, 'Cut Nyak Dian', 'CutDian', '103456003', 'Gold Lane', '2026-07-01 21:51:39', '2026-07-01 21:51:39'),
(59, 12, 'Teuku Rizki', 'TeukRiz', '103456004', 'Jungler', '2026-07-01 21:51:39', '2026-07-01 21:51:39'),
(60, 12, 'Fakhri Zain', 'FakhZ', '103456005', 'Roamer', '2026-07-01 21:51:39', '2026-07-01 21:51:39'),
(61, 12, 'Rahmat Wahid', 'RahWah', '103456006', 'Cadangan', '2026-07-01 21:51:39', '2026-07-01 21:51:39'),
(62, 12, 'Zulfikar Ali', 'ZulAli', '103456007', 'Cadangan', '2026-07-01 21:51:39', '2026-07-01 21:51:39'),
(63, 13, 'Wayan Sudarma', 'WayanS', '113456001', 'Roamer', '2026-07-01 21:51:39', '2026-07-01 21:51:39'),
(64, 13, 'Nyoman Ari', 'NyomAri', '113456002', 'EXP Lane', '2026-07-01 21:51:39', '2026-07-01 21:51:39'),
(65, 13, 'Ketut Sari', 'KetSar', '113456003', 'Jungler', '2026-07-01 21:51:39', '2026-07-01 21:51:39'),
(66, 13, 'Made Wijaya', 'MadWij', '113456004', 'Mid Lane', '2026-07-01 21:51:39', '2026-07-01 21:51:39'),
(67, 13, 'Komang Tri', 'KomTri', '113456005', 'Gold Lane', '2026-07-01 21:51:39', '2026-07-01 21:51:39'),
(68, 14, 'Rendra Pratama', 'RenPrt', '123456101', 'Gold Lane', '2026-07-01 21:51:39', '2026-07-01 21:51:39'),
(69, 14, 'Tiara Andini', 'TiaAnd', '123456102', 'Mid Lane', '2026-07-01 21:51:39', '2026-07-01 21:51:39'),
(70, 14, 'Bayu Segara', 'BaySeg', '123456103', 'Jungler', '2026-07-01 21:51:39', '2026-07-01 21:51:39'),
(71, 14, 'Rani Fitriani', 'RanFit', '123456104', 'EXP Lane', '2026-07-01 21:51:39', '2026-07-01 21:51:39'),
(72, 14, 'Erik Susanto', 'ErikSus', '123456105', 'Roamer', '2026-07-01 21:51:39', '2026-07-01 21:51:39'),
(73, 15, 'Andromeda Bintang', 'AndBin', '133456001', 'Jungler', '2026-07-01 21:51:40', '2026-07-01 21:51:40'),
(74, 15, 'Cassiopeia Vega', 'CasVega', '133456002', 'Mid Lane', '2026-07-01 21:51:40', '2026-07-01 21:51:40'),
(75, 15, 'Orion Nebula', 'OriNeb', '133456003', 'EXP Lane', '2026-07-01 21:51:40', '2026-07-01 21:51:40'),
(76, 15, 'Lyra Sirius', 'LyrSir', '133456004', 'Gold Lane', '2026-07-01 21:51:40', '2026-07-01 21:51:40'),
(77, 15, 'Nova Astra', 'NovAst', '133456005', 'Roamer', '2026-07-01 21:51:40', '2026-07-01 21:51:40'),
(78, 16, 'Petir Naga', 'PetNag', '143456001', 'EXP Lane', '2026-07-01 21:51:40', '2026-07-01 21:51:40'),
(79, 16, 'Halilintar Guntur', 'HalGun', '143456002', 'Roamer', '2026-07-01 21:51:40', '2026-07-01 21:51:40'),
(80, 16, 'Badai Petir', 'BadPet', '143456003', 'Jungler', '2026-07-01 21:51:40', '2026-07-01 21:51:40'),
(81, 16, 'Kilat Cemerlang', 'KilCem', '143456004', 'Mid Lane', '2026-07-01 21:51:40', '2026-07-01 21:51:40'),
(82, 16, 'Angin Ribut', 'AngRib', '143456005', 'Gold Lane', '2026-07-01 21:51:40', '2026-07-01 21:51:40'),
(83, 16, 'Embun Pagi', 'EmbPag', '143456006', 'Cadangan', '2026-07-01 21:51:40', '2026-07-01 21:51:40');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tournament_matches`
--

CREATE TABLE `tournament_matches` (
  `id` bigint UNSIGNED NOT NULL,
  `team_a_id` bigint UNSIGNED DEFAULT NULL,
  `team_b_id` bigint UNSIGNED DEFAULT NULL,
  `match_date` date NOT NULL,
  `match_time` time NOT NULL,
  `round` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `team_a_score` int DEFAULT NULL,
  `team_b_score` int DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Belum Dimulai',
  `winner_team_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `tournament_matches`
--

INSERT INTO `tournament_matches` (`id`, `team_a_id`, `team_b_id`, `match_date`, `match_time`, `round`, `team_a_score`, `team_b_score`, `status`, `winner_team_id`, `created_at`, `updated_at`) VALUES
(2, 10, 8, '2026-07-02', '16:00:00', '8 Besar', NULL, NULL, 'Belum Dimulai', NULL, '2026-07-01 21:53:44', '2026-07-01 21:58:56'),
(3, 3, 4, '2026-07-02', '16:00:00', '8 Besar', NULL, NULL, 'Belum Dimulai', NULL, '2026-07-01 21:54:24', '2026-07-01 21:59:05'),
(4, 12, 16, '2026-07-02', '16:00:00', '8 Besar', NULL, NULL, 'Belum Dimulai', NULL, '2026-07-01 21:57:27', '2026-07-01 21:59:12'),
(5, 5, 2, '2026-07-02', '16:00:00', '8 Besar', NULL, NULL, 'Belum Dimulai', NULL, '2026-07-01 21:58:04', '2026-07-01 21:59:24');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tournament_settings`
--

CREATE TABLE `tournament_settings` (
  `id` bigint UNSIGNED NOT NULL,
  `tournament_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `total_prize` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `registration_fee` decimal(12,2) NOT NULL,
  `registration_start_date` date DEFAULT NULL,
  `registration_end_date` date DEFAULT NULL,
  `banner_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_person` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_info` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `tournament_settings`
--

INSERT INTO `tournament_settings` (`id`, `tournament_name`, `description`, `total_prize`, `registration_fee`, `registration_start_date`, `registration_end_date`, `banner_image`, `contact_person`, `payment_info`, `created_at`, `updated_at`) VALUES
(1, 'MLBB Cup 2026', 'Turnamen Mobile Legends Bang Bang terbesar tahun ini.', 'Rp 50.000.000', 150000.00, '2026-07-02', '2026-08-01', 'settings/lmlR1KkZ8OhfdJMlF0ZJSV01GKWNwfw0W6cRnNWd.png', '081234567890', '[{\"bank\":\"BCA\",\"account\":\"8210 3456 789\",\"holder\":\"Panitia Esport MLBB\"},{\"bank\":\"GoPay \\/ DANA\",\"account\":\"0812 3456 7890\",\"holder\":\"Panitia Esport MLBB\"}]', '2026-07-01 20:46:42', '2026-07-01 20:47:10');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'participant',
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `role`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@esport.com', NULL, 'admin', '$2y$12$sIBKDmmpvVu1JnsPvMZ3WO3G2LaeSvEtGeAR037QEXj3HKnKh2f16', NULL, '2026-06-28 23:57:00', '2026-06-28 23:57:00'),
(2, 'Peserta Satu', 'peserta@esport.com', NULL, 'participant', '$2y$12$x5VgiI46.OJpA/DUQdUUg.1qO1cCeuCkiTjIA1DQJWDdUMI7VGDXe', NULL, '2026-06-28 23:57:01', '2026-06-28 23:57:01'),
(3, 'Adha', 'adhanoerhidayah4@gmail.com', NULL, 'participant', '$2y$12$K1Ti719aTvydWlns8XFhuO8GpNWOBKVVcb5MTlYiLcx1.lSBEn/xe', NULL, '2026-06-29 00:34:07', '2026-06-29 00:34:07'),
(4, 'Adha', 'adhanoerhidayah@gmail.com', NULL, 'participant', '$2y$12$NYt4If/bZ5gUPQXM3oT36e0jDsT6lskiRf1YQSyJNEqjhq9kk.X5C', NULL, '2026-07-01 19:33:50', '2026-07-01 19:33:50'),
(6, 'Rizky Pradana', 'rrqhoshi@esport.com', NULL, 'participant', '$2y$12$O9d1BmOlAkioEnZDtIFN4.Md6gFw28ogQNSd3B6VhRRJwrAm79v3W', NULL, '2026-07-01 21:51:35', '2026-07-01 21:51:35'),
(7, 'Winda Gustiani', 'evoslegends@esport.com', NULL, 'participant', '$2y$12$4E9QuO93aF.x7NT.qniHiueV7J6/lwyx1dCD42/tbV02LhlctwRSC', NULL, '2026-07-01 21:51:35', '2026-07-01 21:51:35'),
(8, 'Michael Jordan', 'onic@esport.com', NULL, 'participant', '$2y$12$Fnk107qTLHR2agbGnb9dbudJ3ikj8pKpucBBion82qQLyMixB16rS', NULL, '2026-07-01 21:51:36', '2026-07-01 21:51:36'),
(9, 'Jonathan Christie', 'alterego@esport.com', NULL, 'participant', '$2y$12$OSqDiXtToREaXl9IfWt97uY6WfmMdITrBNZh/I6F1LlZ8QlsmeCL2', NULL, '2026-07-01 21:51:36', '2026-07-01 21:51:36'),
(10, 'Fajar Ardiansyah', 'bigetron@esport.com', NULL, 'participant', '$2y$12$0rTEkG6NAWEekpVrULKb7OrgabneLMN1VASD5GdeWRgAZZ/q2GNru', NULL, '2026-07-01 21:51:37', '2026-07-01 21:51:37'),
(11, 'Dimas Prayoga', 'aurafire@esport.com', NULL, 'participant', '$2y$12$nR7Q/21x6IOAdNObstN7DuZko/ZuTShCQKyk2FnyObYe6MzN2hj4a', NULL, '2026-07-01 21:51:37', '2026-07-01 21:51:37'),
(12, 'Aditya Nugraha', 'rebellion@esport.com', NULL, 'participant', '$2y$12$IKPxChUbBKewLtHLt9p05eTkMOGI9smBaQ4zbzXqoK/b2FxTdGYK6', NULL, '2026-07-01 21:51:37', '2026-07-01 21:51:37'),
(13, 'Arya Wiguna', 'dewa@esport.com', NULL, 'participant', '$2y$12$N6KClOTeSCdEiTL/aok1kOpFtEqfLAlp1VuNrd2QSoctGZZAA7mBy', NULL, '2026-07-01 21:51:38', '2026-07-01 21:51:38'),
(14, 'Rafi Ahmad', 'archangel@esport.com', NULL, 'participant', '$2y$12$SoYv4Jj.BIlVP704L1DZY.P5gxoLmKoICgOzCIPsQDjHyFIG2Q0FC', NULL, '2026-07-01 21:51:38', '2026-07-01 21:51:38'),
(15, 'Sultan Malik', 'kok@esport.com', NULL, 'participant', '$2y$12$4ywcoHAaUU3PFSiDIZ8r2O/MpldAjs1qQVzIk73ybdA8eZ1x5GSom', NULL, '2026-07-01 21:51:39', '2026-07-01 21:51:39'),
(16, 'Wayan Sudarma', 'baliunited@esport.com', NULL, 'participant', '$2y$12$2wOYzQUL63K8t/yrcgRks.q7rH6iXKf6JnboV8uFUsMk4zKIUXkuW', NULL, '2026-07-01 21:51:39', '2026-07-01 21:51:39'),
(17, 'Rendra Pratama', 'phoenixgg@esport.com', NULL, 'participant', '$2y$12$VDEfaPgGYhgFF8cadFUt2.5ZLJFSK3xzSzP0allbAPqSjmpYNYAIS', NULL, '2026-07-01 21:51:39', '2026-07-01 21:51:39'),
(18, 'Andromeda Bintang', 'stargazer@esport.com', NULL, 'participant', '$2y$12$tyna0R32d0FesXF6hUdTpOBFJyE1PMPBU5GwE89odpvyQfbwIbU.a', NULL, '2026-07-01 21:51:40', '2026-07-01 21:51:40'),
(19, 'Petir Naga', 'tdragon@esport.com', NULL, 'participant', '$2y$12$LQKPhjbiGh05A2T3KPC5new5oMB6VrKxzzKpGXNxey5mvhkmbHmHK', NULL, '2026-07-01 21:51:40', '2026-07-01 21:51:40');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payments_team_id_foreign` (`team_id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `teams`
--
ALTER TABLE `teams`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teams_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `team_members`
--
ALTER TABLE `team_members`
  ADD PRIMARY KEY (`id`),
  ADD KEY `team_members_team_id_foreign` (`team_id`);

--
-- Indeks untuk tabel `tournament_matches`
--
ALTER TABLE `tournament_matches`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tournament_matches_team_a_id_foreign` (`team_a_id`),
  ADD KEY `tournament_matches_team_b_id_foreign` (`team_b_id`);

--
-- Indeks untuk tabel `tournament_settings`
--
ALTER TABLE `tournament_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `teams`
--
ALTER TABLE `teams`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `team_members`
--
ALTER TABLE `team_members`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=84;

--
-- AUTO_INCREMENT untuk tabel `tournament_matches`
--
ALTER TABLE `tournament_matches`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `tournament_settings`
--
ALTER TABLE `tournament_settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_team_id_foreign` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `teams`
--
ALTER TABLE `teams`
  ADD CONSTRAINT `teams_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `team_members`
--
ALTER TABLE `team_members`
  ADD CONSTRAINT `team_members_team_id_foreign` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tournament_matches`
--
ALTER TABLE `tournament_matches`
  ADD CONSTRAINT `tournament_matches_team_a_id_foreign` FOREIGN KEY (`team_a_id`) REFERENCES `teams` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `tournament_matches_team_b_id_foreign` FOREIGN KEY (`team_b_id`) REFERENCES `teams` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
