-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 21, 2026 at 11:48 AM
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
-- Table structure for table `hak_akses`
--

CREATE TABLE `hak_akses` (
  `id` int(11) NOT NULL,
  `nama_hak_akses` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hak_akses`
--

INSERT INTO `hak_akses` (`id`, `nama_hak_akses`, `deskripsi`, `created_at`) VALUES
(1, 'operator', 'Hak akses untuk petugas operasional parkir', '2026-12-09 05:06:53'),
(2, 'Akses RFID', 'Hak akses untuk menggunakan fitur Manajemen RFID', '2026-12-09 05:06:53'),
(3, 'Owner', 'Hak akses untuk mengelola sistem PARKIRKU sebagai Owner.', '2026-12-09 08:07:54'),
(4, 'Admin', 'Hak akses untuk mengelola operasional parkir sebagai Admin.', '2026-12-09 09:41:32');

-- --------------------------------------------------------

--
-- Table structure for table `hak_akses_menu`
--

CREATE TABLE `hak_akses_menu` (
  `id` int(11) NOT NULL,
  `hak_akses_id` int(11) NOT NULL,
  `kode_menu` varchar(100) NOT NULL,
  `nama_menu` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hak_akses_menu`
--

INSERT INTO `hak_akses_menu` (`id`, `hak_akses_id`, `kode_menu`, `nama_menu`) VALUES
(1, 1, 'petugas', 'Dashboard Petugas'),
(2, 1, 'petugas/masuk', 'Parkir Masuk'),
(3, 1, 'petugas/keluar', 'Parkir Keluar'),
(4, 1, 'petugas/riwayat', 'Riwayat Parkir'),
(5, 1, 'petugas/bantuan', 'Bantuan Petugas'),
(6, 1, 'petugas/tiket', 'Tiket Parkir'),
(8, 3, 'owner/dashboard', 'Dashboard Owner'),
(9, 3, 'owner/akun', 'Manajemen Akun'),
(10, 3, 'owner/tambah', 'Tambah Akun'),
(11, 3, 'owner/kartu-nfc', 'Manajemen Kartu NFC'),
(12, 3, 'owner/profil', 'Profil Owner'),
(13, 2, 'rfid', 'Manajemen RFID'),
(14, 4, 'admin', 'Dashboard Admin'),
(15, 4, 'kendaraan', 'Data Kendaraan'),
(16, 4, 'perangkat', 'Monitoring Perangkat'),
(17, 4, 'kartu-langganan', 'Kartu Langganan'),
(18, 4, 'riwayat-perangkat', 'Riwayat Perangkat'),
(19, 4, 'laporan', 'Laporan Transaksi'),
(20, 4, 'bantuan', 'Permintaan Bantuan'),
(21, 1, 'petugas/kendaraan', 'Manajemen Kendaraan');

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

--
-- Dumping data for table `kartu_langganan`
--

INSERT INTO `kartu_langganan` (`id`, `nomor_kartu`, `kendaraan_id`, `tanggal_mulai`, `tanggal_berakhir`, `status`, `created_at`) VALUES
(1, 'NFC001', 3, '2026-11-26', '2026-12-26', 'Aktif', '2026-11-26 11:03:56'),
(2, 'NFC002', 3, '2026-11-27', '2026-12-27', 'Aktif', '2026-11-27 04:43:36'),
(3, 'NFC003', 1, '2026-12-02', '2027-01-01', 'Nonaktif', '2026-12-02 05:11:57');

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

--
-- Dumping data for table `kartu_nfc`
--

INSERT INTO `kartu_nfc` (`id`, `nomor_kartu`, `saldo`, `status`, `created_at`) VALUES
(1, 'NFC001', 0.00, 'Aktif', '2026-11-26 03:36:14'),
(2, 'NFC002', 1000.00, 'Aktif', '2026-11-27 04:23:02'),
(3, 'NFC003', 5000.00, 'Aktif', '2026-11-28 12:02:36');

-- --------------------------------------------------------

--
-- Table structure for table `kendaraan`
--

CREATE TABLE `kendaraan` (
  `id` int(11) NOT NULL,
  `pelanggan_id` int(11) DEFAULT NULL,
  `nomor_polisi` varchar(15) NOT NULL,
  `jenis_kendaraan` enum('Motor','Mobil') NOT NULL,
  `merk` varchar(100) DEFAULT NULL,
  `warna` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kendaraan`
--

INSERT INTO `kendaraan` (`id`, `pelanggan_id`, `nomor_polisi`, `jenis_kendaraan`, `merk`, `warna`, `created_at`) VALUES
(1, NULL, 'BA 1234 AA', 'Motor', 'Honda', 'hitam', '2026-11-25 05:39:43'),
(2, NULL, 'BA 1234 XX', 'Mobil', 'mobil', 'pink', '2026-11-25 07:02:51'),
(3, NULL, 'BA 1234 CX', 'Mobil', 'mobil', 'merah', '2026-11-26 05:15:27'),
(5, 12, 'BA 9999 ZZ', 'Motor', 'Honda', 'hitam', '2026-12-19 06:19:31'),
(6, 9, 'BA 5678 ZV', 'Motor', 'yamaha', 'biru', '2026-12-21 10:06:30');

-- --------------------------------------------------------

--
-- Table structure for table `notifikasi_pelanggan`
--

CREATE TABLE `notifikasi_pelanggan` (
  `id` int(11) NOT NULL,
  `pelanggan_id` int(11) NOT NULL,
  `transaksi_id` int(11) DEFAULT NULL,
  `judul` varchar(150) NOT NULL,
  `pesan` text NOT NULL,
  `tipe` enum('masuk','keluar','durasi','info') NOT NULL DEFAULT 'info',
  `dibaca` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifikasi_pelanggan`
--

INSERT INTO `notifikasi_pelanggan` (`id`, `pelanggan_id`, `transaksi_id`, `judul`, `pesan`, `tipe`, `dibaca`, `created_at`) VALUES
(1, 9, 46, 'Kendaraan Berhasil Masuk', 'Kendaraan dengan nomor polisi BA 5678 ZV berhasil masuk area parkir pada 21-12-2026 10:24:04.', 'masuk', 1, '2026-12-21 10:24:04'),
(2, 9, 46, 'Kendaraan Berhasil Keluar', 'Kendaraan dengan nomor polisi BA 5678 ZV berhasil keluar pada 21-12-2026 10:24:23. Durasi parkir: 00 jam 00 menit 19 detik. Total biaya: Rp2.000. Metode pembayaran: Tunai.', 'keluar', 0, '2026-12-21 10:34:23');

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

--
-- Dumping data for table `permintaan_bantuan`
--

INSERT INTO `permintaan_bantuan` (`id`, `nama_petugas`, `pesan`, `status`, `waktu`) VALUES
(1, 'Andi Saputra', 'Pengendara meminta bantuan petugas', 'Ditangani', '2026-11-27 14:33:17'),
(2, 'Andi Saputra', 'Pengendara meminta bantuan petugas', 'Selesai', '2026-11-27 14:34:10'),
(3, 'Andi Saputra', 'Pengendara meminta bantuan petugas', 'Selesai', '2026-11-27 14:44:23'),
(4, 'Andi Saputra', 'Pengendara meminta bantuan', 'Selesai', '2026-12-02 08:42:55');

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

--
-- Dumping data for table `riwayat_perangkat`
--

INSERT INTO `riwayat_perangkat` (`id`, `aksi`, `jenis_perangkat`, `status_palang`, `status_sensor`, `nama_admin`, `waktu`) VALUES
(1, 'Buka Palang', 'palang', 1, NULL, 'lismah', '2026-11-26 09:45:41'),
(2, 'Tutup Palang', 'palang', 0, NULL, 'lismah', '2026-11-26 09:45:42'),
(3, 'Buka Palang', 'palang', 1, NULL, 'lismah', '2026-11-26 09:45:43'),
(4, 'Nonaktifkan Sensor', 'palang', 0, NULL, 'lismah', '2026-11-26 09:48:24'),
(5, 'Aktifkan Sensor', 'palang', 0, NULL, 'lismah', '2026-11-26 09:48:42'),
(6, 'Nonaktifkan Sensor', 'palang', 0, NULL, 'lismah', '2026-11-26 09:52:07'),
(7, 'Nonaktifkan Sensor', 'sensor', 0, 0, 'lismah', '2026-11-26 09:56:59'),
(8, 'Aktifkan Sensor', 'sensor', 0, 1, 'lismah', '2026-11-26 09:57:01'),
(9, 'Nonaktifkan Sensor', 'sensor', 0, 0, 'lismah', '2026-11-26 09:57:02'),
(10, 'Aktifkan Sensor', 'sensor', 0, 1, 'lismah', '2026-11-26 10:02:58'),
(11, 'Tutup Palang', 'palang', 0, NULL, 'lismah', '2026-11-26 10:03:02'),
(12, 'Nonaktifkan Sensor', 'sensor', 0, 0, 'lismah', '2026-11-26 10:03:06'),
(13, 'Aktifkan Sensor', 'sensor', 0, 1, 'lismah', '2026-11-27 04:00:45'),
(14, 'Buka Palang', 'palang', 1, NULL, 'lismah', '2026-11-27 04:00:47'),
(15, 'Nonaktifkan Sensor', 'sensor', 0, 0, 'lismah', '2026-11-27 04:03:38'),
(16, 'Tutup Palang', 'palang', 0, NULL, 'lismah', '2026-11-27 04:03:39'),
(17, 'Aktifkan Sensor', 'sensor', 0, 1, 'lismah', '2026-11-27 04:09:08'),
(18, 'Buka Palang', 'palang', 1, NULL, 'lismah', '2026-11-27 04:09:10'),
(19, 'Nonaktifkan Sensor', 'sensor', 0, 0, 'lismah', '2026-11-27 05:28:24'),
(20, 'Tutup Palang', 'palang', 0, NULL, 'lismah', '2026-11-27 05:28:25'),
(21, 'Aktifkan Sensor', 'sensor', 0, 1, 'lismah', '2026-11-27 06:04:56'),
(22, 'Buka Palang', 'palang', 1, NULL, 'lismah', '2026-11-27 06:04:58'),
(23, 'Nonaktifkan Sensor', 'sensor', 0, 0, 'lismah', '2026-11-27 06:05:19'),
(24, 'Tutup Palang', 'palang', 0, NULL, 'lismah', '2026-11-27 06:05:21'),
(25, 'Aktifkan Sensor', 'sensor', 0, 1, 'lismah', '2026-11-27 06:05:23'),
(26, 'Buka Palang Otomatis - Kendaraan Masuk', 'palang', 1, 1, 'Andi Saputra', '2026-11-27 06:06:43'),
(27, 'Nonaktifkan Sensor', 'sensor', 0, 0, 'lismah', '2026-11-27 06:13:00'),
(28, 'Tutup Palang', 'palang', 0, NULL, 'lismah', '2026-11-27 06:13:03'),
(29, 'Aktifkan Sensor', 'sensor', 0, 1, 'lismah', '2026-11-27 06:13:06'),
(30, 'Buka Palang Otomatis - Kendaraan Keluar', 'palang', 1, 1, 'Andi Saputra', '2026-11-27 06:13:36'),
(31, 'Buka Palang Otomatis - Kendaraan Masuk', 'palang', 1, 1, 'Andi Saputra', '2026-11-27 06:31:45'),
(32, 'Tutup Palang Otomatis', 'palang', 0, 1, 'Andi Saputra', '2026-11-27 06:31:50'),
(33, 'Buka Palang Otomatis - Kendaraan Keluar', 'palang', 1, 1, 'Andi Saputra', '2026-11-27 06:33:03'),
(34, 'Buka Palang Otomatis - Kendaraan Masuk', 'palang', 1, 1, 'Andi Saputra', '2026-11-27 06:33:15'),
(35, 'Tutup Palang Otomatis', 'palang', 0, 1, 'Andi Saputra', '2026-11-27 06:33:20'),
(36, 'Buka Palang Otomatis - Kendaraan Keluar', 'palang', 1, 1, 'Andi Saputra', '2026-11-27 06:43:30'),
(37, 'Tutup Palang Otomatis', 'palang', 0, 1, 'Andi Saputra', '2026-11-27 06:43:35'),
(38, 'Nonaktifkan Sensor', 'sensor', 0, 0, 'lismah', '2026-11-27 06:46:52'),
(39, 'Aktifkan Sensor', 'sensor', 0, 1, 'lismah', '2026-11-27 06:46:55'),
(40, 'Buka Palang Otomatis - Kendaraan Masuk', 'palang', 1, 1, 'Andi Saputra', '2026-11-27 07:01:48'),
(41, 'Tutup Palang Otomatis', 'palang', 0, 1, 'Andi Saputra', '2026-11-27 07:02:26'),
(42, 'Buka Palang Otomatis - Kendaraan Keluar', 'palang', 1, 1, 'Andi Saputra', '2026-11-27 07:06:44'),
(43, 'Tutup Palang Otomatis', 'palang', 0, 1, 'Andi Saputra', '2026-11-27 07:06:49'),
(44, 'Buka Palang Otomatis - Kendaraan Keluar', 'palang', 1, 1, 'Andi Saputra', '2026-11-27 07:16:05'),
(45, 'Tutup Palang Otomatis', 'palang', 0, 1, 'Andi Saputra', '2026-11-27 07:16:10'),
(46, 'Buka Palang Otomatis - Kendaraan Masuk', 'palang', 1, 1, 'Andi Saputra', '2026-11-27 07:20:08'),
(47, 'Tutup Palang Otomatis', 'palang', 0, 1, 'Andi Saputra', '2026-11-27 07:20:25'),
(48, 'Buka Palang Otomatis - Kendaraan Keluar', 'palang', 1, 1, 'Andi Saputra', '2026-11-27 07:21:40'),
(49, 'Tutup Palang Otomatis', 'palang', 0, 1, 'Andi Saputra', '2026-11-27 07:21:45'),
(50, 'Buka Palang Otomatis - Kendaraan Masuk', 'palang', 1, 1, 'Andi Saputra', '2026-11-27 08:37:06'),
(51, 'Buka Palang Otomatis - Kendaraan Keluar', 'palang', 1, 1, 'Andi Saputra', '2026-11-27 09:15:01'),
(52, 'Tutup Palang Otomatis', 'palang', 0, 1, 'Andi Saputra', '2026-11-27 09:15:06'),
(53, 'Buka Palang Otomatis - Kendaraan Masuk', 'palang', 1, 1, 'Andi Saputra', '2026-11-27 09:15:53'),
(54, 'Tutup Palang Otomatis', 'palang', 0, 1, 'Andi Saputra', '2026-11-27 09:16:14'),
(55, 'Buka Palang Otomatis - Kendaraan Keluar', 'palang', 1, 1, 'Andi Saputra', '2026-11-27 09:20:26'),
(56, 'Tutup Palang Otomatis', 'palang', 0, 1, 'Andi Saputra', '2026-11-27 09:20:31'),
(57, 'Buka Palang Otomatis - Kendaraan Masuk', 'palang', 1, 1, 'Andi Saputra', '2026-11-27 09:24:01'),
(58, 'Tutup Palang Otomatis', 'palang', 0, 1, 'Andi Saputra', '2026-11-27 09:24:44'),
(59, 'Buka Palang Otomatis - Kendaraan Keluar', 'palang', 1, 1, 'Andi Saputra', '2026-11-27 09:25:20'),
(60, 'Tutup Palang Otomatis', 'palang', 0, 1, 'Andi Saputra', '2026-11-27 09:25:25'),
(61, 'Buka Palang', 'palang', 1, NULL, 'lismah', '2026-11-27 10:15:13'),
(62, 'Tutup Palang', 'palang', 0, NULL, 'lismah', '2026-11-27 10:15:17'),
(63, 'Buka Palang Otomatis - Kendaraan Masuk', 'palang', 1, 1, 'Andi Saputra', '2026-11-27 11:00:39'),
(64, 'Tutup Palang Otomatis', 'palang', 0, 1, 'Andi Saputra', '2026-11-27 11:00:48'),
(65, 'Buka Palang Otomatis - Kendaraan Keluar', 'palang', 1, 1, 'Andi Saputra', '2026-11-27 11:01:14'),
(66, 'Tutup Palang Otomatis', 'palang', 0, 1, 'Andi Saputra', '2026-11-27 11:01:19'),
(67, 'Buka Palang Otomatis - Kendaraan Masuk', 'palang', 1, 1, 'Andi Saputra', '2026-11-27 11:02:11'),
(68, 'Tutup Palang Otomatis', 'palang', 0, 1, 'Andi Saputra', '2026-11-27 11:02:13'),
(69, 'Buka Palang Otomatis - Kendaraan Keluar', 'palang', 1, 1, 'Andi Saputra', '2026-11-27 11:02:43'),
(70, 'Tutup Palang Otomatis', 'palang', 0, 1, 'Andi Saputra', '2026-11-27 11:02:48'),
(71, 'Sensor diaktifkan', 'sensor', 0, 1, 'lismah', '2026-12-01 22:05:19'),
(72, 'Palang ditutup', 'palang', 0, 1, 'lismah', '2026-12-01 22:05:34'),
(73, 'Sensor dinonaktifkan', 'sensor', 0, 0, 'lismah', '2026-12-01 22:05:45'),
(74, 'Sensor diaktifkan', 'sensor', 0, 1, 'lismah', '2026-12-01 22:06:20'),
(75, 'Palang dibuka', 'palang', 1, 1, 'lismah', '2026-12-01 22:06:56'),
(76, 'Palang ditutup', 'palang', 0, 1, 'lismah', '2026-12-01 22:07:34'),
(77, 'Palang dibuka - kendaraan masuk', 'palang', 1, 1, 'Andi Saputra', '2026-12-02 00:26:47'),
(78, 'Palang dibuka - kendaraan keluar', 'palang', 1, 1, 'Andi Saputra', '2026-12-02 00:27:18'),
(79, 'Palang ditutup - kendaraan keluar', 'palang', 0, 1, 'Andi Saputra', '2026-12-02 00:27:23'),
(80, 'Palang dibuka', 'palang', 1, 1, 'lismah', '2026-12-02 00:30:54'),
(81, 'Palang ditutup', 'palang', 0, 1, 'lismah', '2026-12-02 00:31:17'),
(82, 'Sensor dinonaktifkan', 'sensor', 0, 0, 'lismah', '2026-12-02 00:37:24'),
(83, 'Sensor diaktifkan', 'sensor', 0, 1, 'lismah', '2026-12-02 00:54:35'),
(84, 'Palang dibuka - kendaraan masuk', 'palang', 1, 1, 'Andi Saputra', '2026-12-02 00:55:05'),
(85, 'Palang ditutup - kendaraan masuk', 'palang', 0, 1, 'Andi Saputra', '2026-12-02 01:08:50'),
(86, 'Palang dibuka - kendaraan keluar', 'palang', 1, 1, 'Andi Saputra', '2026-12-02 01:16:37'),
(87, 'Palang ditutup - kendaraan keluar', 'palang', 0, 1, 'Andi Saputra', '2026-12-02 01:16:44'),
(88, 'Palang dibuka - kendaraan masuk', 'palang', 1, 1, 'Andi Saputra', '2026-12-02 01:26:06'),
(89, 'Palang ditutup - kendaraan masuk', 'palang', 0, 1, 'Andi Saputra', '2026-12-02 01:26:27'),
(90, 'Palang dibuka - kendaraan keluar', 'palang', 1, 1, 'Andi Saputra', '2026-12-02 01:29:00'),
(91, 'Palang dibuka - kendaraan masuk', 'palang', 1, 1, 'Andi Saputra', '2026-12-02 01:29:49'),
(92, 'Palang ditutup - kendaraan masuk', 'palang', 0, 1, 'Andi Saputra', '2026-12-02 01:29:55'),
(93, 'Palang dibuka - kendaraan keluar', 'palang', 1, 1, 'Andi Saputra', '2026-12-02 01:30:07'),
(94, 'Palang ditutup - kendaraan keluar', 'palang', 0, 1, 'Andi Saputra', '2026-12-02 01:30:13'),
(95, 'Palang dibuka - kendaraan masuk', 'palang', 1, 1, 'Andi Saputra', '2026-12-02 01:31:39'),
(96, 'Palang dibuka - kendaraan masuk', 'palang', 1, 1, 'Andi Saputra', '2026-12-02 02:27:00'),
(97, 'Palang ditutup - kendaraan masuk', 'palang', 0, 1, 'Andi Saputra', '2026-12-02 02:27:13'),
(98, 'Palang dibuka - kendaraan keluar', 'palang', 1, 1, 'Andi Saputra', '2026-12-02 02:27:46'),
(99, 'Palang ditutup - kendaraan keluar', 'palang', 0, 1, 'Andi Saputra', '2026-12-02 02:27:52'),
(100, 'Palang dibuka - kendaraan keluar', 'palang', 1, 1, 'Andi Saputra', '2026-12-02 02:33:36'),
(101, 'Palang dibuka - kendaraan masuk', 'palang', 1, 1, 'Andi Saputra', '2026-12-02 03:03:21'),
(102, 'Palang dibuka - kendaraan keluar', 'palang', 1, 1, 'Andi Saputra', '2026-12-02 03:08:59'),
(103, 'Palang ditutup - kendaraan keluar', 'palang', 0, 1, 'Andi Saputra', '2026-12-02 03:09:06'),
(104, 'Palang dibuka - kendaraan masuk', 'palang', 1, 1, 'Andi Saputra', '2026-12-19 00:11:58'),
(105, 'Palang ditutup - kendaraan masuk', 'palang', 0, 1, 'Andi Saputra', '2026-12-19 00:12:28'),
(106, 'Palang dibuka - kendaraan keluar', 'palang', 1, 1, 'Andi Saputra', '2026-12-19 00:15:03'),
(107, 'Palang ditutup - kendaraan keluar', 'palang', 0, 1, 'Andi Saputra', '2026-12-19 00:15:08'),
(108, 'Palang dibuka - kendaraan masuk', 'palang', 1, 1, 'Andi Saputra', '2026-12-19 00:21:59'),
(109, 'Palang ditutup - kendaraan masuk', 'palang', 0, 1, 'Andi Saputra', '2026-12-19 00:22:06'),
(110, 'Palang dibuka - kendaraan keluar', 'palang', 1, 1, 'Andi Saputra', '2026-12-19 00:22:28'),
(111, 'Palang ditutup - kendaraan keluar', 'palang', 0, 1, 'Andi Saputra', '2026-12-19 00:22:35'),
(112, 'Palang dibuka - kendaraan masuk', 'palang', 1, 1, 'Andi Saputra', '2026-12-19 21:19:49'),
(113, 'Palang dibuka - kendaraan keluar', 'palang', 1, 1, 'Andi Saputra', '2026-12-19 21:20:32'),
(114, 'Palang ditutup - kendaraan keluar', 'palang', 0, 1, 'Andi Saputra', '2026-12-19 21:20:37'),
(115, 'Palang dibuka - kendaraan masuk', 'palang', 1, 1, 'Andi Saputra', '2026-12-19 21:21:28'),
(116, 'Palang ditutup - kendaraan masuk', 'palang', 0, 1, 'Andi Saputra', '2026-12-19 21:21:42'),
(117, 'Palang dibuka - kendaraan keluar', 'palang', 1, 1, 'Andi Saputra', '2026-12-19 21:22:23'),
(118, 'Palang ditutup - kendaraan keluar', 'palang', 0, 1, 'Andi Saputra', '2026-12-19 21:22:29'),
(119, 'Palang dibuka - kendaraan masuk', 'palang', 1, 1, 'Andi Saputra', '2026-12-21 03:10:02'),
(120, 'Palang ditutup - kendaraan masuk', 'palang', 0, 1, 'Andi Saputra', '2026-12-21 03:10:31'),
(121, 'Palang dibuka - kendaraan keluar', 'palang', 1, 1, 'Andi Saputra', '2026-12-21 03:11:48'),
(122, 'Palang ditutup - kendaraan keluar', 'palang', 0, 1, 'Andi Saputra', '2026-12-21 03:11:53'),
(123, 'Palang dibuka - kendaraan masuk', 'palang', 1, 1, 'Andi Saputra', '2026-12-21 03:24:04'),
(124, 'Palang ditutup - kendaraan masuk', 'palang', 0, 1, 'Andi Saputra', '2026-12-21 03:24:07'),
(125, 'Palang dibuka - kendaraan keluar', 'palang', 1, 1, 'Andi Saputra', '2026-12-21 03:24:23');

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

--
-- Dumping data for table `status_perangkat`
--

INSERT INTO `status_perangkat` (`id`, `sensor_aktif`, `palang_terbuka`, `diperbarui_pada`) VALUES
(1, 1, 1, '2026-12-21 03:24:23');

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

--
-- Dumping data for table `tarif_parkir`
--

INSERT INTO `tarif_parkir` (`id`, `jenis_kendaraan`, `tarif_per_jam`, `created_at`) VALUES
(1, 'Motor', 2000.00, '2026-11-25 05:32:28'),
(2, 'Mobil', 5000.00, '2026-11-25 05:32:28');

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

--
-- Dumping data for table `transaksi_parkir`
--

INSERT INTO `transaksi_parkir` (`id`, `kode_tiket`, `metode_masuk`, `kartu_nfc_id`, `kartu_langganan_id`, `kendaraan_id`, `waktu_masuk`, `waktu_keluar`, `biaya`, `metode_pembayaran`, `status`, `petugas_masuk`, `petugas_keluar`, `created_at`, `foto_masuk`, `foto_keluar`) VALUES
(5, '589fa2a0a521df110157efc2766293b9', 'QR', NULL, NULL, 2, '2026-11-25 21:22:09', '2026-11-26 10:44:59', 40000.00, 'NFC', 'Keluar', 3, 3, '2026-11-25 14:22:09', NULL, NULL),
(6, '328c383bd28795a1dbe43acaee5a7362', 'QR', NULL, NULL, 1, '2026-11-26 10:58:27', '2026-11-26 10:59:07', 2000.00, 'Tunai', 'Keluar', 3, 3, '2026-11-26 03:58:27', NULL, NULL),
(7, 'acc63aa86f5c80f6c56acc170bfb5659', 'QR', NULL, NULL, 2, '2026-11-26 11:00:15', '2026-11-26 11:01:17', 5000.00, 'NFC', 'Keluar', 3, 3, '2026-11-26 04:00:15', NULL, NULL),
(8, 'ea81ff79237689804abb2a1609ef42a9', 'QR', NULL, NULL, 1, '2026-11-26 11:42:39', '2026-11-26 11:42:51', 2000.00, 'NFC', 'Keluar', 3, 3, '2026-11-26 04:42:39', NULL, NULL),
(9, '6d421de424b9b196bb0d5e7f215414e9', 'QR', NULL, NULL, 2, '2026-11-26 11:45:59', '2026-11-26 11:46:09', 5000.00, 'Tunai', 'Keluar', 3, 3, '2026-11-26 04:45:59', NULL, NULL),
(10, 'cdd075bf6d5996b63cb564358ace3b7e', 'QR', NULL, NULL, 2, '2026-11-26 11:46:51', '2026-11-26 12:12:59', 5000.00, 'Tunai', 'Keluar', 3, 3, '2026-11-26 04:46:51', NULL, NULL),
(11, '3633aa7c59f5a4cdfd26fef3411c2c7d', 'QR', NULL, NULL, 3, '2026-11-26 12:42:31', '2026-11-26 12:43:30', 5000.00, 'Tunai', 'Keluar', 3, 3, '2026-11-26 05:42:31', NULL, NULL),
(12, '69c57c044553a08eacf47de03d4ca46d', 'NFC', 1, NULL, 1, '2026-11-26 13:39:03', '2026-11-26 13:45:28', 2000.00, 'NFC', 'Keluar', 3, 3, '2026-11-26 06:39:03', NULL, NULL),
(13, '50176238b5a153464dfd019a5953b911', 'NFC', 1, NULL, 1, '2026-11-26 17:33:55', '2026-11-26 20:24:46', 2000.00, 'NFC', 'Keluar', 3, 3, '2026-11-26 10:33:55', NULL, 'uploads/kendaraan/keluar_2c4d37104856a2aa.jpg'),
(14, 'b17c05edcf3151d8b5174660f073272d', 'Langganan', NULL, 1, 3, '2026-11-26 18:09:19', '2026-11-26 18:19:04', 0.00, 'Langganan', 'Keluar', 3, 3, '2026-11-26 11:09:19', NULL, NULL),
(15, '69d4d07379bcb17f1a80382469daa2b9', 'QR', NULL, NULL, 1, '2026-11-27 10:52:32', '2026-11-27 11:09:38', 2000.00, 'Tunai', 'Keluar', 3, 3, '2026-11-27 03:52:32', 'uploads/kendaraan/masuk_97f5adb7783a29d1721f94ab.jpg', 'uploads/kendaraan/keluar_293b6c94a6ef7152.jpg'),
(16, '6cd39b387936f6dd417368320f731c1e', 'QR', NULL, NULL, 3, '2026-11-27 11:01:14', '2026-11-27 11:04:44', 5000.00, 'Tunai', 'Keluar', 3, 3, '2026-11-27 04:01:14', 'uploads/kendaraan/masuk_361dd6fc2bfa7fe0592b84e5.jpg', 'uploads/kendaraan/keluar_ae46a01271b45a93.jpg'),
(17, 'c7f322abcd6011531c1aa34fd45d3601', 'NFC', 1, NULL, 1, '2026-11-27 11:11:16', '2026-11-27 11:12:48', 2000.00, 'NFC', 'Keluar', 3, 3, '2026-11-27 04:11:16', 'uploads/kendaraan/masuk_8eba9978399eeaf78994353a.jpg', 'uploads/kendaraan/keluar_1fc8e027a809ca56.jpg'),
(18, '38bd49e00c888167df8db3cfa9a7a9a3', 'NFC', 2, NULL, 1, '2026-11-27 11:24:30', '2026-11-27 11:26:44', 2000.00, 'NFC', 'Keluar', 3, 3, '2026-11-27 04:24:30', 'uploads/kendaraan/masuk_b5767fe2d5639b8f3612a525.jpg', 'uploads/kendaraan/keluar_3296cf9a52e59e92.jpg'),
(19, '797f1de21f44c829a9cdf4f5707c8f99', 'NFC', 2, NULL, 1, '2026-11-27 11:32:01', '2026-11-27 11:35:36', 2000.00, 'NFC', 'Keluar', 3, 3, '2026-11-27 04:32:01', 'uploads/kendaraan/masuk_529b346024255cc6ccb40de0.jpg', 'uploads/kendaraan/keluar_2f40ee65b8459f1e.jpg'),
(20, '6b4b5cda68cc403d430d4160e41d6e1b', 'Langganan', NULL, 2, 3, '2026-11-27 11:53:13', '2026-11-27 12:21:04', 0.00, 'Langganan', 'Keluar', 3, 3, '2026-11-27 04:53:13', 'uploads/kendaraan/masuk_4d3eafce6ce7e46e6a7a7134.jpg', 'uploads/kendaraan/keluar_6ecedf048673b7f9.jpg'),
(21, '3dfa6aefa88cee98de50689110702220', 'Langganan', NULL, 2, 3, '2026-11-27 12:21:46', '2026-11-27 12:24:59', 0.00, 'Langganan', 'Keluar', 3, 3, '2026-11-27 05:21:46', 'uploads/kendaraan/masuk_42372ed0de9a095aa21e7af6.jpg', 'uploads/kendaraan/keluar_cc2eafd16e6c0289.jpg'),
(22, '9d9f489bb899ae4d8b3c24be9f9ed15c', 'NFC', 1, NULL, 1, '2026-11-27 12:25:36', '2026-11-27 14:16:05', 2000.00, 'NFC', 'Keluar', 3, 3, '2026-11-27 05:25:36', 'uploads/kendaraan/masuk_164ac77c49f484e43029cd65.jpg', 'uploads/kendaraan/keluar_4fbdad0be2b091cf.jpg'),
(23, 'c0943e18956f37664d14d1dfd62c4d8a', 'QR', NULL, NULL, 3, '2026-11-27 13:06:43', '2026-11-27 13:13:36', 5000.00, 'Tunai', 'Keluar', 3, 3, '2026-11-27 06:06:43', 'uploads/kendaraan/masuk_eaeefe1a490a205ecf06c088.jpg', 'uploads/kendaraan/keluar_8872e681139dcaab.jpg'),
(24, '789e7822b353ae13d63c15ab159d1124', 'QR', NULL, NULL, 2, '2026-11-27 13:31:45', '2026-11-27 13:33:03', 5000.00, 'Tunai', 'Keluar', 3, 3, '2026-11-27 06:31:45', 'uploads/kendaraan/masuk_66fab15056438791e0f253f5.jpg', 'uploads/kendaraan/keluar_bc5f023f554cd7b5.jpg'),
(25, '30d65ee89e7fd4cd2f00cb1127490179', 'QR', NULL, NULL, 2, '2026-11-27 13:33:15', '2026-11-27 13:43:30', 5000.00, 'Tunai', 'Keluar', 3, 3, '2026-11-27 06:33:15', 'uploads/kendaraan/masuk_4afb988999ca1b48136b7dee.jpg', 'uploads/kendaraan/keluar_98b9fd92d54a6f55.jpg'),
(26, '79512c554444239425df4cdd7dc357bc', 'QR', NULL, NULL, 2, '2026-11-27 14:01:48', '2026-11-27 14:06:44', 5000.00, 'Tunai', 'Keluar', 3, 3, '2026-11-27 07:01:48', 'uploads/kendaraan/masuk_d82efa6a1b471ae2e0416f43.jpg', 'uploads/kendaraan/keluar_c4d754a0aa975e4a.jpg'),
(27, '249639c5c3a8ce3b837fb46377e5ab95', 'Langganan', NULL, 2, 3, '2026-11-27 14:20:08', '2026-11-27 14:21:40', 0.00, 'Langganan', 'Keluar', 3, 3, '2026-11-27 07:20:08', 'uploads/kendaraan/masuk_08eaa5d36bb51581663c60cb.jpg', 'uploads/kendaraan/keluar_7717554a48d2c114.jpg'),
(28, '2374b531bf285a146840f589a0a9b35f', 'QR', NULL, NULL, 1, '2026-11-27 15:37:06', '2026-11-27 16:15:01', 2000.00, 'Tunai', 'Keluar', 3, 3, '2026-11-27 08:37:06', 'uploads/kendaraan/masuk_f5af1871108b7e8565b2323d.jpg', 'uploads/kendaraan/keluar_829288a9599df2a9.jpg'),
(29, '1628b9b9fe67162c3d2e21cec1795007', 'NFC', 1, NULL, 1, '2026-11-27 16:15:53', '2026-11-27 16:20:26', 2000.00, 'NFC', 'Keluar', 3, 3, '2026-11-27 09:15:53', 'uploads/kendaraan/masuk_74086a48b01601e575fa7d7d.jpg', 'uploads/kendaraan/keluar_83d3c6b63f262bf3.jpg'),
(30, '20e581bd1c3de94892a94233543c3058', 'Langganan', NULL, 1, 3, '2026-11-27 16:24:01', '2026-11-27 16:25:20', 0.00, 'Langganan', 'Keluar', 3, 3, '2026-11-27 09:24:01', 'uploads/kendaraan/masuk_7359c3241c649edfb65fb4b6.jpg', 'uploads/kendaraan/keluar_a6625e4ffe3464ca.jpg'),
(31, '290738bacec89f5b04add809b81be2f4', 'QR', NULL, NULL, 1, '2026-11-27 18:00:39', '2026-11-27 18:01:14', 2000.00, 'Tunai', 'Keluar', 3, 3, '2026-11-27 11:00:39', 'uploads/kendaraan/masuk_d3087e8dab992b686b22f967.jpg', 'uploads/kendaraan/keluar_9a1946a078adaa0a.jpg'),
(32, '3328612d67989af7409916998a5ebec8', 'QR', NULL, NULL, 2, '2026-11-27 18:02:11', '2026-11-27 18:02:43', 5000.00, 'Tunai', 'Keluar', 3, 3, '2026-11-27 11:02:11', 'uploads/kendaraan/masuk_06c5e0516afd557d34924774.jpg', 'uploads/kendaraan/keluar_4b61bacc7f45a30e.jpg'),
(33, 'PK-20261202064004-86CBF9', 'QR', NULL, NULL, 1, '2026-12-02 06:40:04', '2026-12-02 07:10:15', 2000.00, 'Tunai', 'Keluar', 3, 3, '2026-12-02 06:40:04', 'uploads/kendaraan/masuk/masuk_20261202064004_b6a7471b.jpg', 'uploads/kendaraan/keluar/keluar_20261202071015_1b8b67a8.jpg'),
(34, 'PK-20261202072647-C9B8F5', 'QR', NULL, NULL, 1, '2026-12-02 07:26:47', '2026-12-02 07:27:18', 2000.00, 'Tunai', 'Keluar', 3, 3, '2026-12-02 07:26:47', 'uploads/kendaraan/masuk/masuk_20261202072647_43776ca0.jpg', 'uploads/kendaraan/keluar/keluar_20261202072718_504b9fa3.jpg'),
(35, 'PK-20261202075505-57577C', 'QR', NULL, NULL, 1, '2026-12-02 07:55:05', '2026-12-02 08:16:37', 2000.00, 'Tunai', 'Keluar', 3, 3, '2026-12-02 07:55:05', 'uploads/kendaraan/masuk/masuk_20261202075505_428c3d6c.jpg', 'uploads/kendaraan/keluar/keluar_20261202081637_f5a80b11.jpg'),
(36, 'PK-20261202082606-D1A64E', 'NFC', 3, NULL, 3, '2026-12-02 08:26:06', '2026-12-02 08:29:00', 5000.00, 'NFC', 'Keluar', 3, 3, '2026-12-02 08:26:06', 'uploads/kendaraan/masuk/masuk_20261202082606_7c482d4b.jpg', 'uploads/kendaraan/keluar/keluar_20261202082900_f24a814f.jpg'),
(37, 'PK-20261202082949-3EABD9', 'NFC', 3, NULL, 1, '2026-12-02 08:29:49', '2026-12-02 08:30:07', 2000.00, 'NFC', 'Keluar', 3, 3, '2026-12-02 08:29:49', 'uploads/kendaraan/masuk/masuk_20261202082949_a6f2e538.jpg', 'uploads/kendaraan/keluar/keluar_20261202083007_5a2a87c0.jpg'),
(38, 'PK-20261202083139-0AD5EB', 'NFC', 1, NULL, 1, '2026-12-02 08:31:39', '2026-12-02 09:33:36', 4000.00, 'NFC', 'Keluar', 3, 3, '2026-12-02 08:31:39', 'uploads/kendaraan/masuk/masuk_20261202083139_57c38ea2.jpg', 'uploads/kendaraan/keluar/keluar_20261202093336_3260651a.jpg'),
(39, 'PK-20261202092700-5C58C8', 'Langganan', NULL, 1, 3, '2026-12-02 09:27:00', '2026-12-02 09:27:46', 0.00, 'Langganan', 'Keluar', 3, 3, '2026-12-02 09:27:00', 'uploads/kendaraan/masuk/masuk_20261202092700_04da5a31.jpg', 'uploads/kendaraan/keluar/keluar_20261202092746_b3b11540.jpg'),
(40, 'PK-20261202100321-B0903B', 'NFC', 3, NULL, 3, '2026-12-02 10:03:21', '2026-12-02 10:08:59', 5000.00, 'NFC', 'Keluar', 3, 3, '2026-12-02 10:03:21', 'uploads/kendaraan/masuk/masuk_20261202100321_0acfe976.jpg', 'uploads/kendaraan/keluar/keluar_20261202100859_8c6f8842.jpg'),
(41, 'PK-20261219071158-81E532', 'QR', NULL, NULL, 1, '2026-12-19 07:11:58', '2026-12-19 07:15:03', 2000.00, 'Tunai', 'Keluar', 3, 3, '2026-12-19 07:11:58', 'uploads/kendaraan/masuk/masuk_20261219071158_79d0f5af.jpg', 'uploads/kendaraan/keluar/keluar_20261219071503_82883bd1.jpg'),
(42, 'PK-20261219072159-617616', 'NFC', 1, NULL, 1, '2026-12-19 07:21:59', '2026-12-19 07:22:28', 2000.00, 'NFC', 'Keluar', 3, 3, '2026-12-19 07:21:59', 'uploads/kendaraan/masuk/masuk_20261219072159_c20f26b3.jpg', 'uploads/kendaraan/keluar/keluar_20261219072228_5e950cb8.jpg'),
(43, 'PK-20261220041949-585343', 'QR', NULL, NULL, 1, '2026-12-20 04:19:49', '2026-12-20 04:20:32', 2000.00, 'Tunai', 'Keluar', 3, 3, '2026-12-20 04:19:49', 'uploads/kendaraan/masuk/masuk_20261220041949_13867695.jpg', 'uploads/kendaraan/keluar/keluar_20261220042032_fb2fe1a3.jpg'),
(44, 'PK-20261220042128-97F78F', 'QR', NULL, NULL, 3, '2026-12-20 04:21:28', '2026-12-20 04:22:23', 5000.00, 'Tunai', 'Keluar', 3, 3, '2026-12-20 04:21:28', 'uploads/kendaraan/masuk/masuk_20261220042128_04635b86.jpg', 'uploads/kendaraan/keluar/keluar_20261220042223_657cf014.jpg'),
(45, 'PK-20261221101002-E12533', 'QR', NULL, NULL, 6, '2026-12-21 10:10:02', '2026-12-21 10:11:48', 2000.00, 'Tunai', 'Keluar', 3, 3, '2026-12-21 10:10:02', 'uploads/kendaraan/masuk/masuk_20261221101002_3667ff4e.jpg', 'uploads/kendaraan/keluar/keluar_20261221101148_bd6183ba.jpg'),
(46, 'PK-20261221102404-9B459C', 'QR', NULL, NULL, 6, '2026-12-21 10:24:04', '2026-12-21 10:24:23', 2000.00, 'Tunai', 'Keluar', 3, 3, '2026-12-21 10:24:04', 'uploads/kendaraan/masuk/masuk_20261221102404_ba9db80f.jpg', 'uploads/kendaraan/keluar/keluar_20261221102423_f6c30f04.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('owner','admin','petugas','master','pelanggan') DEFAULT 'petugas',
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `email_verified_at` datetime DEFAULT NULL,
  `verification_token_hash` varchar(255) DEFAULT NULL,
  `verification_expires_at` datetime DEFAULT NULL,
  `reset_token_hash` varchar(255) DEFAULT NULL,
  `reset_expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `status`, `created_at`, `email_verified_at`, `verification_token_hash`, `verification_expires_at`, `reset_token_hash`, `reset_expires_at`) VALUES
(1, 'Nur Asiah', 'nurnasution7119@gmail.com', '$2y$10$bQ.k5/OyAJwigAF8b9KKd.h/pF/uBcWjliaIc3ASoB42oAQW0NAja', 'owner', 'aktif', '2026-11-25 04:23:56', '2026-11-25 11:23:56', NULL, NULL, NULL, NULL),
(2, 'lismah', 'lismah@gmail.com', '$2y$10$WyaV7O.SxiqA3pd24uAL2.oQda1AKLCUVtEy4Vz16iY5JyboNKVZ2', 'admin', 'aktif', '2026-11-25 05:00:18', '2026-11-25 12:00:18', NULL, NULL, NULL, NULL),
(3, 'Andi Saputra', 'andi@gmail.com', '$2y$10$LTA3asjhOTib.ChK5yw3weBaSfS9/LC111wJqFLf6BqryfHjdlfc2', 'petugas', 'aktif', '2026-11-25 06:06:15', '2026-11-25 13:06:15', NULL, NULL, NULL, NULL),
(7, 'yuni', 'yuni@gmail.com', '$2y$10$qm5Zv9YrV1zBRB7jdBoRZeXVd/gbDVRBdVVRZk91HLo15TzUK0hju', 'petugas', 'aktif', '2026-12-02 08:58:37', '2026-12-02 08:58:37', NULL, NULL, NULL, NULL),
(9, 'fika', 'pelanggan@gmail.com', '$2y$10$To9rPiUMtWwNK.kJNFQvJeHl0wxm1opzaZe2mrJi4sYsA/HjW0hRC', 'pelanggan', 'aktif', '2026-12-18 00:30:58', '2026-12-21 15:45:17', NULL, NULL, NULL, NULL),
(10, 'Lina Rafika', 'linarafika0@gmail.com', '$2y$10$X/aOKrrYeAOfXr0JBjnZDuxmPZvm4fO2I2hOMHcxZyHfKToO/K4X2', 'master', 'aktif', '2026-12-08 18:37:22', '2026-12-09 12:42:25', NULL, NULL, NULL, NULL),
(11, 'habib', 'habib@gmail.com', '$2y$10$8pIkLJ4T7iri/zlvNH/J6uAxODhXGR2dTRRrE36ZUXpe2mJu1vwrW', 'petugas', 'aktif', '2026-12-09 10:59:52', '2026-12-09 10:59:52', NULL, NULL, NULL, NULL),
(12, 'lili', 'lili@gmail.com', '$2y$10$J76pCBF513HUGVBZXw62ROuVQIQ/zsLek45h9URDnsmfG2VOZVG2u', 'pelanggan', 'aktif', '2026-12-19 06:19:31', NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_hak_akses`
--

CREATE TABLE `user_hak_akses` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `hak_akses_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_hak_akses`
--

INSERT INTO `user_hak_akses` (`id`, `user_id`, `hak_akses_id`) VALUES
(4, 2, 4),
(5, 2, 2),
(14, 11, 1),
(15, 1, 3),
(16, 3, 1),
(17, 7, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `hak_akses`
--
ALTER TABLE `hak_akses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hak_akses_menu`
--
ALTER TABLE `hak_akses_menu`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unik_hak_menu` (`hak_akses_id`,`kode_menu`);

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
-- Indexes for table `notifikasi_pelanggan`
--
ALTER TABLE `notifikasi_pelanggan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_notifikasi_pelanggan` (`pelanggan_id`),
  ADD KEY `idx_notifikasi_transaksi` (`transaksi_id`);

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
-- Indexes for table `user_hak_akses`
--
ALTER TABLE `user_hak_akses`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `hak_akses`
--
ALTER TABLE `hak_akses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `hak_akses_menu`
--
ALTER TABLE `hak_akses_menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `kartu_langganan`
--
ALTER TABLE `kartu_langganan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `kartu_nfc`
--
ALTER TABLE `kartu_nfc`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `kendaraan`
--
ALTER TABLE `kendaraan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `notifikasi_pelanggan`
--
ALTER TABLE `notifikasi_pelanggan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `permintaan_bantuan`
--
ALTER TABLE `permintaan_bantuan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `riwayat_perangkat`
--
ALTER TABLE `riwayat_perangkat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=126;

--
-- AUTO_INCREMENT for table `status_perangkat`
--
ALTER TABLE `status_perangkat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tarif_parkir`
--
ALTER TABLE `tarif_parkir`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `transaksi_parkir`
--
ALTER TABLE `transaksi_parkir`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `user_hak_akses`
--
ALTER TABLE `user_hak_akses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `kartu_langganan`
--
ALTER TABLE `kartu_langganan`
  ADD CONSTRAINT `kartu_langganan_ibfk_1` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`);

--
-- Constraints for table `notifikasi_pelanggan`
--
ALTER TABLE `notifikasi_pelanggan`
  ADD CONSTRAINT `fk_notifikasi_pelanggan` FOREIGN KEY (`pelanggan_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_notifikasi_transaksi` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi_parkir` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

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
