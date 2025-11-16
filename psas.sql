-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 16, 2025 at 10:49 AM
-- Server version: 8.0.43
-- PHP Version: 8.2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `psas`
--

-- --------------------------------------------------------

--
-- Table structure for table `pembelian_emas`
--

CREATE TABLE `pembelian_emas` (
  `id_pembelian` int NOT NULL,
  `id_user` int NOT NULL,
  `atas_nama` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `tanggal_beli` date NOT NULL,
  `berat` decimal(10,2) NOT NULL,
  `nama_bank` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `tempat_pembelian` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembelian_emas`
--

INSERT INTO `pembelian_emas` (`id_pembelian`, `id_user`, `atas_nama`, `tanggal_beli`, `berat`, `nama_bank`, `tempat_pembelian`, `keterangan`) VALUES
(1, 0, 'chengson', '2025-11-01', 0.13, 'bca', '', 'aaa'),
(3, 7, 'Christoper Maximiliano Salim', '2025-11-01', 0.02, 'BRI', '', '1'),
(4, 8, 'Christoper Maximiliano Salim', '2025-11-01', 1.00, 'BRI', '1', '1');

-- --------------------------------------------------------

--
-- Table structure for table `register`
--

CREATE TABLE `register` (
  `id` int NOT NULL,
  `nama` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `username` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_general_ci NOT NULL,
  `kode_pos` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `register`
--

INSERT INTO `register` (`id`, `nama`, `username`, `password`, `alamat`, `kode_pos`) VALUES
(7, 'Christoper Maximiliano Salim', 'chris.71.71', '$2y$10$pLFJR.Sha8xdyr.rUgmLEOFC361rlXBiEQRXURh0n29l3rmFzV4Ym', '1', 909090),
(8, 'jefferson andrew', 'jeff', '$2y$10$5wAksewE66ElHpCDrwskN.X8vpoGBD0NGZL.HzuI8qVt7tqzK6JA.', '1', 123456);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pembelian_emas`
--
ALTER TABLE `pembelian_emas`
  ADD PRIMARY KEY (`id_pembelian`);

--
-- Indexes for table `register`
--
ALTER TABLE `register`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pembelian_emas`
--
ALTER TABLE `pembelian_emas`
  MODIFY `id_pembelian` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `register`
--
ALTER TABLE `register`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
