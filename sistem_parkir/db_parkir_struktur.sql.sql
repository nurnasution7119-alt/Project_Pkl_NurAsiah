-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2026 at 11:36 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_parkir`
--

-- --------------------------------------------------------

--
-- Table structure for table `kartu_langganan`
--

CREATE TABLE `kartu_langganan` (
  `id` int(11) NOT NULL,
  `nomor_kartu` varchar(100) NOT NULL,
  `kendaraan_id` int(11) NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_berakhir` date NOT NULL,
  `status` enum('Aktif','Nonaktif') DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kartu_nfc`
--

CREATE TABLE `kartu_nfc` (
  `id` int(11) NOT NULL,
  `nomor_kartu` varchar(100) NOT NULL,
  `saldo` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('Aktif','Nonaktif') DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kendaraan`
--

CREATE TABLE `kendaraan` (
  `id` int(11) NOT NULL,
  `nomor_polisi` varchar(15) NOT NULL,
  `jenis_kendaraan` enum('Motor','Mobil') NOT NULL,
  `merk` varchar(100) DEFAULT NULL,
  `warna` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permintaan_bantuan`
--

CREATE TABLE `permintaan_bantuan` (
  `id` int(11) NOT NULL,
  `nama_petugas` varchar(100) NOT NULL,
  `pesan` varchar(255) NOT NULL DEFAULT 'Pengendara meminta bantuan',
  `status` enum('Menunggu','Ditangani','Selesai') NOT NULL DEFAULT 'Menunggu',
  `waktu` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_perangkat`
--

CREATE TABLE `riwayat_perangkat` (
  `id` int(11) NOT NULL,
  `aksi` varchar(50) NOT NULL,
  `jenis_perangkat` enum('palang','sensor') NOT NULL DEFAULT 'palang',
  `status_palang` tinyint(1) NOT NULL,
  `status_sensor` tinyint(1) DEFAULT NULL,
  `nama_admin` varchar(100) NOT NULL,
  `waktu` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `status_perangkat`
--

CREATE TABLE `status_perangkat` (
  `id` int(11) NOT NULL,
  `sensor_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `palang_terbuka` tinyint(1) NOT NULL DEFAULT 0,
  `diperbarui_pada` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tarif_parkir`
--

CREATE TABLE `tarif_parkir` (
  `id` int(11) NOT NULL,
  `jenis_kendaraan` enum('Motor','Mobil') NOT NULL,
  `tarif_per_jam` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transaksi_parkir`
--

CREATE TABLE `transaksi_parkir` (
  `id` int(11) NOT NULL,
  `kode_tiket` varchar(100) DEFAULT NULL,
  `metode_masuk` enum('QR','NFC','Langganan') NOT NULL DEFAULT 'QR',
  `kartu_nfc_id` int(11) DEFAULT NULL,
  `kartu_langganan_id` int(11) DEFAULT NULL,
  `kendaraan_id` int(11) NOT NULL,
  `waktu_masuk` datetime NOT NULL DEFAULT current_timestamp(),
  `waktu_keluar` datetime DEFAULT NULL,
  `biaya` decimal(12,2) DEFAULT 0.00,
  `metode_pembayaran` enum('Tunai','NFC','Langganan') DEFAULT NULL,
  `status` enum('Masuk','Keluar') DEFAULT 'Masuk',
  `petugas_masuk` int(11) DEFAULT NULL,
  `petugas_keluar` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `foto_masuk` varchar(255) DEFAULT NULL,
  `foto_keluar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('owner','admin','petugas') DEFAULT 'petugas',
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `email_verified_at` datetime DEFAULT NULL,
  `verification_token_hash` varchar(255) DEFAULT NULL,
  `verification_expires_at` datetime DEFAULT NULL,
  `reset_token_hash` varchar(255) DEFAULT NULL,
  `reset_expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kartu_langganan`
--
ALTER TABLE `kartu_langganan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nomor_kartu` (`nomor_kartu`),
  ADD KEY `kendaraan_id` (`kendaraan_id`);

--
-- Indexes for table `kartu_nfc`
--
ALTER TABLE `kartu_nfc`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nomor_kartu` (`nomor_kartu`);

--
-- Indexes for table `kendaraan`
--
ALTER TABLE `kendaraan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nomor_polisi` (`nomor_polisi`);

--
-- Indexes for table `permintaan_bantuan`
--
ALTER TABLE `permintaan_bantuan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `riwayat_perangkat`
--
ALTER TABLE `riwayat_perangkat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `status_perangkat`
--
ALTER TABLE `status_perangkat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tarif_parkir`
--
ALTER TABLE `tarif_parkir`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `jenis_kendaraan` (`jenis_kendaraan`);

--
-- Indexes for table `transaksi_parkir`
--
ALTER TABLE `transaksi_parkir`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unik_kode_tiket` (`kode_tiket`),
  ADD KEY `kendaraan_id` (`kendaraan_id`),
  ADD KEY `petugas_masuk` (`petugas_masuk`),
  ADD KEY `petugas_keluar` (`petugas_keluar`),
  ADD KEY `idx_transaksi_kartu_status` (`kartu_nfc_id`,`status`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kartu_langganan`
--
ALTER TABLE `kartu_langganan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kartu_nfc`
--
ALTER TABLE `kartu_nfc`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kendaraan`
--
ALTER TABLE `kendaraan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permintaan_bantuan`
--
ALTER TABLE `permintaan_bantuan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `riwayat_perangkat`
--
ALTER TABLE `riwayat_perangkat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `status_perangkat`
--
ALTER TABLE `status_perangkat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tarif_parkir`
--
ALTER TABLE `tarif_parkir`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transaksi_parkir`
--
ALTER TABLE `transaksi_parkir`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `kartu_langganan`
--
ALTER TABLE `kartu_langganan`
  ADD CONSTRAINT `kartu_langganan_ibfk_1` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`);

--
-- Constraints for table `transaksi_parkir`
--
ALTER TABLE `transaksi_parkir`
  ADD CONSTRAINT `transaksi_parkir_ibfk_1` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`),
  ADD CONSTRAINT `transaksi_parkir_ibfk_2` FOREIGN KEY (`petugas_masuk`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `transaksi_parkir_ibfk_3` FOREIGN KEY (`petugas_keluar`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
