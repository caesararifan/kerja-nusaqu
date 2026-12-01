-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Aug 29, 2025 at 10:45 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hris_nusaqu`
--

-- --------------------------------------------------------

--
-- Table structure for table `ajuan_ijin`
--

CREATE TABLE `ajuan_ijin` (
  `id_ajuan` int(11) NOT NULL,
  `id_ptk` int(11) NOT NULL,
  `tgl_pengajuan` date NOT NULL,
  `tgl_approve` date NOT NULL,
  `alasan` longtext NOT NULL,
  `sts_ajuan` int(11) DEFAULT NULL,
  `sts_ijin` int(11) DEFAULT NULL,
  `file` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ajuan_ijin`
--

INSERT INTO `ajuan_ijin` (`id_ajuan`, `id_ptk`, `tgl_pengajuan`, `tgl_approve`, `alasan`, `sts_ajuan`, `sts_ijin`, `file`) VALUES
(4, 2, '2024-05-22', '2024-05-21', 'Urusan kantor', 2, 3, '1716282345_e911ced2654d0c9dce85.pdf'),
(5, 1, '2024-09-19', '2024-12-19', 'Flu', 2, 2, '1726296083_3a5cfeed47b07e6155d9.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `ajuan_ijin_terlambat`
--

CREATE TABLE `ajuan_ijin_terlambat` (
  `id_ajuan` int(11) NOT NULL,
  `id_ptk` int(11) NOT NULL,
  `jam_datang` time DEFAULT NULL,
  `tgl_pengajuan` date NOT NULL,
  `tgl_approve` date NOT NULL,
  `alasan` longtext NOT NULL,
  `sts_ajuan` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ajuan_ijin_terlambat`
--

INSERT INTO `ajuan_ijin_terlambat` (`id_ajuan`, `id_ptk`, `jam_datang`, `tgl_pengajuan`, `tgl_approve`, `alasan`, `sts_ajuan`) VALUES
(1, 3, '08:00:00', '2024-09-05', '2024-09-05', 'Ban bocor', 2),
(2, 1, '08:00:00', '2024-12-20', '2024-12-19', 'ok', 2);

-- --------------------------------------------------------

--
-- Table structure for table `ajuan_lembur`
--

CREATE TABLE `ajuan_lembur` (
  `id_ajuan` int(11) NOT NULL,
  `id_ptk` int(11) NOT NULL,
  `tgl_pengajuan` date NOT NULL,
  `jam1` time DEFAULT NULL,
  `jam2` time DEFAULT NULL,
  `tgl_approve` datetime DEFAULT NULL,
  `tgl_approve_line` datetime DEFAULT NULL,
  `alasan` longtext NOT NULL,
  `sts_ajuan` int(11) DEFAULT NULL,
  `sts_approve_manajer` int(11) DEFAULT NULL,
  `id_user` int(11) DEFAULT NULL,
  `id_user_line` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ajuan_lembur`
--

INSERT INTO `ajuan_lembur` (`id_ajuan`, `id_ptk`, `tgl_pengajuan`, `jam1`, `jam2`, `tgl_approve`, `tgl_approve_line`, `alasan`, `sts_ajuan`, `sts_approve_manajer`, `id_user`, `id_user_line`) VALUES
(17, 353, '2025-07-27', '18:40:00', '22:40:00', '2025-07-27 07:41:02', NULL, 'ada pemeriksaan', 2, 1, 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ajuan_libur_pengganti`
--

CREATE TABLE `ajuan_libur_pengganti` (
  `id_libur` int(11) NOT NULL,
  `id_ptk` int(11) DEFAULT NULL,
  `tgl_libur` date DEFAULT NULL,
  `tgl_akhirlibur` date DEFAULT NULL,
  `jml_libur` int(11) DEFAULT NULL,
  `sts_approve` int(11) DEFAULT NULL,
  `sts_approve_manajer` int(11) DEFAULT NULL,
  `id_user` int(11) DEFAULT NULL,
  `id_user_line` int(11) DEFAULT NULL,
  `alasan` longtext DEFAULT NULL,
  `tgl_entri` date DEFAULT NULL,
  `tgl_approve` datetime DEFAULT NULL,
  `tgl_approve_line` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ajuan_libur_pengganti`
--

INSERT INTO `ajuan_libur_pengganti` (`id_libur`, `id_ptk`, `tgl_libur`, `tgl_akhirlibur`, `jml_libur`, `sts_approve`, `sts_approve_manajer`, `id_user`, `id_user_line`, `alasan`, `tgl_entri`, `tgl_approve`, `tgl_approve_line`) VALUES
(1, 4, '2024-08-08', '2024-08-08', 1, 2, 2, 1, 1, 'Holiday', '2024-08-05', '2024-08-05 13:27:58', '2024-08-05 12:49:45');

-- --------------------------------------------------------

--
-- Table structure for table `bayar_kasbon`
--

CREATE TABLE `bayar_kasbon` (
  `id_bayar_kasbon` int(11) NOT NULL,
  `id_kasbon_karyawan` int(11) DEFAULT NULL,
  `nominal_bayar` bigint(20) DEFAULT NULL,
  `tgl_bayar` date DEFAULT NULL,
  `bulan` int(11) NOT NULL,
  `tahun` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cabang`
--

CREATE TABLE `cabang` (
  `id` int(11) UNSIGNED NOT NULL,
  `nama_cabang` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `kota` varchar(50) NOT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `status` enum('aktif','tidak aktif') DEFAULT 'aktif',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `lat` double(10,6) DEFAULT NULL,
  `lng` double(10,6) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cabang`
--

INSERT INTO `cabang` (`id`, `nama_cabang`, `alamat`, `kota`, `telepon`, `status`, `created_at`, `updated_at`, `lat`, `lng`) VALUES
(1, 'Cabang 1', 'Jln. Dr. Sutomo III A No. 35 Gresik', 'Surabaya', '242342', 'aktif', '2025-08-17 05:55:25', '2025-08-17 10:39:19', -6.178841, 106.812172),
(2, 'Cabang 2', 'Jl. Anggresk 8 Nganjuk', 'Nganjuk', '4543534', 'aktif', '2025-08-17 05:55:45', '2025-08-17 11:13:22', -7.355246, 112.815589),
(3, 'Cabang 3', 'jl. kutisari 40', 'Jakarta', '242342', 'aktif', '2025-08-17 10:37:01', '2025-08-17 10:37:01', -6.184738, 106.840324),
(4, 'Cabang 4', 'jl. raya', 'jakarta', '4543534', 'aktif', '2025-08-17 10:43:15', '2025-08-25 03:06:02', -6.201451, 106.837749);

-- --------------------------------------------------------

--
-- Table structure for table `cuti`
--

CREATE TABLE `cuti` (
  `id_cuti` int(11) NOT NULL,
  `id_ptk` int(11) DEFAULT NULL,
  `tgl_cuti` date DEFAULT NULL,
  `tgl_akhircuti` date DEFAULT NULL,
  `jml_cuti` int(11) DEFAULT NULL,
  `sts_approve` int(11) DEFAULT NULL,
  `sts_approve_manajer` int(11) DEFAULT NULL,
  `id_user` int(11) DEFAULT NULL,
  `id_user_line` int(11) DEFAULT NULL,
  `alasan` longtext DEFAULT NULL,
  `tgl_entri` date DEFAULT NULL,
  `tgl_approve` datetime DEFAULT NULL,
  `tgl_approve_line` datetime DEFAULT NULL,
  `sts_approve_spv` int(11) DEFAULT NULL,
  `tgl_approve_spv` datetime DEFAULT NULL,
  `id_user_spv` int(11) DEFAULT NULL,
  `id_refcuti` int(11) DEFAULT NULL,
  `foto` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cuti`
--

INSERT INTO `cuti` (`id_cuti`, `id_ptk`, `tgl_cuti`, `tgl_akhircuti`, `jml_cuti`, `sts_approve`, `sts_approve_manajer`, `id_user`, `id_user_line`, `alasan`, `tgl_entri`, `tgl_approve`, `tgl_approve_line`, `sts_approve_spv`, `tgl_approve_spv`, `id_user_spv`, `id_refcuti`, `foto`) VALUES
(52, 2, '2024-10-18', '2024-10-21', 2, 1, 1, NULL, NULL, 'ok', '2024-10-14', NULL, NULL, 1, NULL, NULL, 1, ''),
(53, 1, '2024-12-27', '2024-12-30', 2, 1, NULL, NULL, NULL, 'Sakit', '2024-12-19', NULL, NULL, NULL, NULL, NULL, 1, ''),
(54, 345, '2025-05-03', '2025-05-03', 0, 1, NULL, NULL, NULL, 'Gabut', '2025-04-29', NULL, NULL, NULL, NULL, NULL, 1, ''),
(55, 1, '2025-04-29', '2025-04-29', 1, 1, NULL, NULL, NULL, 'gak enak badan', '2025-04-29', NULL, NULL, NULL, NULL, NULL, 3, ''),
(56, 353, '2025-06-18', '2025-06-20', 3, 2, NULL, 1, NULL, 'cuti urusan keluarga', '2025-06-22', '2025-06-22 17:40:54', NULL, NULL, NULL, NULL, 1, '1750588711_9fe0f175139be47f77d7.jpeg'),
(57, 353, '2025-07-29', '2025-07-29', 1, 2, NULL, 1, NULL, 'keluarga', '2025-07-27', '2025-07-27 07:58:03', NULL, NULL, NULL, NULL, 1, '1753577810_ce3a5de56fdad54b73ae.png');

-- --------------------------------------------------------

--
-- Table structure for table `gaji`
--

CREATE TABLE `gaji` (
  `id_gaji` int(11) NOT NULL,
  `id_ptk` int(11) NOT NULL,
  `id_kat_gaji` int(11) NOT NULL,
  `nominal` bigint(20) NOT NULL,
  `bln` int(11) NOT NULL,
  `thn` int(11) NOT NULL,
  `tgl_entri` date NOT NULL,
  `id_user` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gaji`
--

INSERT INTO `gaji` (`id_gaji`, `id_ptk`, `id_kat_gaji`, `nominal`, `bln`, `thn`, `tgl_entri`, `id_user`) VALUES
(203, 344, 6, 500000, 1, 2025, '2025-02-20', 1),
(204, 344, 6, 500000, 2, 2025, '2025-02-20', 1),
(205, 344, 4, 1500000, 2, 2025, '2025-02-27', 27),
(206, 344, 15, 400000, 2, 2025, '2025-02-27', 27),
(207, 344, 7, 100000, 2, 2025, '2025-02-27', 27),
(208, 344, 8, 150000, 2, 2025, '2025-02-27', 27),
(209, 344, 88, 2100000, 2, 2025, '2025-02-27', 27),
(210, 5, 4, 500000, 3, 2025, '2025-03-04', 27),
(211, 5, 15, 500000, 3, 2025, '2025-03-04', 27),
(212, 5, 7, 100000, 3, 2025, '2025-03-04', 27),
(213, 5, 8, 200000, 3, 2025, '2025-03-04', 27),
(214, 5, 88, 700000, 3, 2025, '2025-03-04', 27),
(215, 1, 4, 0, 3, 2025, '2025-03-05', 27),
(216, 1, 15, 500000, 3, 2025, '2025-03-05', 27),
(217, 1, 7, 200000, 3, 2025, '2025-03-05', 27),
(218, 1, 8, 100000, 3, 2025, '2025-03-05', 27),
(219, 1, 88, 600000, 3, 2025, '2025-03-05', 27),
(220, 344, 6, 500000, 3, 2025, '2025-03-06', 1),
(221, 1, 6, 400000, 3, 2025, '2025-03-06', 1);

-- --------------------------------------------------------

--
-- Table structure for table `gaji_approve`
--

CREATE TABLE `gaji_approve` (
  `id_approve` int(11) NOT NULL,
  `id_ptk` int(11) NOT NULL,
  `bln` int(11) NOT NULL,
  `thn` int(11) NOT NULL,
  `tgl_approve` date NOT NULL,
  `id_user` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gaji_approve`
--

INSERT INTO `gaji_approve` (`id_approve`, `id_ptk`, `bln`, `thn`, `tgl_approve`, `id_user`) VALUES
(114, 1, 3, 2025, '2025-03-27', 27),
(115, 3, 3, 2025, '2025-03-27', 27),
(116, 2, 3, 2025, '2025-03-27', 27),
(117, 4, 3, 2025, '2025-03-27', 27),
(118, 5, 3, 2025, '2025-03-27', 27),
(119, 6, 3, 2025, '2025-03-27', 27),
(120, 7, 3, 2025, '2025-03-27', 27),
(121, 342, 3, 2025, '2025-03-27', 27),
(122, 343, 3, 2025, '2025-03-27', 27),
(123, 344, 3, 2025, '2025-03-27', 27),
(124, 1, 4, 2025, '2025-04-14', 1),
(125, 3, 4, 2025, '2025-04-14', 1),
(126, 2, 4, 2025, '2025-04-14', 1),
(127, 4, 4, 2025, '2025-04-14', 1),
(128, 5, 4, 2025, '2025-04-14', 1),
(129, 6, 4, 2025, '2025-04-14', 1),
(130, 7, 4, 2025, '2025-04-14', 1),
(131, 342, 4, 2025, '2025-04-14', 1),
(132, 343, 4, 2025, '2025-04-14', 1),
(133, 344, 4, 2025, '2025-04-14', 1);

-- --------------------------------------------------------

--
-- Table structure for table `hasil_kpi_kualitatif`
--

CREATE TABLE `hasil_kpi_kualitatif` (
  `id_hasil` int(11) NOT NULL,
  `id_kpi` int(11) NOT NULL,
  `nilai` int(11) NOT NULL,
  `tgl_entri` date NOT NULL,
  `bln` int(11) NOT NULL,
  `thn` int(11) NOT NULL,
  `id_ptk` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hasil_kpi_kualitatif`
--

INSERT INTO `hasil_kpi_kualitatif` (`id_hasil`, `id_kpi`, `nilai`, `tgl_entri`, `bln`, `thn`, `id_ptk`) VALUES
(6, 1, 90, '2025-04-20', 4, 2025, 1),
(7, 2, 50, '2025-04-20', 4, 2025, 1),
(8, 4, 30, '2025-04-20', 4, 2025, 1),
(9, 1, 60, '2025-04-17', 4, 2025, 3),
(10, 2, 40, '2025-04-17', 4, 2025, 3),
(11, 4, 30, '2025-04-17', 4, 2025, 3),
(12, 1, 100, '2025-04-17', 4, 2025, 2),
(13, 2, 90, '2025-04-17', 4, 2025, 2),
(14, 4, 80, '2025-04-17', 4, 2025, 2),
(15, 1, 90, '2025-05-20', 5, 2025, 345),
(16, 2, 70, '2025-05-20', 5, 2025, 345),
(17, 4, 80, '2025-05-20', 5, 2025, 345);

-- --------------------------------------------------------

--
-- Table structure for table `hasil_kpi_kuantitatif`
--

CREATE TABLE `hasil_kpi_kuantitatif` (
  `id_hasil` int(11) NOT NULL,
  `id_ptk` int(11) NOT NULL,
  `id_kpi` int(11) NOT NULL,
  `isian` int(11) NOT NULL,
  `tgl_entri` date NOT NULL,
  `bln` int(11) NOT NULL,
  `thn` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hasil_kpi_kuantitatif`
--

INSERT INTO `hasil_kpi_kuantitatif` (`id_hasil`, `id_ptk`, `id_kpi`, `isian`, `tgl_entri`, `bln`, `thn`) VALUES
(14, 1, 1, 20, '2025-04-13', 4, '2025'),
(15, 1, 2, 14, '2025-04-13', 4, '2025'),
(16, 1, 3, 28, '2025-04-13', 4, '2025'),
(17, 1, 5, 90, '2025-04-13', 4, '2025'),
(18, 345, 1, 0, '2025-04-29', 4, '2025'),
(19, 345, 2, 0, '2025-04-29', 4, '2025'),
(20, 345, 3, 0, '2025-04-29', 4, '2025'),
(21, 345, 5, 0, '2025-04-29', 4, '2025'),
(22, 345, 6, 100, '2025-04-29', 4, '2025'),
(23, 345, 7, 0, '2025-04-29', 4, '2025'),
(24, 345, 1, 11, '2025-05-20', 5, '2025'),
(25, 345, 2, 4, '2025-05-20', 5, '2025'),
(26, 345, 3, 30, '2025-05-20', 5, '2025'),
(27, 345, 5, 10, '2025-05-20', 5, '2025'),
(28, 345, 6, 6, '2025-05-20', 5, '2025');

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_absen`
--

CREATE TABLE `jadwal_absen` (
  `id_jadwal` int(11) NOT NULL,
  `id_ptk` int(11) DEFAULT NULL,
  `tgl_jadwal` date DEFAULT NULL,
  `id_shift` int(11) DEFAULT NULL,
  `bulan` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jadwal_absen`
--

INSERT INTO `jadwal_absen` (`id_jadwal`, `id_ptk`, `tgl_jadwal`, `id_shift`, `bulan`) VALUES
(892, 342, '2024-10-01', 5, 10),
(893, 342, '2024-10-02', 5, 10),
(894, 342, '2024-10-03', 5, 10),
(895, 342, '2024-10-04', 5, 10),
(896, 342, '2024-10-05', 5, 10),
(897, 342, '2024-10-06', 99, 10),
(898, 342, '2024-10-07', 5, 10),
(899, 342, '2024-10-08', 5, 10),
(900, 342, '2024-10-09', 5, 10),
(901, 342, '2024-10-10', 5, 10),
(902, 342, '2024-10-11', 5, 10),
(903, 342, '2024-10-12', 5, 10),
(904, 342, '2024-10-13', 99, 10),
(905, 342, '2024-10-14', 5, 10),
(906, 342, '2024-10-15', 5, 10),
(907, 342, '2024-10-16', 5, 10),
(908, 342, '2024-10-17', 5, 10),
(909, 342, '2024-10-18', 5, 10),
(910, 342, '2024-10-19', 5, 10),
(911, 342, '2024-10-20', 99, 10),
(912, 342, '2024-10-21', 5, 10),
(913, 342, '2024-10-22', 5, 10),
(914, 342, '2024-10-23', 5, 10),
(915, 342, '2024-10-24', 5, 10),
(916, 342, '2024-10-25', 5, 10),
(917, 342, '2024-10-26', 5, 10),
(918, 342, '2024-10-27', 99, 10),
(919, 342, '2024-10-28', 5, 10),
(920, 342, '2024-10-29', 5, 10),
(921, 342, '2024-10-30', 5, 10),
(922, 342, '2024-10-31', 5, 10),
(923, 343, '2024-12-01', 5, 12),
(924, 343, '2024-12-02', 5, 12),
(925, 343, '2024-12-03', 5, 12),
(926, 343, '2024-12-04', 5, 12),
(927, 343, '2024-12-05', 5, 12),
(928, 343, '2024-12-06', 5, 12),
(929, 343, '2024-12-07', 5, 12),
(930, 343, '2024-12-08', 5, 12),
(931, 343, '2024-12-09', 5, 12),
(932, 343, '2024-12-10', 5, 12),
(933, 343, '2024-12-11', 5, 12),
(934, 343, '2024-12-12', 5, 12),
(935, 343, '2024-12-13', 5, 12),
(936, 343, '2024-12-14', 5, 12),
(937, 343, '2024-12-15', 5, 12),
(938, 343, '2024-12-16', 5, 12),
(939, 343, '2024-12-17', 5, 12),
(940, 343, '2024-12-18', 5, 12),
(941, 343, '2024-12-19', 5, 12),
(942, 343, '2024-12-20', 5, 12),
(943, 343, '2024-12-21', 5, 12),
(944, 343, '2024-12-22', 5, 12),
(945, 343, '2024-12-23', 5, 12),
(946, 343, '2024-12-24', 5, 12),
(947, 343, '2024-12-25', 5, 12),
(948, 343, '2024-12-26', 5, 12),
(949, 343, '2024-12-27', 5, 12),
(950, 343, '2024-12-28', 5, 12),
(951, 343, '2024-12-29', 5, 12),
(952, 343, '2024-12-30', 5, 12),
(953, 343, '2024-12-31', 5, 12),
(954, 346, '2025-04-01', 0, 4),
(955, 346, '2025-04-02', 0, 4),
(956, 346, '2025-04-03', 0, 4),
(957, 346, '2025-04-04', 0, 4),
(958, 346, '2025-04-05', 0, 4),
(959, 346, '2025-04-06', 0, 4),
(960, 346, '2025-04-07', 0, 4),
(961, 346, '2025-04-08', 0, 4),
(962, 346, '2025-04-09', 0, 4),
(963, 346, '2025-04-10', 0, 4),
(964, 346, '2025-04-11', 0, 4),
(965, 346, '2025-04-12', 0, 4),
(966, 346, '2025-04-13', 0, 4),
(967, 346, '2025-04-14', 0, 4),
(968, 346, '2025-04-15', 0, 4),
(969, 346, '2025-04-16', 0, 4),
(970, 346, '2025-04-17', 0, 4),
(971, 346, '2025-04-18', 0, 4),
(972, 346, '2025-04-19', 0, 4),
(973, 346, '2025-04-20', 0, 4),
(974, 346, '2025-04-21', 0, 4),
(975, 346, '2025-04-22', 0, 4),
(976, 346, '2025-04-23', 0, 4),
(977, 346, '2025-04-24', 0, 4),
(978, 346, '2025-04-25', 99, 4),
(979, 346, '2025-04-26', 99, 4),
(980, 346, '2025-04-27', 99, 4),
(981, 346, '2025-04-28', 8, 4),
(982, 346, '2025-04-29', 8, 4),
(983, 346, '2025-04-30', 8, 4),
(984, 346, '2025-05-01', 99, 5),
(985, 346, '2025-05-02', 99, 5),
(986, 346, '2025-05-03', 99, 5),
(987, 346, '2025-05-04', 8, 5),
(988, 346, '2025-05-05', 8, 5),
(989, 346, '2025-05-06', 8, 5),
(990, 346, '2025-05-07', 99, 5),
(991, 346, '2025-05-08', 99, 5),
(992, 346, '2025-05-09', 99, 5),
(993, 346, '2025-05-10', 8, 5),
(994, 346, '2025-05-11', 8, 5),
(995, 346, '2025-05-12', 8, 5),
(996, 346, '2025-05-13', 99, 5),
(997, 346, '2025-05-14', 99, 5),
(998, 346, '2025-05-15', 99, 5),
(999, 346, '2025-05-16', 8, 5),
(1000, 346, '2025-05-17', 8, 5),
(1001, 346, '2025-05-18', 8, 5),
(1002, 346, '2025-05-19', 99, 5),
(1003, 346, '2025-05-20', 99, 5),
(1004, 346, '2025-05-21', 99, 5),
(1005, 346, '2025-05-22', 8, 5),
(1006, 346, '2025-05-23', 8, 5),
(1007, 346, '2025-05-24', 8, 5),
(1008, 346, '2025-05-25', 99, 5),
(1009, 346, '2025-05-26', 99, 5),
(1010, 346, '2025-05-27', 99, 5),
(1011, 346, '2025-05-28', 8, 5),
(1012, 346, '2025-05-29', 8, 5),
(1013, 346, '2025-05-30', 8, 5),
(1014, 346, '2025-05-31', 99, 5),
(1015, 354, '2025-05-01', 8, 5),
(1016, 354, '2025-05-02', 8, 5),
(1017, 354, '2025-05-03', 8, 5),
(1018, 354, '2025-05-04', 99, 5),
(1019, 354, '2025-05-05', 99, 5),
(1020, 354, '2025-05-06', 99, 5),
(1021, 354, '2025-05-07', 8, 5),
(1022, 354, '2025-05-08', 8, 5),
(1023, 354, '2025-05-09', 8, 5),
(1024, 354, '2025-05-10', 99, 5),
(1025, 354, '2025-05-11', 99, 5),
(1026, 354, '2025-05-12', 99, 5),
(1027, 354, '2025-05-13', 8, 5),
(1028, 354, '2025-05-14', 8, 5),
(1029, 354, '2025-05-15', 8, 5),
(1030, 354, '2025-05-16', 99, 5),
(1031, 354, '2025-05-17', 99, 5),
(1032, 354, '2025-05-18', 99, 5),
(1033, 354, '2025-05-19', 8, 5),
(1034, 354, '2025-05-20', 8, 5),
(1035, 354, '2025-05-21', 8, 5),
(1036, 354, '2025-05-22', 99, 5),
(1037, 354, '2025-05-23', 99, 5),
(1038, 354, '2025-05-24', 99, 5),
(1039, 354, '2025-05-25', 8, 5),
(1040, 354, '2025-05-26', 8, 5),
(1041, 354, '2025-05-27', 8, 5),
(1042, 354, '2025-05-28', 99, 5),
(1043, 354, '2025-05-29', 99, 5),
(1044, 354, '2025-05-30', 99, 5),
(1045, 354, '2025-05-31', 8, 5),
(1046, 1, '2025-05-01', 0, 5),
(1047, 1, '2025-05-02', 0, 5),
(1048, 1, '2025-05-03', 0, 5),
(1049, 1, '2025-05-04', 99, 5),
(1050, 1, '2025-05-05', 5, 5),
(1051, 1, '2025-05-06', 5, 5),
(1052, 1, '2025-05-07', 11, 5),
(1053, 1, '2025-05-08', 11, 5),
(1054, 1, '2025-05-09', 99, 5),
(1055, 1, '2025-05-10', 99, 5),
(1056, 1, '2025-05-11', 5, 5),
(1057, 1, '2025-05-12', 5, 5),
(1058, 1, '2025-05-13', 11, 5),
(1059, 1, '2025-05-14', 11, 5),
(1060, 1, '2025-05-15', 99, 5),
(1061, 1, '2025-05-16', 99, 5),
(1062, 1, '2025-05-17', 5, 5),
(1063, 1, '2025-05-18', 5, 5),
(1064, 1, '2025-05-19', 11, 5),
(1065, 1, '2025-05-20', 11, 5),
(1066, 1, '2025-05-21', 99, 5),
(1067, 1, '2025-05-22', 99, 5),
(1068, 1, '2025-05-23', 5, 5),
(1069, 1, '2025-05-24', 5, 5),
(1070, 1, '2025-05-25', 11, 5),
(1071, 1, '2025-05-26', 11, 5),
(1072, 1, '2025-05-27', 99, 5),
(1073, 1, '2025-05-28', 99, 5),
(1074, 1, '2025-05-29', 5, 5),
(1075, 1, '2025-05-30', 5, 5),
(1076, 1, '2025-05-31', 11, 5),
(1077, 348, '2025-05-01', 0, 5),
(1078, 348, '2025-05-02', 0, 5),
(1079, 348, '2025-05-03', 11, 5),
(1080, 348, '2025-05-04', 11, 5),
(1081, 348, '2025-05-05', 99, 5),
(1082, 348, '2025-05-06', 99, 5),
(1083, 348, '2025-05-07', 5, 5),
(1084, 348, '2025-05-08', 5, 5),
(1085, 348, '2025-05-09', 11, 5),
(1086, 348, '2025-05-10', 11, 5),
(1087, 348, '2025-05-11', 99, 5),
(1088, 348, '2025-05-12', 99, 5),
(1089, 348, '2025-05-13', 5, 5),
(1090, 348, '2025-05-14', 5, 5),
(1091, 348, '2025-05-15', 11, 5),
(1092, 348, '2025-05-16', 11, 5),
(1093, 348, '2025-05-17', 99, 5),
(1094, 348, '2025-05-18', 99, 5),
(1095, 348, '2025-05-19', 5, 5),
(1096, 348, '2025-05-20', 5, 5),
(1097, 348, '2025-05-21', 11, 5),
(1098, 348, '2025-05-22', 11, 5),
(1099, 348, '2025-05-23', 99, 5),
(1100, 348, '2025-05-24', 99, 5),
(1101, 348, '2025-05-25', 5, 5),
(1102, 348, '2025-05-26', 5, 5),
(1103, 348, '2025-05-27', 11, 5),
(1104, 348, '2025-05-28', 11, 5),
(1105, 348, '2025-05-29', 99, 5),
(1106, 348, '2025-05-30', 99, 5),
(1107, 348, '2025-05-31', 9, 5),
(1108, 347, '2025-05-01', 0, 5),
(1109, 347, '2025-05-02', 0, 5),
(1110, 347, '2025-05-03', 5, 5),
(1111, 347, '2025-05-04', 5, 5),
(1112, 347, '2025-05-05', 11, 5),
(1113, 347, '2025-05-06', 11, 5),
(1114, 347, '2025-05-07', 99, 5),
(1115, 347, '2025-05-08', 99, 5),
(1116, 347, '2025-05-09', 5, 5),
(1117, 347, '2025-05-10', 5, 5),
(1118, 347, '2025-05-11', 11, 5),
(1119, 347, '2025-05-12', 11, 5),
(1120, 347, '2025-05-13', 99, 5),
(1121, 347, '2025-05-14', 99, 5),
(1122, 347, '2025-05-15', 5, 5),
(1123, 347, '2025-05-16', 5, 5),
(1124, 347, '2025-05-17', 11, 5),
(1125, 347, '2025-05-18', 11, 5),
(1126, 347, '2025-05-19', 99, 5),
(1127, 347, '2025-05-20', 99, 5),
(1128, 347, '2025-05-21', 5, 5),
(1129, 347, '2025-05-22', 5, 5),
(1130, 347, '2025-05-23', 11, 5),
(1131, 347, '2025-05-24', 11, 5),
(1132, 347, '2025-05-25', 99, 5),
(1133, 347, '2025-05-26', 99, 5),
(1134, 347, '2025-05-27', 5, 5),
(1135, 347, '2025-05-28', 5, 5),
(1136, 347, '2025-05-29', 11, 5),
(1137, 347, '2025-05-30', 11, 5),
(1138, 347, '2025-05-31', 99, 5);

-- --------------------------------------------------------

--
-- Table structure for table `kasbon`
--

CREATE TABLE `kasbon` (
  `id_kasbon` int(11) NOT NULL,
  `id_ptk` int(11) DEFAULT NULL,
  `nominal` bigint(20) DEFAULT NULL,
  `bulanan` bigint(20) DEFAULT NULL,
  `usulan_tenor` int(11) DEFAULT NULL,
  `tgl_kasbon` date DEFAULT NULL,
  `sts_kasbon` int(11) DEFAULT NULL,
  `sts_kasbon_line` int(11) DEFAULT NULL,
  `tgl_approve` datetime DEFAULT NULL,
  `tgl_approve_line` datetime DEFAULT NULL,
  `keterangan` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kasbon`
--

INSERT INTO `kasbon` (`id_kasbon`, `id_ptk`, `nominal`, `bulanan`, `usulan_tenor`, `tgl_kasbon`, `sts_kasbon`, `sts_kasbon_line`, `tgl_approve`, `tgl_approve_line`, `keterangan`) VALUES
(24, 1, 10000000, 1000000, 10, '2025-04-21', 1, NULL, NULL, NULL, 'untuk kesehatan');

-- --------------------------------------------------------

--
-- Table structure for table `kasbon_karyawan`
--

CREATE TABLE `kasbon_karyawan` (
  `id_kasbon_karyawan` int(11) NOT NULL,
  `id_ajuan_kasbon` int(11) DEFAULT NULL,
  `id_ptk` int(11) DEFAULT NULL,
  `nominal_kasbon` bigint(20) DEFAULT NULL,
  `tenor` int(11) DEFAULT NULL,
  `nominal_bulanan` bigint(20) DEFAULT NULL,
  `sts_bayarkasbon` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kegiatan`
--

CREATE TABLE `kegiatan` (
  `id` int(11) NOT NULL,
  `kode` varchar(20) NOT NULL,
  `projek` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `mulai` date DEFAULT NULL,
  `pelaksanaan` date DEFAULT NULL,
  `status` enum('Belum','Proses','Selesai') DEFAULT 'Belum',
  `pic` varchar(100) DEFAULT NULL,
  `rab` decimal(15,2) DEFAULT 0.00,
  `realisasi_rab` decimal(15,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kegiatan`
--

INSERT INTO `kegiatan` (`id`, `kode`, `projek`, `deskripsi`, `mulai`, `pelaksanaan`, `status`, `pic`, `rab`, `realisasi_rab`, `created_at`, `updated_at`) VALUES
(1, 'A1', 'Prokje', 'sadasf', '2025-08-27', '2025-08-29', 'Proses', 'andi', 4000000.00, 4000000.00, '2025-08-27 01:35:50', '2025-08-27 01:38:26');

-- --------------------------------------------------------

--
-- Table structure for table `kpi_kehadiran`
--

CREATE TABLE `kpi_kehadiran` (
  `id_kpi` int(11) NOT NULL,
  `nm_kpi` varchar(100) NOT NULL,
  `nilai` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kpi_kehadiran`
--

INSERT INTO `kpi_kehadiran` (`id_kpi`, `nm_kpi`, `nilai`) VALUES
(1, 'Hadir tepat waktu', 100),
(2, 'Terlambat', 70),
(3, 'Izin resmi', 50),
(4, 'Cuti', 0),
(5, 'Tidak hadir (Alpha)', 0),
(6, 'Sakit', 0);

-- --------------------------------------------------------

--
-- Table structure for table `kpi_kualitatif`
--

CREATE TABLE `kpi_kualitatif` (
  `id_kpi` int(11) NOT NULL,
  `nm_kpi` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kpi_kualitatif`
--

INSERT INTO `kpi_kualitatif` (`id_kpi`, `nm_kpi`) VALUES
(1, 'Etika dan sikap kerja'),
(2, 'Kualitas komunikasi dengan pasien'),
(4, 'Kerapian dokumentasi');

-- --------------------------------------------------------

--
-- Table structure for table `kpi_kuantitatif`
--

CREATE TABLE `kpi_kuantitatif` (
  `id_kpi` int(11) NOT NULL,
  `nm_kpi` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kpi_kuantitatif`
--

INSERT INTO `kpi_kuantitatif` (`id_kpi`, `nm_kpi`) VALUES
(1, 'Jumlah Pasien Dilayani Per Hari'),
(2, 'Waktu rata-rata Menangani Pasien (menit)'),
(3, 'Jumlah tindakan Medis Terselesaikan (perminggu)'),
(5, 'Kepatuhan Isi Rekam Medis'),
(6, 'jumlah kapitasi bpjs ');

-- --------------------------------------------------------

--
-- Table structure for table `libur`
--

CREATE TABLE `libur` (
  `id_libur` int(11) NOT NULL,
  `id_ptk` int(11) NOT NULL,
  `Senin` int(11) DEFAULT NULL,
  `Selasa` int(11) DEFAULT NULL,
  `Rabu` int(11) DEFAULT NULL,
  `Kamis` int(11) DEFAULT NULL,
  `Jumat` int(11) DEFAULT NULL,
  `Sabtu` int(11) DEFAULT NULL,
  `Minggu` int(11) DEFAULT NULL,
  `tgl_entri` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `libur`
--

INSERT INTO `libur` (`id_libur`, `id_ptk`, `Senin`, `Selasa`, `Rabu`, `Kamis`, `Jumat`, `Sabtu`, `Minggu`, `tgl_entri`) VALUES
(1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-10-11'),
(3, 4, 1, NULL, NULL, NULL, NULL, 1, 1, '2023-10-11'),
(4, 5, NULL, NULL, 1, NULL, NULL, 1, 1, '2023-10-11'),
(5, 2, 1, NULL, NULL, NULL, 1, 1, 1, '2023-10-11'),
(7, 345, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2025-04-29'),
(8, 356, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2025-05-19');

-- --------------------------------------------------------

--
-- Table structure for table `libur_besar`
--

CREATE TABLE `libur_besar` (
  `id_liburbesar` int(11) NOT NULL,
  `keterangan` varchar(100) DEFAULT NULL,
  `tgl_libur` date DEFAULT NULL,
  `sts_libur` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `libur_pengganti`
--

CREATE TABLE `libur_pengganti` (
  `id_pengganti` int(11) NOT NULL,
  `id_ptk` int(11) DEFAULT NULL,
  `jml_hari` int(11) DEFAULT NULL,
  `tgl_pengganti` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `libur_pengganti`
--

INSERT INTO `libur_pengganti` (`id_pengganti`, `id_ptk`, `jml_hari`, `tgl_pengganti`) VALUES
(1, 4, 1, '2024-08-04'),
(2, 1, 1, '2024-08-23'),
(3, 342, 1, '2024-12-02');

-- --------------------------------------------------------

--
-- Table structure for table `master_gaji`
--

CREATE TABLE `master_gaji` (
  `id_master_gaji` int(11) NOT NULL,
  `id_ptk` int(11) NOT NULL,
  `gaji_pokok` varchar(100) NOT NULL,
  `jabatan` varchar(100) NOT NULL,
  `kinerja` varchar(100) NOT NULL,
  `tahun` int(11) NOT NULL,
  `transport` bigint(20) NOT NULL,
  `komunikasi` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `master_gaji`
--

INSERT INTO `master_gaji` (`id_master_gaji`, `id_ptk`, `gaji_pokok`, `jabatan`, `kinerja`, `tahun`, `transport`, `komunikasi`) VALUES
(2, 5, '5000000', '2000000', '100000', 2025, 75000, 0),
(3, 1, '6000000', '3000000', '2000000', 2025, 60000, 1000000),
(4, 344, '5000000', '2000000', '1000000', 2025, 100000, 0),
(5, 3, '7000000', '3000000', '2000000', 2025, 60000, 0),
(6, 342, '6000000', '2000000', '1000000', 2025, 50000, 0),
(7, 6, '5000000', '2000000', '1000000', 2025, 100000, 500000),
(8, 4, '5000000', '2000000', '1000000', 2025, 50000, 400000),
(9, 2, '10000000', '2000000', '3000000', 2025, 90000, 50000);

-- --------------------------------------------------------

--
-- Table structure for table `potong_uangmakan`
--

CREATE TABLE `potong_uangmakan` (
  `id_potong` int(11) NOT NULL,
  `jam1` time NOT NULL,
  `jam2` time NOT NULL,
  `nominal` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `potong_uangmakan`
--

INSERT INTO `potong_uangmakan` (`id_potong`, `jam1`, `jam2`, `nominal`) VALUES
(1, '08:15:00', '09:00:00', 15000),
(2, '09:00:00', '11:00:00', 20000);

-- --------------------------------------------------------

--
-- Table structure for table `r_cuti`
--

CREATE TABLE `r_cuti` (
  `id_refcuti` int(11) NOT NULL,
  `nm_cuti` varchar(100) DEFAULT NULL,
  `status` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `r_cuti`
--

INSERT INTO `r_cuti` (`id_refcuti`, `nm_cuti`, `status`) VALUES
(1, 'Tahunan', 2),
(2, 'Melahirkan', 2),
(3, 'Sakit', 1),
(4, 'Karena Istri Melahirkan', 1);

-- --------------------------------------------------------

--
-- Table structure for table `r_divisi`
--

CREATE TABLE `r_divisi` (
  `id_divisi` int(11) NOT NULL,
  `nm_divisi` varchar(100) NOT NULL,
  `sts_spv` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `r_divisi`
--

INSERT INTO `r_divisi` (`id_divisi`, `nm_divisi`, `sts_spv`) VALUES
(1, 'HRD', 1),
(3, 'Finance', 1),
(4, 'ADMEN', 0),
(5, 'MARKETING', 0),
(6, 'BIDAN', 0),
(7, 'FARMASI', 0),
(8, 'BIDAN UTAMA', 0),
(9, 'BIDAN UTAMA 2', 0),
(10, 'PIMPINAN', 0),
(11, 'DOKTER', 0);

-- --------------------------------------------------------

--
-- Table structure for table `r_hari`
--

CREATE TABLE `r_hari` (
  `id_hari` int(11) NOT NULL,
  `nm_hari` varchar(20) NOT NULL,
  `sts_hari` int(11) NOT NULL,
  `jammasuk` time DEFAULT NULL,
  `jampulang` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `r_hari`
--

INSERT INTO `r_hari` (`id_hari`, `nm_hari`, `sts_hari`, `jammasuk`, `jampulang`) VALUES
(1, 'Senin', 1, '08:01:00', '16:00:00'),
(2, 'Selasa', 1, '08:01:00', '16:00:00'),
(3, 'Rabu', 1, '08:01:00', '16:00:00'),
(4, 'Kamis', 1, '08:01:00', '16:00:00'),
(5, 'Jumat', 1, '08:01:00', '16:00:00'),
(6, 'Sabtu', 1, '08:01:00', '16:00:00'),
(7, 'Minggu', 2, '07:00:00', '15:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `r_jenis_ptk`
--

CREATE TABLE `r_jenis_ptk` (
  `id_jenis_ptk` tinyint(4) NOT NULL,
  `nama_jenis_ptk` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;

--
-- Dumping data for table `r_jenis_ptk`
--

INSERT INTO `r_jenis_ptk` (`id_jenis_ptk`, `nama_jenis_ptk`) VALUES
(1, 'MANAJERIAL'),
(2, 'Karyawan');

-- --------------------------------------------------------

--
-- Table structure for table `r_kat_gaji`
--

CREATE TABLE `r_kat_gaji` (
  `id_kat_gaji` int(11) NOT NULL,
  `nm_kat_gaji` varchar(100) NOT NULL,
  `id_jenis_ptk` int(11) DEFAULT NULL,
  `sts_kat_gaji` int(11) NOT NULL,
  `jns_gaji` int(11) DEFAULT NULL,
  `sts_normal` int(11) NOT NULL,
  `prosentase` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `r_kat_gaji`
--

INSERT INTO `r_kat_gaji` (`id_kat_gaji`, `nm_kat_gaji`, `id_jenis_ptk`, `sts_kat_gaji`, `jns_gaji`, `sts_normal`, `prosentase`) VALUES
(4, 'Struktural', NULL, 1, 1, 1, '0'),
(6, 'Kasbon', NULL, 1, 2, 0, '0'),
(7, 'Pajak', NULL, 1, 2, 1, '0'),
(8, 'Infaq', NULL, 1, 2, 1, '0'),
(11, 'Tunjangan Premi JKK BPJS Ketenagakerjaan', NULL, 1, 1, 2, '0.24'),
(12, 'Tunjangan Premi JKM BPJS Ketenagakerjaan', NULL, 1, 1, 2, '0.3'),
(13, 'Premi JKK BPJS Ketenagakerjaan', NULL, 1, 2, 2, '0.24'),
(14, 'Premi JKM BPJS Ketenagakerjaan', NULL, 1, 2, 2, '0.3'),
(15, 'Lembur', NULL, 1, 1, 1, '0');

-- --------------------------------------------------------

--
-- Table structure for table `r_shift`
--

CREATE TABLE `r_shift` (
  `id_shift` int(11) NOT NULL,
  `nm_shift` varchar(20) NOT NULL,
  `jam_masuk` time NOT NULL,
  `jam_pulang` time NOT NULL,
  `jenis_shift` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `r_shift`
--

INSERT INTO `r_shift` (`id_shift`, `nm_shift`, `jam_masuk`, `jam_pulang`, `jenis_shift`) VALUES
(1, 'Manajerial', '08:00:00', '16:00:00', 1),
(5, 'bidan pagi', '08:00:00', '20:00:00', 1),
(6, 'bidan utama 2', '08:00:00', '14:30:00', 1),
(7, 'bidan utama 1', '16:00:00', '20:00:00', 1),
(8, 'farmasi', '10:00:00', '20:00:00', 1),
(9, 'Dokter pagi', '08:00:00', '12:00:00', 1),
(10, 'dokter sore', '16:00:00', '20:00:00', 1),
(11, 'bidan malam', '20:00:00', '08:00:00', 1),
(12, 'Marketing', '08:00:00', '20:00:00', 1);

-- --------------------------------------------------------

--
-- Table structure for table `r_tapel`
--

CREATE TABLE `r_tapel` (
  `id_tapel` int(11) NOT NULL,
  `nm_tapel` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `r_tapel`
--

INSERT INTO `r_tapel` (`id_tapel`, `nm_tapel`) VALUES
(1, '2023/2024'),
(2, '2024/2025');

-- --------------------------------------------------------

--
-- Table structure for table `skala`
--

CREATE TABLE `skala` (
  `id_skala` int(11) NOT NULL,
  `id_kpi` int(11) NOT NULL,
  `range1` int(11) NOT NULL,
  `range2` int(11) NOT NULL,
  `nilai` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `skala`
--

INSERT INTO `skala` (`id_skala`, `id_kpi`, `range1`, `range2`, `nilai`) VALUES
(1, 1, 0, 12, 60),
(2, 1, 13, 14, 70),
(3, 1, 15, 17, 80),
(4, 1, 18, 19, 90),
(5, 1, 20, 100, 100),
(6, 2, 16, 100, 60),
(7, 2, 14, 15, 70),
(8, 2, 12, 13, 80),
(9, 2, 10, 11, 90),
(10, 2, 0, 9, 100),
(11, 3, 0, 15, 60),
(12, 3, 16, 19, 70),
(13, 3, 20, 24, 80),
(14, 3, 25, 29, 90),
(15, 3, 30, 100, 100),
(16, 5, 0, 85, 60),
(17, 5, 86, 89, 70),
(18, 5, 90, 94, 80),
(19, 5, 95, 99, 90),
(20, 5, 100, 100, 100),
(21, 6, 50, 100, 100);

-- --------------------------------------------------------

--
-- Table structure for table `sop`
--

CREATE TABLE `sop` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `kategori_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sop`
--

INSERT INTO `sop` (`id`, `judul`, `deskripsi`, `file_path`, `created_by`, `created_at`, `updated_at`, `kategori_id`) VALUES
(1, 'judul 1', 'desk 1', '1756284206_8e3b75b91b75537375ce.pdf', 0, '2025-08-27 08:11:18', '2025-08-27 08:43:26', 1),
(2, 'judul 2', 'desk 2', '1756284220_46277c52970ab7bf65df.docx', 0, '2025-08-27 08:11:34', '2025-08-27 08:43:40', 2);

-- --------------------------------------------------------

--
-- Table structure for table `sop_kategori`
--

CREATE TABLE `sop_kategori` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sop_kategori`
--

INSERT INTO `sop_kategori` (`id`, `nama_kategori`) VALUES
(1, 'Kat 1'),
(2, 'Kat 2');

-- --------------------------------------------------------

--
-- Table structure for table `tweb_pegawai_absen`
--

CREATE TABLE `tweb_pegawai_absen` (
  `NO_INDUK` varchar(30) NOT NULL,
  `ID_PEGAWAI` varchar(40) DEFAULT NULL,
  `TANGGAL_ABSEN` date NOT NULL,
  `TGL_ABSEN` date DEFAULT NULL,
  `STATUS` varchar(1) NOT NULL,
  `STATUS2` char(1) DEFAULT NULL,
  `KETERANGAN` varchar(50) DEFAULT NULL,
  `POIN` varchar(50) DEFAULT NULL,
  `JAM_MASUK_SETTING` varchar(50) DEFAULT NULL,
  `JAM_PULANG_SETTING` varchar(50) DEFAULT NULL,
  `STS` char(1) DEFAULT NULL,
  `TAHUN` varchar(10) DEFAULT NULL,
  `TANGGAL_AKSES` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tweb_pegawai_absen`
--

INSERT INTO `tweb_pegawai_absen` (`NO_INDUK`, `ID_PEGAWAI`, `TANGGAL_ABSEN`, `TGL_ABSEN`, `STATUS`, `STATUS2`, `KETERANGAN`, `POIN`, `JAM_MASUK_SETTING`, `JAM_PULANG_SETTING`, `STS`, `TAHUN`, `TANGGAL_AKSES`) VALUES
('601', '1', '2024-09-19', NULL, '2', NULL, 'Flu', NULL, NULL, NULL, NULL, NULL, '2024-12-19 00:37:07'),
('602', '2', '2024-05-22', NULL, '3', NULL, 'Urusan kantor', NULL, NULL, NULL, NULL, NULL, '2024-05-21 02:13:08'),
('603', '3', '2024-08-23', NULL, '2', NULL, 'Sakit Flu', NULL, NULL, NULL, NULL, NULL, '2024-08-22 20:54:17'),
('604', '4', '2024-07-25', NULL, '2', NULL, 'Flu', NULL, NULL, NULL, NULL, NULL, '2024-07-27 01:26:13'),
('606', '6', '2025-03-19', NULL, '3', NULL, 'Izin pergi', NULL, NULL, NULL, NULL, NULL, '2025-03-19 03:29:59');

-- --------------------------------------------------------

--
-- Table structure for table `tweb_pegawai_hadir`
--

CREATE TABLE `tweb_pegawai_hadir` (
  `NO_INDUK` varchar(40) NOT NULL,
  `ID_PEGAWAI` varchar(100) NOT NULL,
  `TANGGAL` date NOT NULL,
  `JAM` time NOT NULL,
  `STATUS` char(2) NOT NULL COMMENT '1:Hadir 2:Tidak Hadir',
  `STS` char(1) DEFAULT NULL,
  `NO_MESIN` varchar(50) DEFAULT NULL,
  `LON` varchar(150) DEFAULT NULL,
  `LAT` varchar(150) DEFAULT NULL,
  `JAM_SETTING` varchar(150) DEFAULT NULL,
  `KETERANGAN` text DEFAULT NULL,
  `KETERANGAN2` text DEFAULT NULL,
  `FILENAME` text DEFAULT NULL,
  `SUHU` decimal(10,1) DEFAULT NULL,
  `id_shift` int(11) DEFAULT NULL,
  `sts_validasi` int(11) DEFAULT NULL,
  `sts_nonlibur` int(11) DEFAULT NULL,
  `foto` longtext DEFAULT NULL,
  `longtitude` longtext DEFAULT NULL,
  `alasan_pulang` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tweb_pegawai_hadir`
--

INSERT INTO `tweb_pegawai_hadir` (`NO_INDUK`, `ID_PEGAWAI`, `TANGGAL`, `JAM`, `STATUS`, `STS`, `NO_MESIN`, `LON`, `LAT`, `JAM_SETTING`, `KETERANGAN`, `KETERANGAN2`, `FILENAME`, `SUHU`, `id_shift`, `sts_validasi`, `sts_nonlibur`, `foto`, `longtitude`, `alasan_pulang`) VALUES
('5454', '353', '2025-08-19', '13:39:18', '0', NULL, NULL, '112.81556', '-7.35543', NULL, NULL, NULL, 'selfie_353_20250819_133918.png', NULL, NULL, NULL, NULL, 'selfie_353_20250819_133918.png', '-7.35543,112.81556', NULL),
('5454', '353', '2025-08-19', '13:39:44', '1', NULL, NULL, '112.81565', '-7.35547', NULL, NULL, NULL, 'selfie_353_20250819_133944.png', NULL, NULL, NULL, NULL, 'selfie_353_20250819_133944.png', '-7.35547,112.81565', NULL),
('5454', '353', '2025-08-25', '13:23:14', '0', NULL, NULL, '112.81550', '-7.35557', NULL, NULL, NULL, 'selfie_353_20250825_132314.png', NULL, NULL, NULL, NULL, 'selfie_353_20250825_132314.png', '-7.35557,112.81550', NULL),
('5454', '353', '2025-08-25', '13:23:21', '1', NULL, NULL, '112.81560', '-7.35544', NULL, NULL, NULL, 'selfie_353_20250825_132321.png', NULL, NULL, NULL, NULL, 'selfie_353_20250825_132321.png', '-7.35544,112.81560', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `t_anggota_shift`
--

CREATE TABLE `t_anggota_shift` (
  `id_anggota_shift` int(11) NOT NULL,
  `id_ptk` int(11) NOT NULL,
  `id_shift` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `t_anggota_shift`
--

INSERT INTO `t_anggota_shift` (`id_anggota_shift`, `id_ptk`, `id_shift`) VALUES
(22, 2, 1),
(25, 5, 1),
(27, 7, 1),
(28, 3, 1),
(29, 4, 1),
(30, 6, 1),
(32, 10, 1),
(362, 32, 1),
(692, 73, 5),
(1026, 343, 5),
(1029, 345, 1),
(1033, 349, 1),
(1034, 352, 9),
(1043, 350, 12),
(1044, 351, 7),
(1049, 353, 6),
(1055, 355, 10),
(1056, 356, 1),
(1065, 354, 1);

-- --------------------------------------------------------

--
-- Table structure for table `t_lembur`
--

CREATE TABLE `t_lembur` (
  `id_lembur` int(11) NOT NULL,
  `id_ptk` int(11) NOT NULL,
  `tgl_lembur` date NOT NULL,
  `tgl_approve` date NOT NULL,
  `id_user` int(11) NOT NULL,
  `keterangan` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `t_point`
--

CREATE TABLE `t_point` (
  `id_point` int(11) NOT NULL,
  `id_ptk` int(11) NOT NULL,
  `tgl_point` date NOT NULL,
  `nilai` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `t_point`
--

INSERT INTO `t_point` (`id_point`, `id_ptk`, `tgl_point`, `nilai`) VALUES
(1, 1, '2023-09-13', 10),
(2, 1, '2023-10-14', 5),
(4, 2, '2023-10-13', 5),
(5, 2, '2023-09-14', 5),
(46, 1, '2023-09-21', 10),
(47, 3, '2023-09-21', 10),
(48, 6, '2023-10-05', 5),
(53, 5, '2023-10-13', 10),
(54, 6, '2023-10-13', 10);

-- --------------------------------------------------------

--
-- Table structure for table `t_ptk`
--

CREATE TABLE `t_ptk` (
  `id_ptk` int(11) NOT NULL,
  `nip` varchar(50) NOT NULL,
  `nik` varchar(18) DEFAULT NULL,
  `nuptk` varchar(18) DEFAULT NULL,
  `nama_ptk` varchar(60) NOT NULL,
  `nama_panggilan` varchar(60) NOT NULL,
  `id_jenis_ptk` int(11) DEFAULT NULL,
  `id_divisi` int(11) DEFAULT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `status_ptk` int(11) DEFAULT NULL,
  `kode_tahun_ajaran` varchar(50) DEFAULT NULL,
  `kd_jenis_kelamin` enum('1','2') NOT NULL,
  `alamat` text NOT NULL,
  `nomor_rfid` varchar(50) DEFAULT NULL,
  `nomor_absensi` varchar(50) DEFAULT NULL,
  `token_chat` text DEFAULT NULL,
  `urut` varchar(50) DEFAULT NULL,
  `nominal` int(11) DEFAULT NULL,
  `photo` varchar(150) DEFAULT NULL,
  `password` varchar(300) NOT NULL,
  `KETERANGAN_ABSEN` text DEFAULT NULL,
  `status_absensi` enum('0','1') NOT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tgl_lahir` date DEFAULT NULL,
  `tgl_join` date DEFAULT NULL,
  `batas_cuti` int(11) DEFAULT NULL,
  `no_bpjs_ketenagakerjaan` varchar(100) DEFAULT NULL,
  `no_bpjs_kesehatan` varchar(100) DEFAULT NULL,
  `alamat_domisili` varchar(200) DEFAULT NULL,
  `no_emergency` varchar(100) DEFAULT NULL,
  `ket_emergency` varchar(100) DEFAULT NULL,
  `gol_darah` varchar(5) DEFAULT NULL,
  `id_cabang` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;

--
-- Dumping data for table `t_ptk`
--

INSERT INTO `t_ptk` (`id_ptk`, `nip`, `nik`, `nuptk`, `nama_ptk`, `nama_panggilan`, `id_jenis_ptk`, `id_divisi`, `no_hp`, `email`, `status_ptk`, `kode_tahun_ajaran`, `kd_jenis_kelamin`, `alamat`, `nomor_rfid`, `nomor_absensi`, `token_chat`, `urut`, `nominal`, `photo`, `password`, `KETERANGAN_ABSEN`, `status_absensi`, `tempat_lahir`, `tgl_lahir`, `tgl_join`, `batas_cuti`, `no_bpjs_ketenagakerjaan`, `no_bpjs_kesehatan`, `alamat_domisili`, `no_emergency`, `ket_emergency`, `gol_darah`, `id_cabang`) VALUES
(1, '1414', '241212412', NULL, 'NABILA BERLIANA', 'NABILA', 2, 6, '082142986420', NULL, 1, NULL, '2', 'jl. dsada', NULL, '601', NULL, NULL, NULL, '1746293745_322c6c63e10afc7b6de9.jpeg', '$2y$10$pAx.HSLMSBT8E.zlvQcJvOHqR0/hdcDBAUsXCT0o5hY3WPK.z3Cb2', NULL, '0', 'BANDUNG', '2002-07-14', '2023-02-15', 12, '00000000000000', '00000000000000', 'jl. sdasd', NULL, NULL, '2', 2),
(345, '12345', '3423523', NULL, 'Helmi Cokro', 'AHT', 1, 4, '000', NULL, 1, NULL, '1', 'jl. dsada', NULL, NULL, NULL, NULL, NULL, '1747712038_772dfeffd8dc8c11ff87.png', '$2y$10$BXv1Zav2F3Kjt2eEII4SdOEHByvA6Shb/Z7Q1pFMLUxajHvKbgFeW', NULL, '0', 'TAsik', '2000-08-23', '2022-01-01', 12, '0000', '0000', 'jl. sdasd', NULL, NULL, '2', 1),
(346, '4567', '543534523', NULL, 'Fitri handayani', 'fitri', 2, 7, '082142986420', NULL, 1, NULL, '2', 'jl. dsada', NULL, NULL, NULL, NULL, NULL, '1745916512_5ade4ceb31a4004dd1d7.jpg', '$2y$10$1tnAUJ92Sll1deq/n1gUueCtqVzxktnL6cRV5XoHEtZwxxOeKDEcW', NULL, '0', 'BANDUNG', '2001-11-10', '2022-07-12', 12, '123456', '78930', 'jl. sdasd', NULL, NULL, '1', 2),
(347, '3456', '34352352', NULL, 'Pitaloka salsabila', 'pita', 2, 6, '082142986420', NULL, 1, NULL, '2', 'jl. dsada', NULL, NULL, NULL, NULL, NULL, '1746181932_00e500b3f4f8ed38b52d.jpeg', '$2y$10$Ehekph1Jk6ld.xNmaPyszus./k2uBqpntrEOVBWyuf/MInKxvehDC', NULL, '0', 'BANDUNG', '2000-03-30', '2024-02-01', 12, '00000', '00000', 'jl. sdasd', NULL, NULL, '1', 2),
(348, '6789', '7657363', NULL, 'Gina Umul mutiah', 'gina', 2, 6, '082142986420', NULL, 1, NULL, '2', 'jl. dsada', NULL, NULL, NULL, NULL, NULL, '1746182190_4e8759d9b137c06304d9.jpeg', '$2y$10$lEiLAtWKAFIUysoLqCQOTu.6NI6hFrBrd6qjPhuh.2AsC6NwwXIYK', NULL, '0', 'garut', '2004-02-20', '2025-02-01', 12, '00000', '000000', 'jl. sdasd', NULL, NULL, '2', 1),
(349, '2345', '5845524', NULL, 'Muhammad Rizky', 'iki', 1, 5, '082142986420', NULL, 1, NULL, '1', 'jl. dsada', NULL, NULL, NULL, NULL, NULL, '1746182406_cf11c7bca05f8740d6ac.jpeg', '$2y$10$RGKnZ3UBgaJsn7foDLbiGup2A20YuhhZHKr/MJI/YkfbEi8kmuymy', NULL, '0', 'Medan', '2001-08-13', '2022-02-01', 12, '000000', '000000', 'jl. sdasd', NULL, NULL, '4', 3),
(350, '45678', '57235273', NULL, 'Iges Debi Yani', 'iges', 2, 5, '082142986420', NULL, 1, NULL, '2', 'jl. dsada', NULL, NULL, NULL, NULL, NULL, '1746182638_2e0029f81d853488126f.jpeg', '$2y$10$5JBW9GJKAFJFQ8P3IxoBYu0jcuUzyZva6sOU1AvoMZcQukpxOqoxm', NULL, '0', 'Majalengka', '2005-04-13', '2023-02-01', 12, '000000', '0003333154195', 'jl. sdasd', NULL, NULL, '4', 3),
(351, '7979', '75344352', NULL, 'Dewi siti sodja', 'dewi', 2, 8, '082142986420', NULL, 1, NULL, '2', 'jl. dsada', NULL, NULL, NULL, NULL, NULL, '1746287286_25e7cf22fb4439bac37a.jpeg', '$2y$10$8SjnsYLMwwu2wsRRikHezO.jsC7TqJMFa1evepvZhUzFaNWSlrBwS', NULL, '0', 'BANDUNG', '1973-09-01', '2021-01-01', 12, '000', '0000053465342', 'jl. sdasd', NULL, NULL, '1', 2),
(353, '5454', '745754', NULL, 'Chintia Selfiana', 'chin', 2, 9, '082142986420', NULL, 1, NULL, '2', 'jl. dsada', NULL, NULL, NULL, NULL, NULL, '1756103130_c0657ba358d9065597c7.png', '$2y$10$5GwFIN2sMgf78WVphC7HxO2zseRb4jTcExWNerNRGzsrU6Y8.G8oe', NULL, '0', 'BANDUNG', '1992-04-17', '2023-02-01', 12, '00', '0001106074326', 'jl. sdasd', NULL, NULL, '4', 2);

-- --------------------------------------------------------

--
-- Table structure for table `t_setting_aplikasi`
--

CREATE TABLE `t_setting_aplikasi` (
  `id_setting` int(11) NOT NULL,
  `nm_aplikasi` varchar(50) NOT NULL,
  `jam_lembur` int(11) DEFAULT NULL,
  `jml_cuti` int(11) DEFAULT NULL,
  `latitude` varchar(100) DEFAULT NULL,
  `longtitude` varchar(100) DEFAULT NULL,
  `logo` longtext DEFAULT NULL,
  `radius` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `t_setting_aplikasi`
--

INSERT INTO `t_setting_aplikasi` (`id_setting`, `nm_aplikasi`, `jam_lembur`, `jml_cuti`, `latitude`, `longtitude`, `logo`, `radius`) VALUES
(1, 'HRIS NUSAQU', 1, 0, NULL, NULL, '1756090640_30299a116581e56f046e.png', '0.10');

-- --------------------------------------------------------

--
-- Table structure for table `t_total_point`
--

CREATE TABLE `t_total_point` (
  `id_total_point` int(11) NOT NULL,
  `id_ptk` int(11) NOT NULL,
  `bln` int(11) NOT NULL,
  `thn` int(11) NOT NULL,
  `jml_point` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `t_total_point`
--

INSERT INTO `t_total_point` (`id_total_point`, `id_ptk`, `bln`, `thn`, `jml_point`) VALUES
(2, 5, 10, 2023, 20),
(3, 6, 10, 2023, 10);

-- --------------------------------------------------------

--
-- Table structure for table `t_user`
--

CREATE TABLE `t_user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(300) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `level` int(11) NOT NULL,
  `foto` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `t_user`
--

INSERT INTO `t_user` (`id_user`, `username`, `password`, `nama`, `level`, `foto`) VALUES
(1, 'admin', '$2y$10$hfj7MyYeNZtjE0fcc3hFnuC12TxHxnuF5JJiJdlQXbIXwJNlDEmsa', 'hrdklinikpratamacintabunda', 1, '1705974609_c8dee4e5d28cffe90094.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ajuan_ijin`
--
ALTER TABLE `ajuan_ijin`
  ADD PRIMARY KEY (`id_ajuan`);

--
-- Indexes for table `ajuan_ijin_terlambat`
--
ALTER TABLE `ajuan_ijin_terlambat`
  ADD PRIMARY KEY (`id_ajuan`);

--
-- Indexes for table `ajuan_lembur`
--
ALTER TABLE `ajuan_lembur`
  ADD PRIMARY KEY (`id_ajuan`);

--
-- Indexes for table `ajuan_libur_pengganti`
--
ALTER TABLE `ajuan_libur_pengganti`
  ADD PRIMARY KEY (`id_libur`);

--
-- Indexes for table `bayar_kasbon`
--
ALTER TABLE `bayar_kasbon`
  ADD PRIMARY KEY (`id_bayar_kasbon`);

--
-- Indexes for table `cabang`
--
ALTER TABLE `cabang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cuti`
--
ALTER TABLE `cuti`
  ADD PRIMARY KEY (`id_cuti`);

--
-- Indexes for table `gaji`
--
ALTER TABLE `gaji`
  ADD PRIMARY KEY (`id_gaji`),
  ADD UNIQUE KEY `id_ptk` (`id_ptk`,`id_kat_gaji`,`bln`,`thn`);

--
-- Indexes for table `gaji_approve`
--
ALTER TABLE `gaji_approve`
  ADD PRIMARY KEY (`id_approve`),
  ADD UNIQUE KEY `id_ptk` (`id_ptk`,`bln`,`thn`);

--
-- Indexes for table `hasil_kpi_kualitatif`
--
ALTER TABLE `hasil_kpi_kualitatif`
  ADD PRIMARY KEY (`id_hasil`);

--
-- Indexes for table `hasil_kpi_kuantitatif`
--
ALTER TABLE `hasil_kpi_kuantitatif`
  ADD PRIMARY KEY (`id_hasil`),
  ADD UNIQUE KEY `id_ptk` (`id_ptk`,`id_kpi`,`bln`,`thn`);

--
-- Indexes for table `jadwal_absen`
--
ALTER TABLE `jadwal_absen`
  ADD PRIMARY KEY (`id_jadwal`),
  ADD UNIQUE KEY `id_ptk` (`id_ptk`,`tgl_jadwal`);

--
-- Indexes for table `kasbon`
--
ALTER TABLE `kasbon`
  ADD PRIMARY KEY (`id_kasbon`);

--
-- Indexes for table `kasbon_karyawan`
--
ALTER TABLE `kasbon_karyawan`
  ADD PRIMARY KEY (`id_kasbon_karyawan`);

--
-- Indexes for table `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode` (`kode`);

--
-- Indexes for table `kpi_kehadiran`
--
ALTER TABLE `kpi_kehadiran`
  ADD PRIMARY KEY (`id_kpi`);

--
-- Indexes for table `kpi_kualitatif`
--
ALTER TABLE `kpi_kualitatif`
  ADD PRIMARY KEY (`id_kpi`);

--
-- Indexes for table `kpi_kuantitatif`
--
ALTER TABLE `kpi_kuantitatif`
  ADD PRIMARY KEY (`id_kpi`);

--
-- Indexes for table `libur`
--
ALTER TABLE `libur`
  ADD PRIMARY KEY (`id_libur`);

--
-- Indexes for table `libur_besar`
--
ALTER TABLE `libur_besar`
  ADD PRIMARY KEY (`id_liburbesar`),
  ADD UNIQUE KEY `keterangan` (`keterangan`,`tgl_libur`);

--
-- Indexes for table `libur_pengganti`
--
ALTER TABLE `libur_pengganti`
  ADD PRIMARY KEY (`id_pengganti`);

--
-- Indexes for table `master_gaji`
--
ALTER TABLE `master_gaji`
  ADD PRIMARY KEY (`id_master_gaji`);

--
-- Indexes for table `potong_uangmakan`
--
ALTER TABLE `potong_uangmakan`
  ADD PRIMARY KEY (`id_potong`);

--
-- Indexes for table `r_cuti`
--
ALTER TABLE `r_cuti`
  ADD PRIMARY KEY (`id_refcuti`);

--
-- Indexes for table `r_divisi`
--
ALTER TABLE `r_divisi`
  ADD PRIMARY KEY (`id_divisi`);

--
-- Indexes for table `r_hari`
--
ALTER TABLE `r_hari`
  ADD PRIMARY KEY (`id_hari`);

--
-- Indexes for table `r_jenis_ptk`
--
ALTER TABLE `r_jenis_ptk`
  ADD PRIMARY KEY (`id_jenis_ptk`);

--
-- Indexes for table `r_kat_gaji`
--
ALTER TABLE `r_kat_gaji`
  ADD PRIMARY KEY (`id_kat_gaji`);

--
-- Indexes for table `r_shift`
--
ALTER TABLE `r_shift`
  ADD PRIMARY KEY (`id_shift`);

--
-- Indexes for table `r_tapel`
--
ALTER TABLE `r_tapel`
  ADD PRIMARY KEY (`id_tapel`);

--
-- Indexes for table `skala`
--
ALTER TABLE `skala`
  ADD PRIMARY KEY (`id_skala`);

--
-- Indexes for table `sop`
--
ALTER TABLE `sop`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_sop_kategori` (`kategori_id`);

--
-- Indexes for table `sop_kategori`
--
ALTER TABLE `sop_kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tweb_pegawai_absen`
--
ALTER TABLE `tweb_pegawai_absen`
  ADD PRIMARY KEY (`NO_INDUK`,`TANGGAL_ABSEN`,`STATUS`);

--
-- Indexes for table `tweb_pegawai_hadir`
--
ALTER TABLE `tweb_pegawai_hadir`
  ADD PRIMARY KEY (`ID_PEGAWAI`,`TANGGAL`,`STATUS`);

--
-- Indexes for table `t_anggota_shift`
--
ALTER TABLE `t_anggota_shift`
  ADD PRIMARY KEY (`id_anggota_shift`);

--
-- Indexes for table `t_lembur`
--
ALTER TABLE `t_lembur`
  ADD PRIMARY KEY (`id_lembur`),
  ADD UNIQUE KEY `id_ptk` (`id_ptk`,`tgl_lembur`);

--
-- Indexes for table `t_point`
--
ALTER TABLE `t_point`
  ADD PRIMARY KEY (`id_point`),
  ADD UNIQUE KEY `id_ptk` (`id_ptk`,`tgl_point`);

--
-- Indexes for table `t_ptk`
--
ALTER TABLE `t_ptk`
  ADD PRIMARY KEY (`id_ptk`);

--
-- Indexes for table `t_setting_aplikasi`
--
ALTER TABLE `t_setting_aplikasi`
  ADD PRIMARY KEY (`id_setting`);

--
-- Indexes for table `t_total_point`
--
ALTER TABLE `t_total_point`
  ADD PRIMARY KEY (`id_total_point`);

--
-- Indexes for table `t_user`
--
ALTER TABLE `t_user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ajuan_ijin`
--
ALTER TABLE `ajuan_ijin`
  MODIFY `id_ajuan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `ajuan_ijin_terlambat`
--
ALTER TABLE `ajuan_ijin_terlambat`
  MODIFY `id_ajuan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `ajuan_lembur`
--
ALTER TABLE `ajuan_lembur`
  MODIFY `id_ajuan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `ajuan_libur_pengganti`
--
ALTER TABLE `ajuan_libur_pengganti`
  MODIFY `id_libur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bayar_kasbon`
--
ALTER TABLE `bayar_kasbon`
  MODIFY `id_bayar_kasbon` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=114;

--
-- AUTO_INCREMENT for table `cabang`
--
ALTER TABLE `cabang`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `cuti`
--
ALTER TABLE `cuti`
  MODIFY `id_cuti` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `gaji`
--
ALTER TABLE `gaji`
  MODIFY `id_gaji` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=222;

--
-- AUTO_INCREMENT for table `gaji_approve`
--
ALTER TABLE `gaji_approve`
  MODIFY `id_approve` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=134;

--
-- AUTO_INCREMENT for table `hasil_kpi_kualitatif`
--
ALTER TABLE `hasil_kpi_kualitatif`
  MODIFY `id_hasil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `hasil_kpi_kuantitatif`
--
ALTER TABLE `hasil_kpi_kuantitatif`
  MODIFY `id_hasil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `jadwal_absen`
--
ALTER TABLE `jadwal_absen`
  MODIFY `id_jadwal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1139;

--
-- AUTO_INCREMENT for table `kasbon`
--
ALTER TABLE `kasbon`
  MODIFY `id_kasbon` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `kasbon_karyawan`
--
ALTER TABLE `kasbon_karyawan`
  MODIFY `id_kasbon_karyawan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `kegiatan`
--
ALTER TABLE `kegiatan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kpi_kehadiran`
--
ALTER TABLE `kpi_kehadiran`
  MODIFY `id_kpi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `kpi_kualitatif`
--
ALTER TABLE `kpi_kualitatif`
  MODIFY `id_kpi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `kpi_kuantitatif`
--
ALTER TABLE `kpi_kuantitatif`
  MODIFY `id_kpi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `libur`
--
ALTER TABLE `libur`
  MODIFY `id_libur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `libur_besar`
--
ALTER TABLE `libur_besar`
  MODIFY `id_liburbesar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `libur_pengganti`
--
ALTER TABLE `libur_pengganti`
  MODIFY `id_pengganti` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `master_gaji`
--
ALTER TABLE `master_gaji`
  MODIFY `id_master_gaji` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `potong_uangmakan`
--
ALTER TABLE `potong_uangmakan`
  MODIFY `id_potong` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `r_cuti`
--
ALTER TABLE `r_cuti`
  MODIFY `id_refcuti` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `r_divisi`
--
ALTER TABLE `r_divisi`
  MODIFY `id_divisi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `r_hari`
--
ALTER TABLE `r_hari`
  MODIFY `id_hari` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `r_jenis_ptk`
--
ALTER TABLE `r_jenis_ptk`
  MODIFY `id_jenis_ptk` tinyint(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `r_kat_gaji`
--
ALTER TABLE `r_kat_gaji`
  MODIFY `id_kat_gaji` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `r_shift`
--
ALTER TABLE `r_shift`
  MODIFY `id_shift` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `r_tapel`
--
ALTER TABLE `r_tapel`
  MODIFY `id_tapel` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `skala`
--
ALTER TABLE `skala`
  MODIFY `id_skala` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `sop`
--
ALTER TABLE `sop`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sop_kategori`
--
ALTER TABLE `sop_kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `t_anggota_shift`
--
ALTER TABLE `t_anggota_shift`
  MODIFY `id_anggota_shift` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1068;

--
-- AUTO_INCREMENT for table `t_lembur`
--
ALTER TABLE `t_lembur`
  MODIFY `id_lembur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `t_point`
--
ALTER TABLE `t_point`
  MODIFY `id_point` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `t_ptk`
--
ALTER TABLE `t_ptk`
  MODIFY `id_ptk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=359;

--
-- AUTO_INCREMENT for table `t_setting_aplikasi`
--
ALTER TABLE `t_setting_aplikasi`
  MODIFY `id_setting` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `t_total_point`
--
ALTER TABLE `t_total_point`
  MODIFY `id_total_point` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `t_user`
--
ALTER TABLE `t_user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `sop`
--
ALTER TABLE `sop`
  ADD CONSTRAINT `fk_sop_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `sop_kategori` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
