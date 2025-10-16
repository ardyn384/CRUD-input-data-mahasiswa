-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 16 Okt 2025 pada 20.00
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_kampus`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `jurusan`
--

CREATE TABLE `jurusan` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `created_at` date NOT NULL,
  `updated_at` date NOT NULL,
  `deleted_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jurusan`
--

INSERT INTO `jurusan` (`id`, `nama`, `created_at`, `updated_at`, `deleted_at`) VALUES
(2, 'ekonomi', '2025-10-16', '0000-00-00', '0000-00-00'),
(3, 'Kesehatan', '2025-10-16', '0000-00-00', '0000-00-00'),
(5, 'pendidikan', '2025-10-16', '0000-00-00', '0000-00-00'),
(6, 'ekonomi bisnis', '2025-10-16', '2025-10-16', '0000-00-00'),
(7, 'informatika ', '2025-10-16', '2025-10-16', '0000-00-00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `id` int(11) NOT NULL,
  `nama` varchar(200) NOT NULL,
  `nim` varchar(20) NOT NULL COMMENT 'nomor induk mahasiswa',
  `jurusan_id` int(11) NOT NULL,
  `umur` int(11) NOT NULL,
  `created_at` date NOT NULL,
  `updated_at` date NOT NULL,
  `deleted_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `mahasiswa`
--

INSERT INTO `mahasiswa` (`id`, `nama`, `nim`, `jurusan_id`, `umur`, `created_at`, `updated_at`, `deleted_at`) VALUES
(3, 'arsy', '2311040056', 2, 24, '2025-10-16', '0000-00-00', '0000-00-00'),
(4, 'ardiansyah', '2311040056', 5, 24, '2025-10-16', '0000-00-00', '0000-00-00'),
(5, 'dygreenery', '2311040056', 5, 24, '2025-10-16', '2025-10-16', '0000-00-00'),
(6, 'paijo', '2314567', 2, 24, '2025-10-16', '0000-00-00', '0000-00-00'),
(7, 'samsul', '2311040056', 5, 20, '2025-10-16', '0000-00-00', '0000-00-00'),
(10, 'sholeh', '2314567', 3, 19, '2025-10-16', '0000-00-00', '0000-00-00'),
(11, 'sholeh', '2314567', 3, 19, '2025-10-16', '0000-00-00', '0000-00-00'),
(12, 'ardiansyah', '2311040056', 5, 20, '2025-10-16', '0000-00-00', '0000-00-00'),
(14, 'ardiansyah itk pagi', '2311060057', 7, 20, '2025-10-16', '0000-00-00', '0000-00-00');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `jurusan`
--
ALTER TABLE `jurusan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `jurusan`
--
ALTER TABLE `jurusan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `mahasiswa`
--
ALTER TABLE `mahasiswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
