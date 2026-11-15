-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 08, 2026 at 12:49 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_rentalmobil`
--

-- --------------------------------------------------------

--
-- Table structure for table `mobil`
--

CREATE TABLE `mobil` (
  `id_mobil` int(11) NOT NULL,
  `merk` varchar(100) DEFAULT NULL,
  `tipe` varchar(100) DEFAULT NULL,
  `plat_nomor` varchar(20) DEFAULT NULL,
  `tahun` int(11) DEFAULT NULL,
  `status` enum('Tersedia','Disewa','Servis') DEFAULT NULL,
  `transmisi` enum('Manual','Matic') DEFAULT NULL,
  `kapasitas_kursi` int(2) DEFAULT NULL,
  `bahan_bakar` varchar(30) DEFAULT NULL,
  `harga_harian` bigint(20) DEFAULT NULL,
  `harga_mingguan` bigint(20) DEFAULT NULL,
  `harga_bulanan` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mobil`
--

INSERT INTO `mobil` (`id_mobil`, `merk`, `tipe`, `plat_nomor`, `tahun`, `status`, `transmisi`, `kapasitas_kursi`, `bahan_bakar`, `harga_harian`, `harga_mingguan`, `harga_bulanan`) VALUES
(1, 'Toyota', 'Avanza', 'BK 1234 AA', 2022, 'Tersedia', 'Manual', 7, 'Bensin', 350000, 2200000, 8500000),
(2, 'Toyota', 'Innova Reborn', 'BK 5678 BB', 2023, 'Tersedia', 'Matic', 7, 'Diesel', 550000, 3500000, 13000000),
(3, 'Mitsubishi', 'Pajero Sport', 'BK 1111 CC', 2024, 'Tersedia', 'Matic', 7, 'Diesel', 900000, 6000000, 22000000),
(4, 'Honda', 'Brio', 'BK 2222 DD', 2023, 'Tersedia', 'Manual', 5, 'Bensin', 300000, 1800000, 7000000),
(5, 'Suzuki', 'Ertiga', 'BK 3333 EE', 2022, 'Disewa', 'Manual', 7, 'Bensin', 400000, 2500000, 9500000),
(6, 'Daihatsu', 'Xenia', 'BK 4444 FF', 2021, 'Servis', 'Manual', 7, 'Bensin', 350000, 2200000, 8500000),
(7, 'Toyota', 'Fortuner', 'BK 5555 GG', 2024, 'Tersedia', 'Matic', 7, 'Diesel', 850000, 5500000, 20000000),
(8, 'Honda', 'HR-V', 'BK 6666 HH', 2023, 'Tersedia', 'Matic', 5, 'Bensin', 500000, 3200000, 12000000),
(9, 'Mitsubishi', 'Xpander', 'BK 7777 II', 2022, 'Disewa', 'Matic', 7, 'Bensin', 450000, 2800000, 10500000),
(10, 'Toyota', 'Rush', 'BK 8888 JJ', 2023, 'Tersedia', 'Manual', 7, 'Bensin', 400000, 2500000, 9500000);

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `nik` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `nama`, `alamat`, `telepon`, `nik`) VALUES
(1, 'Ayundha Octarini', 'Tangerang', '08123456789', '3201111111111111'),
(2, 'Budi Santoso', 'Jakarta', '08111111111', '3202222222222222'),
(3, 'Dhamar Wreda Sena', 'Bogor', '085714079912', '320333333333333'),
(4, 'Muffin Assegaf', 'Bandung', '083467142514', '3204444444444444');

-- --------------------------------------------------------

--
-- Table structure for table `pemesanan`
--

CREATE TABLE `pemesanan` (
  `id_pemesanan` int(11) NOT NULL,
  `id_pelanggan` int(11) DEFAULT NULL,
  `nama_customer` varchar(100) DEFAULT NULL,
  `id_mobil` int(11) DEFAULT NULL,
  `id_supir` int(11) DEFAULT NULL,
  `tanggal_sewa` date DEFAULT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `total_harga` decimal(12,2) DEFAULT NULL,
  `status` enum('Diproses','Disetujui','Ditolak') DEFAULT 'Diproses',
  `luar_kota` enum('Ya','Tidak') DEFAULT 'Tidak',
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `identitas` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pemesanan`
--

INSERT INTO `pemesanan` (`id_pemesanan`, `id_pelanggan`, `nama_customer`, `id_mobil`, `id_supir`, `tanggal_sewa`, `tanggal_kembali`, `total_harga`, `status`, `luar_kota`, `metode_pembayaran`, `identitas`) VALUES
(3, 1, 'Ayundha Octarini', 1, NULL, '2026-08-09', '2026-08-10', 500000.00, 'Diproses', 'Tidak', NULL, NULL),
(4, 2, 'Budi Santoso', 1, NULL, '2026-08-11', '2026-08-12', 500000.00, 'Diproses', 'Tidak', NULL, NULL),
(5, 3, 'Dhamar Wreda Sena', 1, NULL, '2026-08-13', '2026-08-14', 500000.00, 'Diproses', 'Tidak', NULL, NULL),
(6, 4, 'Muffin Assegaf', 1, NULL, '2026-08-15', '2026-08-16', 500000.00, 'Diproses', 'Tidak', NULL, NULL),
(8, 2, 'Raju', 2, NULL, '2026-06-08', '2026-06-09', 550000.00, 'Diproses', 'Tidak', 'QRIS', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `supir`
--

CREATE TABLE `supir` (
  `id_supir` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `status` enum('Aktif','Cuti') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','customer') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` datetime DEFAULT NULL,
  `nama` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`, `last_login`, `nama`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500', 'admin', '2026-06-02 13:47:28', '2026-06-08 12:46:43', 'Administrator'),
(2, 'customer', 'f4ad231214cb99a985dff0f056a36242', 'customer', '2026-06-03 13:26:52', '2026-06-08 12:07:36', 'Ayundha Octarini');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `mobil`
--
ALTER TABLE `mobil`
  ADD PRIMARY KEY (`id_mobil`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`);

--
-- Indexes for table `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD PRIMARY KEY (`id_pemesanan`),
  ADD KEY `id_pelanggan` (`id_pelanggan`),
  ADD KEY `id_mobil` (`id_mobil`),
  ADD KEY `id_driver` (`id_supir`);

--
-- Indexes for table `supir`
--
ALTER TABLE `supir`
  ADD PRIMARY KEY (`id_supir`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `mobil`
--
ALTER TABLE `mobil`
  MODIFY `id_mobil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pemesanan`
--
ALTER TABLE `pemesanan`
  MODIFY `id_pemesanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `supir`
--
ALTER TABLE `supir`
  MODIFY `id_supir` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD CONSTRAINT `pemesanan_ibfk_1` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`),
  ADD CONSTRAINT `pemesanan_ibfk_2` FOREIGN KEY (`id_mobil`) REFERENCES `mobil` (`id_mobil`),
  ADD CONSTRAINT `pemesanan_ibfk_3` FOREIGN KEY (`id_supir`) REFERENCES `supir` (`id_supir`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
