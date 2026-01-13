-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 13 Jan 2026 pada 11.47
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `uts_pbo2`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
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
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `karyawans`
--

CREATE TABLE `karyawans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `jabatan` varchar(255) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `karyawans`
--

INSERT INTO `karyawans` (`id`, `nama`, `jabatan`, `alamat`, `created_at`, `updated_at`) VALUES
(1, 'Udin', 'Kuli', 'Jl. Surya Wangsa', '2026-01-13 01:02:05', '2026-01-13 02:30:25'),
(2, 'Amat', 'Admin', 'Jl. Ahmad Yani', '2026-01-13 01:58:13', '2026-01-13 02:30:53'),
(3, 'Gilgans', 'Kasir', 'Jl. Peramuan', '2026-01-13 02:31:47', '2026-01-13 02:31:47');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_11_19_103233_create_sembako_table', 1),
(5, '2026_01_13_082158_create_karyawans_table', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sembako`
--

CREATE TABLE `sembako` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_barang` varchar(255) NOT NULL,
  `nama_barang` varchar(255) NOT NULL,
  `kategori` varchar(255) NOT NULL,
  `satuan` varchar(255) NOT NULL,
  `harga` int(11) NOT NULL,
  `stok` int(11) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sembako`
--

INSERT INTO `sembako` (`id`, `kode_barang`, `nama_barang`, `kategori`, `satuan`, `harga`, `stok`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'SBK001', 'Beras Medium', 'Bahan Pokok', 'Kg', 15000, 40, NULL, '2025-11-19 03:57:30', '2026-01-13 00:05:34'),
(2, 'SBK002', 'Beras Premium', 'Bahan Pokok', 'Kg', 15000, 40, NULL, '2025-11-19 03:57:30', '2025-11-19 03:57:30'),
(3, 'SBK003', 'Minyak Goreng 1L', 'Minyak', 'Botol', 14000, 60, NULL, '2025-11-19 03:57:30', '2025-11-19 03:57:30'),
(4, 'SBK004', 'Gula Pasir 1Kg', 'Bahan Pokok', 'Kg', 13500, 35, NULL, '2025-11-19 03:57:30', '2025-11-19 03:57:30'),
(5, 'SBK005', 'Telur Ayam', 'Protein', 'Kg', 26000, 30, NULL, '2025-11-19 03:57:30', '2025-11-19 03:57:30'),
(6, 'SBK006', 'Tepung Terigu 1Kg', 'Bahan Pokok', 'Kg', 12000, 45, NULL, '2025-11-19 03:57:30', '2025-11-19 03:57:30'),
(7, 'SBK007', 'Mie Instan', 'Makanan', 'Bungkus', 5000, 100, NULL, '2025-11-19 03:57:30', '2025-11-19 04:11:35'),
(8, 'SBK008', 'Garam Halus', 'Bahan Pokok', 'Pack', 4000, 80, NULL, '2025-11-19 03:57:30', '2025-11-19 03:57:30'),
(9, 'SBK009', 'Sabun Cuci Piring', 'Kebersihan', 'Botol', 6000, 55, NULL, '2025-11-19 03:57:30', '2025-11-19 03:57:30'),
(10, 'SBK010', 'Sabun Mandi', 'Kebersihan', 'Bungkus', 3500, 70, NULL, '2025-11-19 03:57:30', '2025-11-19 03:57:30'),
(11, 'SBK011', 'Kopi Sachet', 'Minuman', 'Bungkus', 2000, 150, NULL, '2025-11-19 03:57:30', '2025-11-19 03:57:30'),
(12, 'SBK012', 'Teh Celup', 'Minuman', 'Kotak', 9000, 40, NULL, '2025-11-19 03:57:30', '2025-11-19 03:57:30'),
(13, 'SBK013', 'Susu Bubuk', 'Minuman', 'Kotak', 25000, 25, NULL, '2025-11-19 03:57:30', '2025-11-19 03:57:30'),
(14, 'SBK014', 'Kecap Manis', 'Bumbu', 'Botol', 12000, 30, NULL, '2025-11-19 03:57:30', '2025-11-19 03:57:30'),
(15, 'SBK015', 'Saus Sambal', 'Bumbu', 'Botol', 10000, 30, NULL, '2025-11-19 03:57:30', '2025-11-19 03:57:30'),
(16, 'SBK016', 'Bawang Merah', 'Sayuran', 'Kg', 28000, 20, NULL, '2025-11-19 03:57:30', '2025-11-19 03:57:30'),
(17, 'SBK017', 'Bawang Putih', 'Sayuran', 'Kg', 27000, 18, NULL, '2025-11-19 03:57:30', '2025-11-19 03:57:30'),
(18, 'SBK018', 'Kentang', 'Sayuran', 'Kg', 16000, 35, NULL, '2025-11-19 03:57:30', '2025-11-19 03:57:30'),
(19, 'SBK019', 'Wortel', 'Sayuran', 'Kg', 15000, 30, NULL, '2025-11-19 03:57:30', '2025-11-19 03:57:30'),
(20, 'SBK020', 'Cabe Merah', 'Sayuran', 'Kg', 40000, 15, NULL, '2025-11-19 03:57:30', '2025-11-19 03:57:30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('g8xBSnjih8PAZU7DWpbfFJtH9CTHW5q1BkM6oN3F', 5, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiMEJIbHRualJlWGdDZXNyNFFFdTBQZFU5NnJRVFdseXhRR3pnZkxEMiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6MzoidXJsIjthOjE6e3M6ODoiaW50ZW5kZWQiO3M6Mjk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zZW1iYWtvIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6NTt9', 1768293500),
('pHmi2KGmkbvvQm2uSdGYmxhAgTUa0eUn4kOEjMAI', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSGdBMWo3OGxIeTZKdE43TmZrb21FNXN2b25DOFJ1djVqb3Y4eVc1cSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1768301185);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Test User', 'test@example.com', '2025-11-19 03:57:30', '$2y$12$J8jVK.jAg1yCWLLwSiRLQuvbDhUC8gVRSpFLAvA07PH2inowO58re', 'BGy87xxc2G', '2025-11-19 03:57:30', '2025-11-19 03:57:30'),
(2, 'akbar', 'channelakbar159@gmail.com', NULL, '$2y$12$I6P/tAR9f2.X1Ut0gHZAYOLeH4R6jzrZIpXph4a7wMK7mJU1zg3g6', NULL, '2025-11-19 08:26:05', '2025-11-19 08:26:05'),
(3, 'igoy', 'email@gmail.com', NULL, '$2y$12$pOquUxVTunsmZzJXqI1XFeCO/P0./wMsoFCIG4VHAaAojJso6DsJy', NULL, '2025-11-19 17:22:00', '2025-11-19 17:22:00'),
(5, 'akbar', 'gilz123@gmail.com', NULL, '$2y$12$LZ3IabGQnffLTKxzOWdctOYibfN621Ato.VKg0fKYfAkI1Kf2ozLq', NULL, '2026-01-12 22:11:10', '2026-01-12 22:11:10'),
(6, 'agil', 'agilganteng@gmail.com', NULL, '$2y$12$ON1BrS0uAquRLbksboKAdemefxI65JRCqTzfXbb3SP//ZxSWTEyZy', NULL, '2026-01-13 02:43:59', '2026-01-13 02:43:59');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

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
-- Indeks untuk tabel `karyawans`
--
ALTER TABLE `karyawans`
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
-- Indeks untuk tabel `sembako`
--
ALTER TABLE `sembako`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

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
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `karyawans`
--
ALTER TABLE `karyawans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `sembako`
--
ALTER TABLE `sembako`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
