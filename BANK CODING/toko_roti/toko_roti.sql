-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 18 Okt 2025 pada 03.53
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `toko_roti`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `laporan`
--

CREATE TABLE `laporan` (
  `id` int(11) NOT NULL,
  `id_roti` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `total_harga` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `laporan`
--

INSERT INTO `laporan` (`id`, `id_roti`, `jumlah`, `total_harga`, `tanggal`) VALUES
(25, 4, 3, 30000, '2025-10-11'),
(26, 5, 4, 48000, '2025-10-11'),
(27, 6, 2, 12000, '2025-10-11'),
(28, 4, 2, 20000, '2025-10-11'),
(33, 4, 3, 30000, '2025-10-16'),
(34, 19, 2, 30000, '2025-10-16'),
(35, 20, 10, 140000, '2025-10-16');

-- --------------------------------------------------------

--
-- Struktur dari tabel `roti`
--

CREATE TABLE `roti` (
  `id` int(11) NOT NULL,
  `nama_roti` varchar(100) DEFAULT NULL,
  `harga` decimal(10,2) DEFAULT NULL,
  `stok` int(11) DEFAULT NULL,
  `gambar` varchar(100) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `roti`
--

INSERT INTO `roti` (`id`, `nama_roti`, `harga`, `stok`, `gambar`, `deskripsi`) VALUES
(4, 'Roti Keju', 10000.00, 10, 'Skyf toast_.jpeg', 'Roti keju joget'),
(5, 'Roti Sosis', 12000.00, 20, 'Easy Sausage Buns Recipe.jpeg', 'Roti sosis khas Alabama'),
(6, 'Roti Tawar', 6000.00, 25, 'Soft Fluffy Hainanese Bread Loaf (Hailam Kopitiam Bread_Roti Benggali).jpeg', 'Roti tawarr'),
(8, 'Cookies', 15000.00, 100, 'download (2).jpeg', 'cookies khas ngawi'),
(9, 'Milk', 13000.00, 600, 'download (4).jpeg', 'Susu Sapi segarrrr'),
(10, 'Roti Lembas', 20000.00, 500, 'Lembas- elven bread 🌿.jpeg', 'Roti khas Elf dari Bumi Tengah'),
(11, 'Paket Roti Bread Basket', 93000.00, 330, '🥖.jpeg', 'Paket roti banyakk'),
(12, 'Roti UwU', 5000.00, 500, 'download (5).jpeg', 'Roti Kawaii'),
(13, 'Molen', 1000.00, 789, 'pisang molen (1).jpeg', NULL),
(17, 'Roti Menara Kerju', 35000.00, 344, 'Yummy Chessy bread.jpeg', NULL),
(18, 'Cappuccino', 20000.00, 4000, 'cappuccino.jpeg', NULL),
(19, 'Farhan Kebab', 15000.00, 4998, 'Crispy BBQ Chicken Wraps.jpeg', NULL),
(20, 'MilkShake Oreo', 14000.00, 4990, 'MilkShake.jpeg', NULL),
(21, 'Smoothie Blueberry', 15000.00, 1000, 'Gorgeous Blueberry Swirl Smoothie.jpeg', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'admin', 'admin123', 'admin'),
(2, 'star', '12345', 'user'),
(3, 'suki', 'suki123', 'user'),
(4, 'bntg', '123', 'user'),
(5, 'jawa', 'jawa123', 'user'),
(6, 'al', '123', 'user');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `laporan`
--
ALTER TABLE `laporan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_roti` (`id_roti`);

--
-- Indeks untuk tabel `roti`
--
ALTER TABLE `roti`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `laporan`
--
ALTER TABLE `laporan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT untuk tabel `roti`
--
ALTER TABLE `roti`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `laporan`
--
ALTER TABLE `laporan`
  ADD CONSTRAINT `laporan_ibfk_1` FOREIGN KEY (`id_roti`) REFERENCES `roti` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
