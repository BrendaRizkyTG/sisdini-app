-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 17 Nov 2025 pada 05.45
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sisdini`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `deteksi`
--

CREATE TABLE `deteksi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `usia` int(11) NOT NULL,
  `usia_val` int(11) NOT NULL,
  `jenis_kelamin` varchar(255) NOT NULL,
  `jk_val` int(11) NOT NULL,
  `telepon` varchar(255) DEFAULT NULL,
  `aktivitas` varchar(255) DEFAULT NULL,
  `aktivitas_val` int(11) DEFAULT NULL,
  `tinggi_badan` int(11) DEFAULT NULL,
  `berat_badan` int(11) DEFAULT NULL,
  `imt` varchar(255) DEFAULT NULL,
  `imt_val` int(11) DEFAULT NULL,
  `tekanan_darah` varchar(255) DEFAULT NULL,
  `td_val` int(11) DEFAULT NULL,
  `hipertensi` varchar(255) DEFAULT NULL,
  `hipertensi_val` int(11) DEFAULT NULL,
  `gula_darah` double DEFAULT NULL,
  `gula_darah_val` int(11) DEFAULT NULL,
  `kardiovaskular` varchar(255) DEFAULT NULL,
  `kardio_val` int(11) DEFAULT NULL,
  `hasil` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `deteksi`
--

INSERT INTO `deteksi` (`id`, `nama`, `usia`, `usia_val`, `jenis_kelamin`, `jk_val`, `telepon`, `aktivitas`, `aktivitas_val`, `tinggi_badan`, `berat_badan`, `imt`, `imt_val`, `tekanan_darah`, `td_val`, `hipertensi`, `hipertensi_val`, `gula_darah`, `gula_darah_val`, `kardiovaskular`, `kardio_val`, `hasil`, `created_at`, `updated_at`) VALUES
(1, 'asa', 45, 1, 'Laki-laki', 1, '0842792771', 'cukup', 1, 168, 67, '23.74', 1, '200/90', 3, 'Tidak', 0, 167, 0, 'Tidak', 0, 'Berisiko', '2025-09-21 11:00:25', '2025-09-21 11:00:25'),
(2, 'asa', 45, 1, 'Laki-laki', 1, '0842792771', 'cukup', 1, 168, 67, '23.74', 1, '200/90', 3, 'Tidak', 0, 167, 0, 'Tidak', 0, 'Berisiko', '2025-09-21 11:15:32', '2025-09-21 11:15:32'),
(3, 'fara', 33, 0, 'Perempuan', 0, '082192183732', 'cukup', 1, 155, 45, '18.73', 1, '189/100', 3, 'Tidak', 0, 100, 0, 'Tidak', 0, 'Berisiko', '2025-09-21 11:26:40', '2025-09-21 11:26:40'),
(4, 'andia', 43, 1, 'Perempuan', 0, '08764636768', 'kurang', 0, 154, 35, '14.76', 0, '99/77', 0, 'Tidak', 0, 111, 0, 'Tidak', 0, 'Berisiko', '2025-09-21 19:55:27', '2025-09-21 19:55:27'),
(5, 'Samsul Arifin', 45, 1, 'Laki-laki', 1, '08564365678', 'kurang', 0, 189, 58, '16.24', 0, '130/90', 2, 'Ya', 1, 190, 0, 'Tidak', 0, 'Berisiko', '2025-09-21 23:47:10', '2025-09-21 23:47:10'),
(6, 'asa', 45, 1, 'Laki-laki', 1, '0842792771', 'cukup', 1, 156, 65, '26.71', 2, '129/87', 1, 'Tidak', 0, 189, 0, 'Tidak', 0, 'Berisiko', '2025-09-23 23:51:15', '2025-09-23 23:51:15');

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
-- Struktur dari tabel `kontak`
--

CREATE TABLE `kontak` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subjek` varchar(255) NOT NULL,
  `pesan` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_08_13_191444_create_deteksi_table', 1),
(6, '2025_08_31_181626_create_kontak_table', 1);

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
-- Struktur dari tabel `personal_access_tokens`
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
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin SISDINI', 'admin@gmail.com', NULL, '$2y$10$qKH0c3TCHnukD2YoTgiSWeG78fz3dSqsJXfDf69INYrV4m7UV1ws2', 'admin', NULL, '2025-09-03 07:51:14', '2025-09-03 07:51:14'),
(2, 'Dokter SISDINI', 'dokter@gmail.com', NULL, '$2y$10$pS7x6Ehb1SWTYuUdJhOvx.xhIt52HgvBDwv6xOy0JQTk9gwlIA5mG', 'dokter', NULL, '2025-09-03 07:51:14', '2025-09-03 07:51:14');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `deteksi`
--
ALTER TABLE `deteksi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `kontak`
--
ALTER TABLE `kontak`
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
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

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
-- AUTO_INCREMENT untuk tabel `deteksi`
--
ALTER TABLE `deteksi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kontak`
--
ALTER TABLE `kontak`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
