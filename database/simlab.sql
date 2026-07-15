-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 07, 2021 at 05:07 AM
-- Server version: 10.4.18-MariaDB
-- PHP Version: 8.0.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `simlab`
--

-- --------------------------------------------------------

--
-- Table structure for table `banner`
--

CREATE TABLE `banner` (
  `id` bigint(20) NOT NULL,
  `image` varchar(255) NOT NULL,
  `first_content` varchar(255) NOT NULL,
  `second_content` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `banner`
--

INSERT INTO `banner` (`id`, `image`, `first_content`, `second_content`, `created_at`, `updated_at`) VALUES
(1, '1628562833.png', 'Awali pekerjaan dengan bismillah', '<p><span style=\"color: rgb(0, 0, 0);\">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque feugiat lacinia quam at suscipit. Maecenas ac rhoncus quam, ut venenatis eros. Interdum et malesuada fames ac ante ipsum primis in faucibus. Maecenas quis neque at ex hendrerit convallis vel vel neque. Morbi ultricies, est tincidunt finibus tincidunt, sapien magna pretium ipsum, in ultrices enim ipsum quis est. Suspendisse potenti. Nulla consectetur diam justo, ac ultricies risus luctus et. Nunc scelerisque massa nunc, vel dictum nunc pulvinar ac. Pellentesque dapibus sit amet urna vitae.</span></p>', '2021-08-09 19:33:53', '2021-09-13 19:51:27');

-- --------------------------------------------------------

--
-- Table structure for table `d_tarif_paket`
--

CREATE TABLE `d_tarif_paket` (
  `id` bigint(20) NOT NULL,
  `id_head` bigint(20) NOT NULL,
  `id_layanan` bigint(20) NOT NULL,
  `jenis_layanan` varchar(20) NOT NULL,
  `nama_layanan` varchar(128) NOT NULL,
  `tarif` varchar(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `d_tarif_paket`
--

INSERT INTO `d_tarif_paket` (`id`, `id_head`, `id_layanan`, `jenis_layanan`, `nama_layanan`, `tarif`, `created_at`, `updated_at`) VALUES
(1, 1, 0, 'Laboratorium', 'Pemeriksaan Alat Lab', '5000000', '2021-04-01 17:04:14', '2021-04-07 19:01:26'),
(2, 1, 0, 'Laboratorium', 'Tes Thousand Separator', '3000000', '2021-04-01 17:04:14', '2021-04-07 19:01:26'),
(8, 2, 0, 'Laboratorium', 'Pemeriksaan Alat Lab', '5000000', '2021-04-14 01:32:44', '2021-04-14 01:32:44'),
(9, 2, 0, 'Radiologi', 'Tes Radiologi Edit', '2000000', '2021-04-14 01:32:44', '2021-04-14 01:32:44'),
(10, 3, 0, 'Laboratorium', 'Screening Covid 19 - Rapid Antigen', '150000', '2021-07-21 02:31:21', '2021-07-21 02:31:21'),
(11, 3, 0, 'Laboratorium', 'NS 1 Antigen (Rapid)', '400000', '2021-07-21 02:31:21', '2021-07-21 02:31:21'),
(12, 4, 286, 'Laboratorium', 'Screening Covid 19 - Rapid Antigen', '150000', '2021-07-21 02:47:15', '2021-07-21 02:55:38'),
(13, 4, 195, 'Laboratorium', 'NS 1 Antigen (Rapid)', '400000', '2021-07-21 02:47:15', '2021-07-21 02:55:38'),
(14, 5, 1, 'Laboratorium', 'Darah Lengkap', '95000', '2021-08-05 23:07:16', '2021-08-12 23:27:43'),
(15, 5, 2, 'Laboratorium', 'Darah Rutin', '80000', '2021-08-05 23:07:16', '2021-08-12 23:27:43'),
(16, 5, 3, 'Laboratorium', 'Hemoglobin', '50000', '2021-08-05 23:07:16', '2021-08-12 23:27:43');

-- --------------------------------------------------------

--
-- Table structure for table `hasil_melektro`
--

CREATE TABLE `hasil_melektro` (
  `id` bigint(20) NOT NULL,
  `id_elektro` bigint(20) NOT NULL,
  `nama_hasil` varchar(100) NOT NULL,
  `nomor_urut` bigint(20) NOT NULL,
  `default_teks` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `hasil_melektro`
--

INSERT INTO `hasil_melektro` (`id`, `id_elektro`, `nama_hasil`, `nomor_urut`, `default_teks`, `created_at`, `updated_at`) VALUES
(1, 3, 'TES', 1, 'aaaaa', '2021-06-14 23:32:24', '2021-06-14 23:32:24'),
(2, 3, 'Tes', 3, 'ccccc', '2021-06-14 23:32:24', '2021-06-14 23:32:24');

-- --------------------------------------------------------

--
-- Table structure for table `hasil_mfisik`
--

CREATE TABLE `hasil_mfisik` (
  `id` bigint(20) NOT NULL,
  `id_fisik` bigint(20) NOT NULL,
  `nama_grup` varchar(100) NOT NULL,
  `nama_hasil` varchar(100) NOT NULL,
  `nomor_urut` bigint(20) NOT NULL,
  `default_teks` varchar(255) NOT NULL,
  `cetak_tebal` varchar(10) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `hasil_mfisik`
--

INSERT INTO `hasil_mfisik` (`id`, `id_fisik`, `nama_grup`, `nama_hasil`, `nomor_urut`, `default_teks`, `cetak_tebal`, `created_at`, `updated_at`) VALUES
(4, 1, 'Tes A', 'AAA', 1, 'aaa', 'Ya', '2021-06-14 23:39:30', '2021-06-14 23:39:30'),
(6, 1, 'Tes B', 'BBB', 2, 'bbb', 'Tidak', '2021-06-14 23:39:47', '2021-06-14 23:39:47');

-- --------------------------------------------------------

--
-- Table structure for table `hasil_mlab`
--

CREATE TABLE `hasil_mlab` (
  `id` bigint(20) NOT NULL,
  `id_lab` bigint(20) NOT NULL,
  `nama_grup` varchar(100) NOT NULL,
  `nama_hasil` varchar(100) NOT NULL,
  `nomor_urut` bigint(20) NOT NULL,
  `metode` varchar(50) NOT NULL,
  `nilai_rujukan` varchar(128) NOT NULL,
  `jenis` varchar(50) NOT NULL,
  `kd` varchar(5) DEFAULT NULL,
  `ld` varchar(5) DEFAULT NULL,
  `sd` varchar(5) DEFAULT NULL,
  `min` varchar(5) DEFAULT NULL,
  `max` varchar(5) DEFAULT NULL,
  `rnr` varchar(20) DEFAULT NULL,
  `np` varchar(20) DEFAULT NULL,
  `lmin` varchar(5) DEFAULT NULL,
  `lmax` varchar(5) DEFAULT NULL,
  `pmin` varchar(5) DEFAULT NULL,
  `pmax` varchar(5) DEFAULT NULL,
  `normal` varchar(5) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `hasil_mlab`
--

INSERT INTO `hasil_mlab` (`id`, `id_lab`, `nama_grup`, `nama_hasil`, `nomor_urut`, `metode`, `nilai_rujukan`, `jenis`, `kd`, `ld`, `sd`, `min`, `max`, `rnr`, `np`, `lmin`, `lmax`, `pmin`, `pmax`, `normal`, `created_at`, `updated_at`) VALUES
(6, 1, 'Hematologi Lengkap', 'Hemoglobin', 1, 'Blood cell center', 'L : 13,2 - 17,3 ; P : 11,7 - 15,5 g/dl', 'Diantara', '', '', '', '11,7', '17,3', '', '', '', '', '', '', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(7, 1, 'Hematologi Lengkap', 'Eritrosit', 2, 'manual', 'L : 4.4 - 5.9 ; 3.8 - 5,2 juta/ul', 'Diantara', '', '', '', '3,8', '5,9', '', '', '', '', '', '', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(8, 1, 'Hematologi Lengkap', 'Hematokrit/PCV', 3, 'manual', 'L : 40 - 52 ; P : 35 - 47 %', 'Diantara', '', '', '', '35', '52', '', '', '', '', '', '', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(9, 1, 'Hematologi Lengkap', 'MCV', 4, 'manual', '80 - 100 fl', 'Diantara', '', '', '', '80', '100', '', '', '', '', '', '', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(10, 1, 'Hematologi Lengkap', 'MCH', 5, 'manual', '26 - 34 pg', 'Diantara', '', '', '', '26', '34', '', '', '', '', '', '', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(11, 1, 'Hematologi Lengkap', 'MCHC', 6, 'manual', '32 - 36 g/dl', 'Diantara', '', '', '', '32', '36', '', '', '', '', '', '', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(12, 1, 'Hematologi Lengkap', 'RDW', 7, 'manual', '11.5 - 14.5 %', 'Diantara', '', '', '', '11,5', '14,5', '', '', '', '', '', '', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(13, 1, 'Hematologi Lengkap', 'Leukosit', 8, 'manual', 'L : 3800 - 10600 ; P :3600 - 11000 /ul', 'Diantara', '', '', '', '3600', '10600', '', '', '', '', '', '', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(14, 1, 'Hematologi Lengkap', 'Eosinofil', 9, 'manual', '2 - 4 %', 'Diantara', '', '', '', '2', '4', '', '', '', '', '', '', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(15, 1, 'Hematologi Lengkap', 'Basofil', 10, 'manual', '0 - 1 %', 'Diantara', '', '', '', '0', '1', '', '', '', '', '', '', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(16, 1, 'Hematologi Lengkap', 'Neutrofil', 11, 'manual', '50 - 70 %', 'Diantara', '', '', '', '50', '70', '', '', '', '', '', '', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(17, 1, 'Hematologi Lengkap', 'Limfosit', 12, 'manual', '25 - 40 %', 'Diantara', '', '', '', '25', '40', '', '', '', '', '', '', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(18, 1, 'Hematologi Lengkap', 'Monosit', 13, 'manual', '2 - 8 %', 'Diantara', '', '', '', '2', '8', '', '', '', '', '', '', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(19, 1, 'Hematologi Lengkap', 'Trombosit', 14, 'manual', '150000 - 440000 /ul', 'Diantara', '', '', '', '15000', '44000', '', '', '', '', '', '', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(20, 1, 'Hematologi Lengkap', 'LED', 15, 'manual', 'L : 0 - 10 ; P : 0 - 20 mm/jam', 'Diantara', '', '', '', '0', '20', '', '', '', '', '', '', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(21, 51, 'Fungsi Hati ', 'SGOT', 1, 'manual', 'L : 0 - 50 U/L ; P : 0 - 35 U/L opt 32 C', 'Diantara', '', '', '', '0', '50', '', '', '', '', '', '', '', '2021-06-28 14:05:09', '2021-06-28 14:05:09'),
(22, 195, 'Rapid Antigen', 'Rapid Antigen', 1, 'manual', 'Negatif', 'Reaktif Non Reaktif', '', '', '', '', '', 'Non reaktif', '', '', '', '', '', '', '2021-07-20 20:11:51', '2021-07-20 20:11:51'),
(23, 286, 'Screening Rapid Antigen', 'Screening Rapid Antigen', 2, 'manual', 'Negatif', 'Negatif Positif', '', '', '', '', '', '', 'Negatif', '', '', '', '', '', '2021-07-21 03:03:40', '2021-07-21 03:03:40'),
(24, 262, 'Swab PCR', 'Swab PCR', 1, 'manual', 'Negatif', 'Negatif Positif', '', '', '', '', '', '', 'Negatif', '', '', '', '', '', '2021-07-21 18:54:18', '2021-07-21 18:54:18'),
(25, 262, 'Swab PCR', 'ORF1AB ', 2, 'manual', '38', 'Lebih Dari', '', '38', '', '', '', '', '', '', '', '', '', '', '2021-07-24 19:19:36', '2021-07-24 19:19:36'),
(26, 262, 'Swab PCR', 'Gen N', 3, 'manual', '38', 'Lebih Dari', '', '38', '', '', '', '', '', '', '', '', '', '', '2021-07-24 19:19:36', '2021-07-24 19:19:36');

-- --------------------------------------------------------

--
-- Table structure for table `hasil_mradio`
--

CREATE TABLE `hasil_mradio` (
  `id` bigint(20) NOT NULL,
  `id_radio` bigint(20) NOT NULL,
  `nama_hasil` varchar(100) NOT NULL,
  `nomor_urut` bigint(20) NOT NULL,
  `default_teks` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `hasil_mradio`
--

INSERT INTO `hasil_mradio` (`id`, `id_radio`, `nama_hasil`, `nomor_urut`, `default_teks`, `created_at`, `updated_at`) VALUES
(2, 2, 'Tes Aja', 1, 'Lorem ipsum dolor sit amet', '2021-06-11 16:09:15', '2021-06-11 16:09:15'),
(4, 2, 'Tes', 3, 'Lorem ipsum dolor sit amet hehehe asdasdasdasd', '2021-06-11 16:09:15', '2021-06-11 16:09:15'),
(5, 2, 'Tes Baru', 10, 'asfdasfasdfsdfsdsdgsdg', '2021-06-11 16:09:49', '2021-06-11 16:09:49');

-- --------------------------------------------------------

--
-- Table structure for table `hp_elektro`
--

CREATE TABLE `hp_elektro` (
  `id` bigint(20) NOT NULL,
  `id_pemeriksaan` bigint(20) NOT NULL,
  `id_hasil` bigint(20) NOT NULL,
  `nama_hasil` varchar(128) NOT NULL,
  `nilai_hasil` varchar(128) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `hp_elektro`
--

INSERT INTO `hp_elektro` (`id`, `id_pemeriksaan`, `id_hasil`, `nama_hasil`, `nilai_hasil`, `created_at`, `updated_at`) VALUES
(1, 3, 1, 'TES', 'normal', '2021-07-06 20:25:24', '2021-07-06 20:25:24'),
(2, 3, 2, 'Tes', 'normal', '2021-07-06 20:25:24', '2021-07-06 20:25:24'),
(12, 7, 1, 'TES', 'Normal', '2021-07-12 01:34:52', '2021-07-12 01:34:52'),
(13, 7, 2, 'Tes', 'Not Normal', '2021-07-12 01:34:52', '2021-07-12 01:34:52'),
(14, 8, 5, 'Rongsen', 'Ga Normal', '2021-07-12 01:34:52', '2021-07-12 01:34:52');

-- --------------------------------------------------------

--
-- Table structure for table `hp_fisik`
--

CREATE TABLE `hp_fisik` (
  `id` bigint(20) NOT NULL,
  `id_pemeriksaan` bigint(20) NOT NULL,
  `id_hasil` bigint(20) NOT NULL,
  `grup_hasil` varchar(128) NOT NULL,
  `nama_hasil` varchar(128) NOT NULL,
  `nilai_hasil` varchar(128) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `hp_fisik`
--

INSERT INTO `hp_fisik` (`id`, `id_pemeriksaan`, `id_hasil`, `grup_hasil`, `nama_hasil`, `nilai_hasil`, `created_at`, `updated_at`) VALUES
(4, 9, 4, 'Tes A', 'AAA', 'aaa', '2021-07-12 02:11:25', '2021-07-12 02:11:25'),
(5, 9, 4, 'Tes A', 'AAA', 'aaa', '2021-07-12 02:29:09', '2021-07-12 02:29:09'),
(6, 9, 6, 'Tes A', 'BBB', 'bbb', '2021-07-12 02:29:09', '2021-07-12 02:29:09'),
(7, 9, 4, 'Tes A', 'AAA', 'aaa', '2021-07-12 22:51:11', '2021-07-12 22:51:11'),
(8, 9, 6, 'Tes B', 'BBB', 'bbb', '2021-07-12 22:51:11', '2021-07-12 22:51:11'),
(9, 9, 4, 'Tes A', 'AAA', 'aaa', '2021-07-12 22:53:18', '2021-07-12 22:53:18'),
(10, 9, 6, 'Tes B', 'BBB', 'bbb', '2021-07-12 22:53:18', '2021-07-12 22:53:18');

-- --------------------------------------------------------

--
-- Table structure for table `hp_lab`
--

CREATE TABLE `hp_lab` (
  `id` bigint(20) NOT NULL,
  `id_pemeriksaan` bigint(20) NOT NULL,
  `id_hasil` bigint(20) NOT NULL,
  `grup_hasil` varchar(128) NOT NULL,
  `nama_hasil` varchar(128) NOT NULL,
  `nilai_rujukan` varchar(128) NOT NULL,
  `nilai_hasil` varchar(25) NOT NULL,
  `metode` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `hp_lab`
--

INSERT INTO `hp_lab` (`id`, `id_pemeriksaan`, `id_hasil`, `grup_hasil`, `nama_hasil`, `nilai_rujukan`, `nilai_hasil`, `metode`, `created_at`, `updated_at`) VALUES
(1, 4, 6, 'Hematologi Lengkap', 'Hemoglobin', 'L : 13,2 - 17,3 ; P : 11,7 - 15,5 g/dl', '1', 'Blood cell center', '2021-06-28 22:52:54', '2021-06-28 22:52:54'),
(2, 4, 7, 'Hematologi Lengkap', 'Eritrosit', 'L : 4.4 - 5.9 ; 3.8 - 5,2 juta/ul', '2', 'manual', '2021-06-28 22:52:54', '2021-06-28 22:52:54'),
(3, 4, 8, 'Hematologi Lengkap', 'Hematokrit/PCV', 'L : 40 - 52 ; P : 35 - 47 %', '3', 'manual', '2021-06-28 22:52:54', '2021-06-28 22:52:54'),
(4, 4, 9, 'Hematologi Lengkap', 'MCV', '80 - 100 fl', '4', 'manual', '2021-06-28 22:52:54', '2021-06-28 22:52:54'),
(5, 4, 10, 'Hematologi Lengkap', 'MCH', '26 - 34 pg', '5', 'manual', '2021-06-28 22:52:54', '2021-06-28 22:52:54'),
(6, 4, 11, 'Hematologi Lengkap', 'MCHC', '32 - 36 g/dl', '6', 'manual', '2021-06-28 22:52:54', '2021-06-28 22:52:54'),
(7, 4, 12, 'Hematologi Lengkap', 'RDW', '11.5 - 14.5 %', '7', 'manual', '2021-06-28 22:52:54', '2021-06-28 22:52:54'),
(8, 4, 13, 'Hematologi Lengkap', 'Leukosit', 'L : 3800 - 10600 ; P :3600 - 11000 /ul', '8', 'manual', '2021-06-28 22:52:54', '2021-06-28 22:52:54'),
(9, 4, 14, 'Hematologi Lengkap', 'Eosinofil', '2 - 4 %', '9', 'manual', '2021-06-28 22:52:54', '2021-06-28 22:52:54'),
(10, 4, 15, 'Hematologi Lengkap', 'Basofil', '0 - 1 %', '10', 'manual', '2021-06-28 22:52:54', '2021-06-28 22:52:54'),
(11, 4, 16, 'Hematologi Lengkap', 'Neutrofil', '50 - 70 %', '11', 'manual', '2021-06-28 22:52:54', '2021-06-28 22:52:54'),
(12, 4, 17, 'Hematologi Lengkap', 'Limfosit', '25 - 40 %', '12', 'manual', '2021-06-28 22:52:54', '2021-06-28 22:52:54'),
(13, 4, 18, 'Hematologi Lengkap', 'Monosit', '2 - 8 %', '13', 'manual', '2021-06-28 22:52:54', '2021-06-28 22:52:54'),
(14, 4, 19, 'Hematologi Lengkap', 'Trombosit', '150000 - 440000 /ul', '14', 'manual', '2021-06-28 22:52:54', '2021-06-28 22:52:54'),
(15, 4, 20, 'Hematologi Lengkap', 'LED', 'L : 0 - 10 ; P : 0 - 20 mm/jam', '15', 'manual', '2021-06-28 22:52:54', '2021-06-28 22:52:54'),
(16, 5, 21, 'Fungsi Hati ', 'SGOT', 'L : 0 - 50 U/L ; P : 0 - 35 U/L opt 32 C', '16', 'manual', '2021-06-28 22:52:54', '2021-06-28 22:52:54'),
(17, 9, 6, 'Hematologi Lengkap', 'Hemoglobin', 'L : 13,2 - 17,3 ; P : 11,7 - 15,5 g/dl', '13', 'Blood cell center', '2021-06-29 20:33:31', '2021-06-29 20:33:31'),
(18, 9, 7, 'Hematologi Lengkap', 'Eritrosit', 'L : 4.4 - 5.9 ; 3.8 - 5,2 juta/ul', '4', 'manual', '2021-06-29 20:33:31', '2021-06-29 20:33:31'),
(19, 9, 8, 'Hematologi Lengkap', 'Hematokrit/PCV', 'L : 40 - 52 ; P : 35 - 47 %', '40', 'manual', '2021-06-29 20:33:31', '2021-06-29 20:33:31'),
(20, 9, 9, 'Hematologi Lengkap', 'MCV', '80 - 100 fl', '80', 'manual', '2021-06-29 20:33:31', '2021-06-29 20:33:31'),
(21, 9, 10, 'Hematologi Lengkap', 'MCH', '26 - 34 pg', '26', 'manual', '2021-06-29 20:33:31', '2021-06-29 20:33:31'),
(22, 9, 11, 'Hematologi Lengkap', 'MCHC', '32 - 36 g/dl', '33', 'manual', '2021-06-29 20:33:31', '2021-06-29 20:33:31'),
(23, 9, 12, 'Hematologi Lengkap', 'RDW', '11.5 - 14.5 %', '17', 'manual', '2021-06-29 20:33:31', '2021-06-29 20:33:31'),
(24, 9, 13, 'Hematologi Lengkap', 'Leukosit', 'L : 3800 - 10600 ; P :3600 - 11000 /ul', '3800', 'manual', '2021-06-29 20:33:31', '2021-06-29 20:33:31'),
(25, 9, 14, 'Hematologi Lengkap', 'Eosinofil', '2 - 4 %', '2', 'manual', '2021-06-29 20:33:31', '2021-06-29 20:33:31'),
(26, 9, 15, 'Hematologi Lengkap', 'Basofil', '0 - 1 %', '0', 'manual', '2021-06-29 20:33:31', '2021-06-29 20:33:31'),
(27, 9, 16, 'Hematologi Lengkap', 'Neutrofil', '50 - 70 %', '60', 'manual', '2021-06-29 20:33:31', '2021-06-29 20:33:31'),
(28, 9, 17, 'Hematologi Lengkap', 'Limfosit', '25 - 40 %', '35', 'manual', '2021-06-29 20:33:31', '2021-06-29 20:33:31'),
(29, 9, 18, 'Hematologi Lengkap', 'Monosit', '2 - 8 %', '8', 'manual', '2021-06-29 20:33:31', '2021-06-29 20:33:31'),
(30, 9, 19, 'Hematologi Lengkap', 'Trombosit', '150000 - 440000 /ul', '250000', 'manual', '2021-06-29 20:33:31', '2021-06-29 20:33:31'),
(31, 9, 20, 'Hematologi Lengkap', 'LED', 'L : 0 - 10 ; P : 0 - 20 mm/jam', '4', 'manual', '2021-06-29 20:33:31', '2021-06-29 20:33:31'),
(32, 10, 6, 'Hematologi Lengkap', 'Hemoglobin', 'L : 13,2 - 17,3 ; P : 11,7 - 15,5 g/dl', '15', 'Blood cell center', '2021-06-29 20:55:19', '2021-06-29 20:55:19'),
(33, 10, 7, 'Hematologi Lengkap', 'Eritrosit', 'L : 4.4 - 5.9 ; 3.8 - 5,2 juta/ul', '4', 'manual', '2021-06-29 20:55:19', '2021-06-29 20:55:19'),
(34, 10, 8, 'Hematologi Lengkap', 'Hematokrit/PCV', 'L : 40 - 52 ; P : 35 - 47 %', '45', 'manual', '2021-06-29 20:55:19', '2021-06-29 20:55:19'),
(35, 10, 9, 'Hematologi Lengkap', 'MCV', '80 - 100 fl', '87', 'manual', '2021-06-29 20:55:19', '2021-06-29 20:55:19'),
(36, 10, 10, 'Hematologi Lengkap', 'MCH', '26 - 34 pg', '27', 'manual', '2021-06-29 20:55:19', '2021-06-29 20:55:19'),
(37, 10, 11, 'Hematologi Lengkap', 'MCHC', '32 - 36 g/dl', '35', 'manual', '2021-06-29 20:55:19', '2021-06-29 20:55:19'),
(38, 10, 12, 'Hematologi Lengkap', 'RDW', '11.5 - 14.5 %', '12', 'manual', '2021-06-29 20:55:19', '2021-06-29 20:55:19'),
(39, 10, 13, 'Hematologi Lengkap', 'Leukosit', 'L : 3800 - 10600 ; P :3600 - 11000 /ul', '3900', 'manual', '2021-06-29 20:55:19', '2021-06-29 20:55:19'),
(40, 10, 14, 'Hematologi Lengkap', 'Eosinofil', '2 - 4 %', '4', 'manual', '2021-06-29 20:55:19', '2021-06-29 20:55:19'),
(41, 10, 15, 'Hematologi Lengkap', 'Basofil', '0 - 1 %', '1', 'manual', '2021-06-29 20:55:19', '2021-06-29 20:55:19'),
(42, 10, 16, 'Hematologi Lengkap', 'Neutrofil', '50 - 70 %', '56', 'manual', '2021-06-29 20:55:19', '2021-06-29 20:55:19'),
(43, 10, 17, 'Hematologi Lengkap', 'Limfosit', '25 - 40 %', '27', 'manual', '2021-06-29 20:55:19', '2021-06-29 20:55:19'),
(44, 10, 18, 'Hematologi Lengkap', 'Monosit', '2 - 8 %', '8', 'manual', '2021-06-29 20:55:19', '2021-06-29 20:55:19'),
(45, 10, 19, 'Hematologi Lengkap', 'Trombosit', '150000 - 440000 /ul', '150000', 'manual', '2021-06-29 20:55:19', '2021-06-29 20:55:19'),
(46, 10, 20, 'Hematologi Lengkap', 'LED', 'L : 0 - 10 ; P : 0 - 20 mm/jam', '5', 'manual', '2021-06-29 20:55:19', '2021-06-29 20:55:19'),
(47, 11, 6, 'Hematologi Lengkap', 'Hemoglobin', 'L : 13,2 - 17,3 ; P : 11,7 - 15,5 g/dl', '11', 'Blood cell center', '2021-07-01 20:32:16', '2021-07-01 20:32:16'),
(48, 11, 7, 'Hematologi Lengkap', 'Eritrosit', 'L : 4.4 - 5.9 ; 3.8 - 5,2 juta/ul', '', 'manual', '2021-07-01 20:32:16', '2021-07-01 20:32:16'),
(49, 11, 8, 'Hematologi Lengkap', 'Hematokrit/PCV', 'L : 40 - 52 ; P : 35 - 47 %', '', 'manual', '2021-07-01 20:32:16', '2021-07-01 20:32:16'),
(50, 11, 9, 'Hematologi Lengkap', 'MCV', '80 - 100 fl', '', 'manual', '2021-07-01 20:32:16', '2021-07-01 20:32:16'),
(51, 11, 10, 'Hematologi Lengkap', 'MCH', '26 - 34 pg', '', 'manual', '2021-07-01 20:32:16', '2021-07-01 20:32:16'),
(52, 11, 11, 'Hematologi Lengkap', 'MCHC', '32 - 36 g/dl', '', 'manual', '2021-07-01 20:32:16', '2021-07-01 20:32:16'),
(53, 11, 12, 'Hematologi Lengkap', 'RDW', '11.5 - 14.5 %', '', 'manual', '2021-07-01 20:32:16', '2021-07-01 20:32:16'),
(54, 11, 13, 'Hematologi Lengkap', 'Leukosit', 'L : 3800 - 10600 ; P :3600 - 11000 /ul', '', 'manual', '2021-07-01 20:32:16', '2021-07-01 20:32:16'),
(55, 11, 14, 'Hematologi Lengkap', 'Eosinofil', '2 - 4 %', '', 'manual', '2021-07-01 20:32:16', '2021-07-01 20:32:16'),
(56, 11, 15, 'Hematologi Lengkap', 'Basofil', '0 - 1 %', '', 'manual', '2021-07-01 20:32:16', '2021-07-01 20:32:16'),
(57, 11, 16, 'Hematologi Lengkap', 'Neutrofil', '50 - 70 %', '', 'manual', '2021-07-01 20:32:16', '2021-07-01 20:32:16'),
(58, 11, 17, 'Hematologi Lengkap', 'Limfosit', '25 - 40 %', '', 'manual', '2021-07-01 20:32:16', '2021-07-01 20:32:16'),
(59, 11, 18, 'Hematologi Lengkap', 'Monosit', '2 - 8 %', '', 'manual', '2021-07-01 20:32:16', '2021-07-01 20:32:16'),
(60, 11, 19, 'Hematologi Lengkap', 'Trombosit', '150000 - 440000 /ul', '', 'manual', '2021-07-01 20:32:16', '2021-07-01 20:32:16'),
(61, 11, 20, 'Hematologi Lengkap', 'LED', 'L : 0 - 10 ; P : 0 - 20 mm/jam', '', 'manual', '2021-07-01 20:32:16', '2021-07-01 20:32:16'),
(62, 12, 21, 'Fungsi Hati ', 'SGOT', 'L : 0 - 50 U/L ; P : 0 - 35 U/L opt 32 C', '', 'manual', '2021-07-01 20:32:16', '2021-07-01 20:32:16'),
(63, 11, 6, 'Hematologi Lengkap', 'Hemoglobin', 'L : 13,2 - 17,3 ; P : 11,7 - 15,5 g/dl', '1', 'Blood cell center', '2021-07-01 20:32:48', '2021-07-01 20:32:48'),
(64, 11, 7, 'Hematologi Lengkap', 'Eritrosit', 'L : 4.4 - 5.9 ; 3.8 - 5,2 juta/ul', '1', 'manual', '2021-07-01 20:32:48', '2021-07-01 20:32:48'),
(65, 11, 8, 'Hematologi Lengkap', 'Hematokrit/PCV', 'L : 40 - 52 ; P : 35 - 47 %', '', 'manual', '2021-07-01 20:32:48', '2021-07-01 20:32:48'),
(66, 11, 9, 'Hematologi Lengkap', 'MCV', '80 - 100 fl', '', 'manual', '2021-07-01 20:32:48', '2021-07-01 20:32:48'),
(67, 11, 10, 'Hematologi Lengkap', 'MCH', '26 - 34 pg', '', 'manual', '2021-07-01 20:32:48', '2021-07-01 20:32:48'),
(68, 11, 11, 'Hematologi Lengkap', 'MCHC', '32 - 36 g/dl', '', 'manual', '2021-07-01 20:32:48', '2021-07-01 20:32:48'),
(69, 11, 12, 'Hematologi Lengkap', 'RDW', '11.5 - 14.5 %', '', 'manual', '2021-07-01 20:32:48', '2021-07-01 20:32:48'),
(70, 11, 13, 'Hematologi Lengkap', 'Leukosit', 'L : 3800 - 10600 ; P :3600 - 11000 /ul', '', 'manual', '2021-07-01 20:32:48', '2021-07-01 20:32:48'),
(71, 11, 14, 'Hematologi Lengkap', 'Eosinofil', '2 - 4 %', '', 'manual', '2021-07-01 20:32:48', '2021-07-01 20:32:48'),
(72, 11, 15, 'Hematologi Lengkap', 'Basofil', '0 - 1 %', '', 'manual', '2021-07-01 20:32:48', '2021-07-01 20:32:48'),
(73, 11, 16, 'Hematologi Lengkap', 'Neutrofil', '50 - 70 %', '', 'manual', '2021-07-01 20:32:48', '2021-07-01 20:32:48'),
(74, 11, 17, 'Hematologi Lengkap', 'Limfosit', '25 - 40 %', '', 'manual', '2021-07-01 20:32:48', '2021-07-01 20:32:48'),
(75, 11, 18, 'Hematologi Lengkap', 'Monosit', '2 - 8 %', '', 'manual', '2021-07-01 20:32:48', '2021-07-01 20:32:48'),
(76, 11, 19, 'Hematologi Lengkap', 'Trombosit', '150000 - 440000 /ul', '', 'manual', '2021-07-01 20:32:48', '2021-07-01 20:32:48'),
(77, 11, 20, 'Hematologi Lengkap', 'LED', 'L : 0 - 10 ; P : 0 - 20 mm/jam', '', 'manual', '2021-07-01 20:32:48', '2021-07-01 20:32:48'),
(78, 12, 21, 'Fungsi Hati ', 'SGOT', 'L : 0 - 50 U/L ; P : 0 - 35 U/L opt 32 C', '', 'manual', '2021-07-01 20:32:48', '2021-07-01 20:32:48'),
(79, 13, 6, 'Hematologi Lengkap', 'Hemoglobin', 'L : 13,2 - 17,3 ; P : 11,7 - 15,5 g/dl', '11', 'Blood cell center', '2021-07-05 00:31:36', '2021-07-05 00:31:36'),
(80, 13, 7, 'Hematologi Lengkap', 'Eritrosit', 'L : 4.4 - 5.9 ; 3.8 - 5,2 juta/ul', '11', 'manual', '2021-07-05 00:31:36', '2021-07-05 00:31:36'),
(81, 13, 8, 'Hematologi Lengkap', 'Hematokrit/PCV', 'L : 40 - 52 ; P : 35 - 47 %', '11', 'manual', '2021-07-05 00:31:36', '2021-07-05 00:31:36'),
(82, 13, 9, 'Hematologi Lengkap', 'MCV', '80 - 100 fl', '', 'manual', '2021-07-05 00:31:36', '2021-07-05 00:31:36'),
(83, 13, 10, 'Hematologi Lengkap', 'MCH', '26 - 34 pg', '', 'manual', '2021-07-05 00:31:36', '2021-07-05 00:31:36'),
(84, 13, 11, 'Hematologi Lengkap', 'MCHC', '32 - 36 g/dl', '', 'manual', '2021-07-05 00:31:36', '2021-07-05 00:31:36'),
(85, 13, 12, 'Hematologi Lengkap', 'RDW', '11.5 - 14.5 %', '', 'manual', '2021-07-05 00:31:36', '2021-07-05 00:31:36'),
(86, 13, 13, 'Hematologi Lengkap', 'Leukosit', 'L : 3800 - 10600 ; P :3600 - 11000 /ul', '', 'manual', '2021-07-05 00:31:36', '2021-07-05 00:31:36'),
(87, 13, 14, 'Hematologi Lengkap', 'Eosinofil', '2 - 4 %', '', 'manual', '2021-07-05 00:31:36', '2021-07-05 00:31:36'),
(88, 13, 15, 'Hematologi Lengkap', 'Basofil', '0 - 1 %', '', 'manual', '2021-07-05 00:31:36', '2021-07-05 00:31:36'),
(89, 13, 16, 'Hematologi Lengkap', 'Neutrofil', '50 - 70 %', '', 'manual', '2021-07-05 00:31:36', '2021-07-05 00:31:36'),
(90, 13, 17, 'Hematologi Lengkap', 'Limfosit', '25 - 40 %', '', 'manual', '2021-07-05 00:31:36', '2021-07-05 00:31:36'),
(91, 13, 18, 'Hematologi Lengkap', 'Monosit', '2 - 8 %', '', 'manual', '2021-07-05 00:31:36', '2021-07-05 00:31:36'),
(92, 13, 19, 'Hematologi Lengkap', 'Trombosit', '150000 - 440000 /ul', '', 'manual', '2021-07-05 00:31:36', '2021-07-05 00:31:36'),
(93, 13, 20, 'Hematologi Lengkap', 'LED', 'L : 0 - 10 ; P : 0 - 20 mm/jam', '', 'manual', '2021-07-05 00:31:36', '2021-07-05 00:31:36'),
(94, 13, 6, 'Hematologi Lengkap', 'Hemoglobin', 'L : 13,2 - 17,3 ; P : 11,7 - 15,5 g/dl', '1', 'Blood cell center', '2021-07-07 21:11:56', '2021-07-07 21:11:56'),
(95, 13, 7, 'Hematologi Lengkap', 'Eritrosit', 'L : 4.4 - 5.9 ; 3.8 - 5,2 juta/ul', '1', 'manual', '2021-07-07 21:11:56', '2021-07-07 21:11:56'),
(96, 13, 8, 'Hematologi Lengkap', 'Hematokrit/PCV', 'L : 40 - 52 ; P : 35 - 47 %', '1', 'manual', '2021-07-07 21:11:56', '2021-07-07 21:11:56'),
(97, 13, 9, 'Hematologi Lengkap', 'MCV', '80 - 100 fl', '1', 'manual', '2021-07-07 21:11:56', '2021-07-07 21:11:56'),
(98, 13, 10, 'Hematologi Lengkap', 'MCH', '26 - 34 pg', '1', 'manual', '2021-07-07 21:11:56', '2021-07-07 21:11:56'),
(99, 13, 11, 'Hematologi Lengkap', 'MCHC', '32 - 36 g/dl', '1', 'manual', '2021-07-07 21:11:56', '2021-07-07 21:11:56'),
(100, 13, 12, 'Hematologi Lengkap', 'RDW', '11.5 - 14.5 %', '1', 'manual', '2021-07-07 21:11:56', '2021-07-07 21:11:56'),
(101, 13, 13, 'Hematologi Lengkap', 'Leukosit', 'L : 3800 - 10600 ; P :3600 - 11000 /ul', '4', 'manual', '2021-07-07 21:11:56', '2021-07-07 21:11:56'),
(102, 13, 14, 'Hematologi Lengkap', 'Eosinofil', '2 - 4 %', '5', 'manual', '2021-07-07 21:11:56', '2021-07-07 21:11:56'),
(103, 13, 15, 'Hematologi Lengkap', 'Basofil', '0 - 1 %', '6', 'manual', '2021-07-07 21:11:56', '2021-07-07 21:11:56'),
(104, 13, 16, 'Hematologi Lengkap', 'Neutrofil', '50 - 70 %', '7', 'manual', '2021-07-07 21:11:56', '2021-07-07 21:11:56'),
(105, 13, 17, 'Hematologi Lengkap', 'Limfosit', '25 - 40 %', '5', 'manual', '2021-07-07 21:11:56', '2021-07-07 21:11:56'),
(106, 13, 18, 'Hematologi Lengkap', 'Monosit', '2 - 8 %', '6', 'manual', '2021-07-07 21:11:56', '2021-07-07 21:11:56'),
(107, 13, 19, 'Hematologi Lengkap', 'Trombosit', '150000 - 440000 /ul', '7', 'manual', '2021-07-07 21:11:56', '2021-07-07 21:11:56'),
(108, 13, 20, 'Hematologi Lengkap', 'LED', 'L : 0 - 10 ; P : 0 - 20 mm/jam', '1', 'manual', '2021-07-07 21:11:56', '2021-07-07 21:11:56'),
(109, 17, 6, 'Hematologi Lengkap', 'Hemoglobin', 'L : 13,2 - 17,3 ; P : 11,7 - 15,5 g/dl', '', 'Blood cell center', '2021-07-10 00:31:31', '2021-07-10 00:31:31'),
(110, 17, 7, 'Hematologi Lengkap', 'Eritrosit', 'L : 4.4 - 5.9 ; 3.8 - 5,2 juta/ul', '', 'manual', '2021-07-10 00:31:31', '2021-07-10 00:31:31'),
(111, 17, 8, 'Hematologi Lengkap', 'Hematokrit/PCV', 'L : 40 - 52 ; P : 35 - 47 %', '', 'manual', '2021-07-10 00:31:31', '2021-07-10 00:31:31'),
(112, 17, 9, 'Hematologi Lengkap', 'MCV', '80 - 100 fl', '', 'manual', '2021-07-10 00:31:31', '2021-07-10 00:31:31'),
(113, 17, 10, 'Hematologi Lengkap', 'MCH', '26 - 34 pg', '', 'manual', '2021-07-10 00:31:31', '2021-07-10 00:31:31'),
(114, 17, 11, 'Hematologi Lengkap', 'MCHC', '32 - 36 g/dl', '', 'manual', '2021-07-10 00:31:31', '2021-07-10 00:31:31'),
(115, 17, 12, 'Hematologi Lengkap', 'RDW', '11.5 - 14.5 %', '', 'manual', '2021-07-10 00:31:31', '2021-07-10 00:31:31'),
(116, 17, 13, 'Hematologi Lengkap', 'Leukosit', 'L : 3800 - 10600 ; P :3600 - 11000 /ul', '', 'manual', '2021-07-10 00:31:31', '2021-07-10 00:31:31'),
(117, 17, 14, 'Hematologi Lengkap', 'Eosinofil', '2 - 4 %', '', 'manual', '2021-07-10 00:31:31', '2021-07-10 00:31:31'),
(118, 17, 15, 'Hematologi Lengkap', 'Basofil', '0 - 1 %', '', 'manual', '2021-07-10 00:31:31', '2021-07-10 00:31:31'),
(119, 17, 16, 'Hematologi Lengkap', 'Neutrofil', '50 - 70 %', '', 'manual', '2021-07-10 00:31:31', '2021-07-10 00:31:31'),
(120, 17, 17, 'Hematologi Lengkap', 'Limfosit', '25 - 40 %', '', 'manual', '2021-07-10 00:31:31', '2021-07-10 00:31:31'),
(121, 17, 18, 'Hematologi Lengkap', 'Monosit', '2 - 8 %', '', 'manual', '2021-07-10 00:31:31', '2021-07-10 00:31:31'),
(122, 17, 19, 'Hematologi Lengkap', 'Trombosit', '150000 - 440000 /ul', '', 'manual', '2021-07-10 00:31:31', '2021-07-10 00:31:31'),
(123, 17, 20, 'Hematologi Lengkap', 'LED', 'L : 0 - 10 ; P : 0 - 20 mm/jam', '', 'manual', '2021-07-10 00:31:31', '2021-07-10 00:31:31'),
(124, 17, 22, 'Hematologi Lengkap', 'Tes contoh', 'L : 1 - 5 ; P : 1- 10', '12', 'Manual', '2021-07-10 00:31:31', '2021-07-10 00:31:31'),
(125, 17, 6, 'Hematologi Lengkap', 'Hemoglobin', 'L : 13,2 - 17,3 ; P : 11,7 - 15,5 g/dl', '', 'Blood cell center', '2021-07-12 01:52:18', '2021-07-12 01:52:18'),
(126, 17, 7, 'Hematologi Lengkap', 'Eritrosit', 'L : 4.4 - 5.9 ; 3.8 - 5,2 juta/ul', '', 'manual', '2021-07-12 01:52:18', '2021-07-12 01:52:18'),
(127, 17, 8, 'Hematologi Lengkap', 'Hematokrit/PCV', 'L : 40 - 52 ; P : 35 - 47 %', '', 'manual', '2021-07-12 01:52:18', '2021-07-12 01:52:18'),
(128, 17, 9, 'Hematologi Lengkap', 'MCV', '80 - 100 fl', '', 'manual', '2021-07-12 01:52:18', '2021-07-12 01:52:18'),
(129, 17, 10, 'Hematologi Lengkap', 'MCH', '26 - 34 pg', '', 'manual', '2021-07-12 01:52:18', '2021-07-12 01:52:18'),
(130, 17, 11, 'Hematologi Lengkap', 'MCHC', '32 - 36 g/dl', '', 'manual', '2021-07-12 01:52:18', '2021-07-12 01:52:18'),
(131, 17, 12, 'Hematologi Lengkap', 'RDW', '11.5 - 14.5 %', '', 'manual', '2021-07-12 01:52:18', '2021-07-12 01:52:18'),
(132, 17, 13, 'Hematologi Lengkap', 'Leukosit', 'L : 3800 - 10600 ; P :3600 - 11000 /ul', '', 'manual', '2021-07-12 01:52:18', '2021-07-12 01:52:18'),
(133, 17, 14, 'Hematologi Lengkap', 'Eosinofil', '2 - 4 %', '', 'manual', '2021-07-12 01:52:18', '2021-07-12 01:52:18'),
(134, 17, 15, 'Hematologi Lengkap', 'Basofil', '0 - 1 %', '', 'manual', '2021-07-12 01:52:18', '2021-07-12 01:52:18'),
(135, 17, 16, 'Hematologi Lengkap', 'Neutrofil', '50 - 70 %', '', 'manual', '2021-07-12 01:52:18', '2021-07-12 01:52:18'),
(136, 17, 17, 'Hematologi Lengkap', 'Limfosit', '25 - 40 %', '', 'manual', '2021-07-12 01:52:18', '2021-07-12 01:52:18'),
(137, 17, 18, 'Hematologi Lengkap', 'Monosit', '2 - 8 %', '', 'manual', '2021-07-12 01:52:18', '2021-07-12 01:52:18'),
(138, 17, 19, 'Hematologi Lengkap', 'Trombosit', '150000 - 440000 /ul', '', 'manual', '2021-07-12 01:52:18', '2021-07-12 01:52:18'),
(139, 17, 20, 'Hematologi Lengkap', 'LED', 'L : 0 - 10 ; P : 0 - 20 mm/jam', '', 'manual', '2021-07-12 01:52:18', '2021-07-12 01:52:18'),
(140, 17, 22, 'Hematologi Lengkap', 'Tes contoh', 'L : 1 - 5 ; P : 1- 10', '', 'Manual', '2021-07-12 01:52:18', '2021-07-12 01:52:18'),
(141, 17, 6, 'Hematologi Lengkap', 'Hemoglobin', 'L : 13,2 - 17,3 ; P : 11,7 - 15,5 g/dl', '', 'Blood cell center', '2021-07-12 01:52:43', '2021-07-12 01:52:43'),
(142, 17, 7, 'Hematologi Lengkap', 'Eritrosit', 'L : 4.4 - 5.9 ; 3.8 - 5,2 juta/ul', '', 'manual', '2021-07-12 01:52:43', '2021-07-12 01:52:43'),
(143, 17, 8, 'Hematologi Lengkap', 'Hematokrit/PCV', 'L : 40 - 52 ; P : 35 - 47 %', '', 'manual', '2021-07-12 01:52:43', '2021-07-12 01:52:43'),
(144, 17, 9, 'Hematologi Lengkap', 'MCV', '80 - 100 fl', '', 'manual', '2021-07-12 01:52:43', '2021-07-12 01:52:43'),
(145, 17, 10, 'Hematologi Lengkap', 'MCH', '26 - 34 pg', '', 'manual', '2021-07-12 01:52:43', '2021-07-12 01:52:43'),
(146, 17, 11, 'Hematologi Lengkap', 'MCHC', '32 - 36 g/dl', '', 'manual', '2021-07-12 01:52:43', '2021-07-12 01:52:43'),
(147, 17, 12, 'Hematologi Lengkap', 'RDW', '11.5 - 14.5 %', '', 'manual', '2021-07-12 01:52:43', '2021-07-12 01:52:43'),
(148, 17, 13, 'Hematologi Lengkap', 'Leukosit', 'L : 3800 - 10600 ; P :3600 - 11000 /ul', '', 'manual', '2021-07-12 01:52:43', '2021-07-12 01:52:43'),
(149, 17, 14, 'Hematologi Lengkap', 'Eosinofil', '2 - 4 %', '', 'manual', '2021-07-12 01:52:43', '2021-07-12 01:52:43'),
(150, 17, 15, 'Hematologi Lengkap', 'Basofil', '0 - 1 %', '', 'manual', '2021-07-12 01:52:43', '2021-07-12 01:52:43'),
(151, 17, 16, 'Hematologi Lengkap', 'Neutrofil', '50 - 70 %', '', 'manual', '2021-07-12 01:52:43', '2021-07-12 01:52:43'),
(152, 17, 17, 'Hematologi Lengkap', 'Limfosit', '25 - 40 %', '', 'manual', '2021-07-12 01:52:43', '2021-07-12 01:52:43'),
(153, 17, 18, 'Hematologi Lengkap', 'Monosit', '2 - 8 %', '', 'manual', '2021-07-12 01:52:43', '2021-07-12 01:52:43'),
(154, 17, 19, 'Hematologi Lengkap', 'Trombosit', '150000 - 440000 /ul', '', 'manual', '2021-07-12 01:52:43', '2021-07-12 01:52:43'),
(155, 17, 20, 'Hematologi Lengkap', 'LED', 'L : 0 - 10 ; P : 0 - 20 mm/jam', '', 'manual', '2021-07-12 01:52:43', '2021-07-12 01:52:43'),
(156, 17, 22, 'Hematologi Lengkap', 'Tes contoh', 'L : 1 - 5 ; P : 1- 10', '', 'Manual', '2021-07-12 01:52:43', '2021-07-12 01:52:43'),
(157, 21, 6, 'Hematologi Lengkap', 'Hemoglobin', 'L : 13,2 - 17,3 ; P : 11,7 - 15,5 g/dl', '', 'Blood cell center', '2021-07-12 01:54:49', '2021-07-12 01:54:49'),
(158, 21, 7, 'Hematologi Lengkap', 'Eritrosit', 'L : 4.4 - 5.9 ; 3.8 - 5,2 juta/ul', '', 'manual', '2021-07-12 01:54:49', '2021-07-12 01:54:49'),
(159, 21, 8, 'Hematologi Lengkap', 'Hematokrit/PCV', 'L : 40 - 52 ; P : 35 - 47 %', '', 'manual', '2021-07-12 01:54:49', '2021-07-12 01:54:49'),
(160, 21, 9, 'Hematologi Lengkap', 'MCV', '80 - 100 fl', '', 'manual', '2021-07-12 01:54:49', '2021-07-12 01:54:49'),
(161, 21, 10, 'Hematologi Lengkap', 'MCH', '26 - 34 pg', '', 'manual', '2021-07-12 01:54:49', '2021-07-12 01:54:49'),
(162, 21, 11, 'Hematologi Lengkap', 'MCHC', '32 - 36 g/dl', '', 'manual', '2021-07-12 01:54:49', '2021-07-12 01:54:49'),
(163, 21, 12, 'Hematologi Lengkap', 'RDW', '11.5 - 14.5 %', '', 'manual', '2021-07-12 01:54:49', '2021-07-12 01:54:49'),
(164, 21, 13, 'Hematologi Lengkap', 'Leukosit', 'L : 3800 - 10600 ; P :3600 - 11000 /ul', '', 'manual', '2021-07-12 01:54:49', '2021-07-12 01:54:49'),
(165, 21, 14, 'Hematologi Lengkap', 'Eosinofil', '2 - 4 %', '', 'manual', '2021-07-12 01:54:49', '2021-07-12 01:54:49'),
(166, 21, 15, 'Hematologi Lengkap', 'Basofil', '0 - 1 %', '', 'manual', '2021-07-12 01:54:49', '2021-07-12 01:54:49'),
(167, 21, 16, 'Hematologi Lengkap', 'Neutrofil', '50 - 70 %', '', 'manual', '2021-07-12 01:54:49', '2021-07-12 01:54:49'),
(168, 21, 17, 'Hematologi Lengkap', 'Limfosit', '25 - 40 %', '', 'manual', '2021-07-12 01:54:49', '2021-07-12 01:54:49'),
(169, 21, 18, 'Hematologi Lengkap', 'Monosit', '2 - 8 %', '', 'manual', '2021-07-12 01:54:49', '2021-07-12 01:54:49'),
(170, 21, 19, 'Hematologi Lengkap', 'Trombosit', '150000 - 440000 /ul', '', 'manual', '2021-07-12 01:54:49', '2021-07-12 01:54:49'),
(171, 21, 20, 'Hematologi Lengkap', 'LED', 'L : 0 - 10 ; P : 0 - 20 mm/jam', '', 'manual', '2021-07-12 01:54:49', '2021-07-12 01:54:49'),
(172, 21, 22, 'Hematologi Lengkap', 'Tes contoh', 'L : 1 - 5 ; P : 1- 10', '', 'Manual', '2021-07-12 01:54:49', '2021-07-12 01:54:49'),
(173, 21, 6, 'Hematologi Lengkap', 'Hemoglobin', 'L : 13,2 - 17,3 ; P : 11,7 - 15,5 g/dl', '', 'Blood cell center', '2021-07-12 01:56:22', '2021-07-12 01:56:22'),
(174, 21, 7, 'Hematologi Lengkap', 'Eritrosit', 'L : 4.4 - 5.9 ; 3.8 - 5,2 juta/ul', '', 'manual', '2021-07-12 01:56:22', '2021-07-12 01:56:22'),
(175, 21, 8, 'Hematologi Lengkap', 'Hematokrit/PCV', 'L : 40 - 52 ; P : 35 - 47 %', '', 'manual', '2021-07-12 01:56:22', '2021-07-12 01:56:22'),
(176, 21, 9, 'Hematologi Lengkap', 'MCV', '80 - 100 fl', '', 'manual', '2021-07-12 01:56:22', '2021-07-12 01:56:22'),
(177, 21, 10, 'Hematologi Lengkap', 'MCH', '26 - 34 pg', '', 'manual', '2021-07-12 01:56:22', '2021-07-12 01:56:22'),
(178, 21, 11, 'Hematologi Lengkap', 'MCHC', '32 - 36 g/dl', '', 'manual', '2021-07-12 01:56:22', '2021-07-12 01:56:22'),
(179, 21, 12, 'Hematologi Lengkap', 'RDW', '11.5 - 14.5 %', '', 'manual', '2021-07-12 01:56:22', '2021-07-12 01:56:22'),
(180, 21, 13, 'Hematologi Lengkap', 'Leukosit', 'L : 3800 - 10600 ; P :3600 - 11000 /ul', '', 'manual', '2021-07-12 01:56:22', '2021-07-12 01:56:22'),
(181, 21, 14, 'Hematologi Lengkap', 'Eosinofil', '2 - 4 %', '', 'manual', '2021-07-12 01:56:22', '2021-07-12 01:56:22'),
(182, 21, 15, 'Hematologi Lengkap', 'Basofil', '0 - 1 %', '', 'manual', '2021-07-12 01:56:22', '2021-07-12 01:56:22'),
(183, 21, 16, 'Hematologi Lengkap', 'Neutrofil', '50 - 70 %', '', 'manual', '2021-07-12 01:56:22', '2021-07-12 01:56:22'),
(184, 21, 17, 'Hematologi Lengkap', 'Limfosit', '25 - 40 %', '', 'manual', '2021-07-12 01:56:22', '2021-07-12 01:56:22'),
(185, 21, 18, 'Hematologi Lengkap', 'Monosit', '2 - 8 %', '', 'manual', '2021-07-12 01:56:22', '2021-07-12 01:56:22'),
(186, 21, 19, 'Hematologi Lengkap', 'Trombosit', '150000 - 440000 /ul', '', 'manual', '2021-07-12 01:56:22', '2021-07-12 01:56:22'),
(187, 21, 20, 'Hematologi Lengkap', 'LED', 'L : 0 - 10 ; P : 0 - 20 mm/jam', '', 'manual', '2021-07-12 01:56:22', '2021-07-12 01:56:22'),
(188, 21, 22, 'Hematologi Lengkap', 'Tes contoh', 'L : 1 - 5 ; P : 1- 10', '', 'Manual', '2021-07-12 01:56:22', '2021-07-12 01:56:22'),
(189, 21, 6, 'Hematologi Lengkap', 'Hemoglobin', 'L : 13,2 - 17,3 ; P : 11,7 - 15,5 g/dl', '', 'Blood cell center', '2021-07-12 02:05:54', '2021-07-12 02:05:54'),
(190, 21, 7, 'Hematologi Lengkap', 'Eritrosit', 'L : 4.4 - 5.9 ; 3.8 - 5,2 juta/ul', '', 'manual', '2021-07-12 02:05:54', '2021-07-12 02:05:54'),
(191, 21, 8, 'Hematologi Lengkap', 'Hematokrit/PCV', 'L : 40 - 52 ; P : 35 - 47 %', '', 'manual', '2021-07-12 02:05:54', '2021-07-12 02:05:54'),
(192, 21, 9, 'Hematologi Lengkap', 'MCV', '80 - 100 fl', '', 'manual', '2021-07-12 02:05:54', '2021-07-12 02:05:54'),
(193, 21, 10, 'Hematologi Lengkap', 'MCH', '26 - 34 pg', '', 'manual', '2021-07-12 02:05:54', '2021-07-12 02:05:54'),
(194, 21, 11, 'Hematologi Lengkap', 'MCHC', '32 - 36 g/dl', '', 'manual', '2021-07-12 02:05:54', '2021-07-12 02:05:54'),
(195, 21, 12, 'Hematologi Lengkap', 'RDW', '11.5 - 14.5 %', '', 'manual', '2021-07-12 02:05:54', '2021-07-12 02:05:54'),
(196, 21, 13, 'Hematologi Lengkap', 'Leukosit', 'L : 3800 - 10600 ; P :3600 - 11000 /ul', '', 'manual', '2021-07-12 02:05:54', '2021-07-12 02:05:54'),
(197, 21, 14, 'Hematologi Lengkap', 'Eosinofil', '2 - 4 %', '', 'manual', '2021-07-12 02:05:54', '2021-07-12 02:05:54'),
(198, 21, 15, 'Hematologi Lengkap', 'Basofil', '0 - 1 %', '', 'manual', '2021-07-12 02:05:54', '2021-07-12 02:05:54'),
(199, 21, 16, 'Hematologi Lengkap', 'Neutrofil', '50 - 70 %', '', 'manual', '2021-07-12 02:05:54', '2021-07-12 02:05:54'),
(200, 21, 17, 'Hematologi Lengkap', 'Limfosit', '25 - 40 %', '', 'manual', '2021-07-12 02:05:54', '2021-07-12 02:05:54'),
(201, 21, 18, 'Hematologi Lengkap', 'Monosit', '2 - 8 %', '', 'manual', '2021-07-12 02:05:54', '2021-07-12 02:05:54'),
(202, 21, 19, 'Hematologi Lengkap', 'Trombosit', '150000 - 440000 /ul', '', 'manual', '2021-07-12 02:05:54', '2021-07-12 02:05:54'),
(203, 21, 20, 'Hematologi Lengkap', 'LED', 'L : 0 - 10 ; P : 0 - 20 mm/jam', '', 'manual', '2021-07-12 02:05:54', '2021-07-12 02:05:54'),
(204, 21, 22, 'Hematologi Lengkap', 'Tes contoh', 'L : 1 - 5 ; P : 1- 10', '', 'Manual', '2021-07-12 02:05:54', '2021-07-12 02:05:54'),
(205, 113, 23, 'Swap PCR', 'Swab PCR', 'Reaktif - Non Reaktif', 'Non Reaktif', 'manual', '2021-07-22 20:35:28', '2021-07-22 20:35:28'),
(213, 14, 24, 'Swab PCR', 'Swab PCR', 'Negatif', 'Positif', 'manual', '2021-08-12 22:41:09', '2021-09-04 03:14:43'),
(214, 14, 25, 'Swab PCR', 'ORF1AB ', '38', '20', 'manual', '2021-08-12 22:41:09', '2021-09-04 03:14:43'),
(215, 14, 26, 'Swab PCR', 'Gen N', '38', '20', 'manual', '2021-08-12 22:41:09', '2021-09-04 03:14:43'),
(216, 12, 23, 'Screening Rapid Antigen', 'Screening Rapid Antigen', 'Negatif', 'Negatif', 'manual', '2021-08-12 23:13:13', '2021-08-12 23:44:48'),
(217, 13, 22, 'Rapid Antigen', 'Rapid Antigen', 'Negatif', 'Positif', 'manual', '2021-08-12 23:13:13', '2021-08-12 23:44:48'),
(218, 19, 22, 'Rapid Antigen', 'Rapid Antigen', 'Negatif', 'Positif', 'manual', '2021-09-04 01:39:22', '2021-09-05 03:06:40'),
(219, 22, 24, 'Swab PCR', 'Swab PCR', 'Negatif', 'Positif', 'manual', '2021-09-04 03:17:15', '2021-09-05 02:43:48'),
(220, 22, 25, 'Swab PCR', 'ORF1AB ', '38', '20', 'manual', '2021-09-04 03:17:15', '2021-09-05 02:43:48'),
(221, 22, 26, 'Swab PCR', 'Gen N', '38', '20', 'manual', '2021-09-04 03:17:15', '2021-09-05 02:43:48');

-- --------------------------------------------------------

--
-- Table structure for table `hp_radio`
--

CREATE TABLE `hp_radio` (
  `id` bigint(20) NOT NULL,
  `id_pemeriksaan` bigint(20) NOT NULL,
  `id_hasil` bigint(20) NOT NULL,
  `nama_hasil` varchar(128) NOT NULL,
  `nilai_hasil` varchar(128) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `hp_radio`
--

INSERT INTO `hp_radio` (`id`, `id_pemeriksaan`, `id_hasil`, `nama_hasil`, `nilai_hasil`, `created_at`, `updated_at`) VALUES
(12, 5, 2, 'Tes Aja', 'Lorem ipsum dolor sit amet', '2021-07-12 01:37:17', '2021-07-12 01:37:17'),
(13, 5, 4, 'Tes', 'Lorem ipsum dolor sit amet hehehe asdasdasdasd', '2021-07-12 01:37:17', '2021-07-12 01:37:17');

-- --------------------------------------------------------

--
-- Table structure for table `h_tarif_paket`
--

CREATE TABLE `h_tarif_paket` (
  `id` bigint(20) NOT NULL,
  `id_perujuk` bigint(20) NOT NULL,
  `tahun` varchar(10) NOT NULL,
  `event` varchar(20) NOT NULL,
  `tarif_total` varchar(50) NOT NULL,
  `diskon` varchar(10) NOT NULL DEFAULT '0',
  `tarif_akhir` varchar(50) NOT NULL,
  `tanggal_update` datetime NOT NULL,
  `user_update` varchar(50) NOT NULL,
  `status` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `h_tarif_paket`
--

INSERT INTO `h_tarif_paket` (`id`, `id_perujuk`, `tahun`, `event`, `tarif_total`, `diskon`, `tarif_akhir`, `tanggal_update`, `user_update`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, '2021', 'Tes', '13000000', '10', '11700000', '2021-04-08 09:01:26', 'Admin', '1', '2021-04-01 17:04:14', '2021-04-07 19:01:26'),
(2, 1, '2021', 'Coba', '7000000', '5', '6650000', '2021-04-14 15:32:44', 'Admin', '1', '2021-04-14 01:32:44', '2021-04-14 01:32:44'),
(3, 1, '2021', 'Corona', '550000', '0', '550000', '2021-07-21 09:47:20', 'Admin', '0', '2021-07-21 02:31:21', '2021-07-21 02:47:20'),
(4, 1, '2021', 'Corona', '550000', '15', '467500', '2021-07-21 09:55:38', 'Admin', '1', '2021-07-21 02:47:15', '2021-07-21 02:55:38'),
(5, 1, '2021', 'TryNew', '225000', '225000', '0', '2021-08-13 06:27:43', 'Admin', '1', '2021-08-05 23:07:16', '2021-08-12 23:27:43');

-- --------------------------------------------------------

--
-- Table structure for table `m_bank`
--

CREATE TABLE `m_bank` (
  `id` bigint(20) NOT NULL,
  `nama` varchar(128) NOT NULL,
  `status` char(1) NOT NULL,
  `tanggal_update` datetime NOT NULL,
  `user_update` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `m_bank`
--

INSERT INTO `m_bank` (`id`, `nama`, `status`, `tanggal_update`, `user_update`, `created_at`, `updated_at`) VALUES
(1, 'Tes Bank', '1', '2021-03-26 13:21:07', 'Admin', '2021-03-25 17:24:42', '2021-03-25 23:21:07');

-- --------------------------------------------------------

--
-- Table structure for table `m_barang`
--

CREATE TABLE `m_barang` (
  `id` bigint(20) NOT NULL,
  `id_jenis` int(11) DEFAULT NULL,
  `kode` varchar(20) NOT NULL,
  `nama_barang` varchar(128) DEFAULT NULL,
  `merk` varchar(256) DEFAULT NULL,
  `spesifikasi` varchar(512) DEFAULT NULL,
  `satuan_beli` varchar(64) DEFAULT NULL,
  `konversi` double DEFAULT NULL,
  `satuan_pakai` varchar(64) DEFAULT NULL,
  `harga_satuan` double DEFAULT NULL,
  `ppn` double DEFAULT NULL,
  `status` char(1) NOT NULL,
  `tanggal_update` datetime NOT NULL,
  `user_update` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `m_barang`
--

INSERT INTO `m_barang` (`id`, `id_jenis`, `kode`, `nama_barang`, `merk`, `spesifikasi`, `satuan_beli`, `konversi`, `satuan_pakai`, `harga_satuan`, `ppn`, `status`, `tanggal_update`, `user_update`, `created_at`, `updated_at`) VALUES
(1, 1, 'ATK.0001', 'Kertas A4 70 gr', 'PaperOne', 'Kertas A4 70 gr', 'Box', 100, 'Lembar', 500, 10, '1', '2021-07-05 04:10:06', 'Admin', '2021-07-02 02:32:42', '2021-07-04 21:10:06'),
(2, 2, 'ELK.0001', 'Laptop Business Class', 'HP Spectre x360 Convertible 2019', 'Intel Core i7 11th Gen, 16 GB DDR5 RAM, 512 GB SSD NVMe, Touchscreen + Stylus', 'Unit', 1, 'Unit', 12500000, 10, '0', '2021-07-05 04:22:08', 'Admin', '2021-07-02 02:39:50', '2021-07-07 20:30:00'),
(3, 1, 'ATK.0002', 'Amplop A4', 'Sinar Dunia', 'Amplop A4', 'Box', 50, 'Biji', 1500, 10, '0', '2021-07-05 04:22:29', 'Admin', '2021-07-02 03:00:31', '2021-07-04 21:22:29'),
(4, 2, 'ELK.0002', 'Laptop Operasional', 'HP Pavilion 15CH001UH', 'Intel Core i5 10th Gen, 8GB RAM DDR4, 512 GB SSD NVMe', 'Unit', 1, 'Unit', 10000000, 10, '1', '2021-07-05 04:27:47', 'Admin', '2021-07-04 21:25:52', '2021-07-04 21:27:47'),
(5, 1, 'ATK.0003', 'Buku Agenda', 'Buku Agenda', 'Buku Tulis untuk Pencatatan Agenda, Ukuran A5, 1000 Halaman', 'Biji', 1, 'Biji', 150000, 10, '1', '2021-07-05 04:48:29', 'Admin', '2021-07-04 21:47:31', '2021-07-04 21:48:29'),
(6, 2, 'ELK.0003', 'Kalkulator', 'CASIO', 'Kalkulator Scientifik', 'Unit', 1, 'Unit', 75000, 10, '0', '2021-07-05 04:49:40', 'Admin', '2021-07-04 21:49:40', '2021-07-05 00:33:25'),
(7, 3, 'M2021', 'Mobil Panas Jobo Jero(PAJERO)', 'Mitsubishi', 'roda 4 , mesin Diesel, 1800 cc', 'unit', 1, 'unit', 457000000, 10, '1', '2021-07-05 09:08:53', 'Admin', '2021-07-05 00:31:38', '2021-07-05 02:08:53'),
(8, 4, 'AST.0001', 'TANAH', 'BIGLAND', 'LAND', 'hektar', 1000, '1', 2500000, 10, '1', '2021-07-08 03:29:54', 'Admin', '2021-07-07 20:29:54', '2021-07-07 20:29:54');

-- --------------------------------------------------------

--
-- Table structure for table `m_elektro`
--

CREATE TABLE `m_elektro` (
  `id` bigint(20) NOT NULL,
  `nama` varchar(128) NOT NULL,
  `tarif` varchar(20) NOT NULL,
  `status` char(1) NOT NULL,
  `tanggal_update` datetime NOT NULL,
  `user_update` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `m_elektro`
--

INSERT INTO `m_elektro` (`id`, `nama`, `tarif`, `status`, `tanggal_update`, `user_update`, `created_at`, `updated_at`) VALUES
(1, 'Layanan Elektro', '300000', '0', '2021-03-30 02:18:54', 'Admin', '2021-03-25 14:15:11', '2021-03-29 12:18:54');

-- --------------------------------------------------------

--
-- Table structure for table `m_fisik`
--

CREATE TABLE `m_fisik` (
  `id` bigint(20) NOT NULL,
  `nama` varchar(128) NOT NULL,
  `tarif` varchar(20) NOT NULL,
  `status` char(1) NOT NULL,
  `tanggal_update` datetime NOT NULL,
  `user_update` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `m_fisik`
--

INSERT INTO `m_fisik` (`id`, `nama`, `tarif`, `status`, `tanggal_update`, `user_update`, `created_at`, `updated_at`) VALUES
(1, 'Fisik Tes', '600000', '0', '2021-04-02 07:08:03', 'Admin', '2021-03-25 14:26:08', '2021-04-01 17:08:03');

-- --------------------------------------------------------

--
-- Table structure for table `m_jenis`
--

CREATE TABLE `m_jenis` (
  `id` bigint(20) NOT NULL,
  `nama` varchar(128) NOT NULL,
  `status` char(1) NOT NULL,
  `tanggal_update` datetime NOT NULL,
  `user_update` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `m_jenis`
--

INSERT INTO `m_jenis` (`id`, `nama`, `status`, `tanggal_update`, `user_update`, `created_at`, `updated_at`) VALUES
(1, 'DUMMY ZZZ', '1', '2021-03-30 02:24:36', 'Admin', '2021-03-25 15:57:11', '2021-03-29 12:24:36');

-- --------------------------------------------------------

--
-- Table structure for table `m_jenisbarang`
--

CREATE TABLE `m_jenisbarang` (
  `id` int(11) NOT NULL,
  `nama_jenis` varchar(128) NOT NULL,
  `keterangan` varchar(512) NOT NULL,
  `status` char(1) NOT NULL,
  `tanggal_update` datetime NOT NULL,
  `user_update` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `m_jenisbarang`
--

INSERT INTO `m_jenisbarang` (`id`, `nama_jenis`, `keterangan`, `status`, `tanggal_update`, `user_update`, `created_at`, `updated_at`) VALUES
(1, 'ATK', 'Perlengkapan Alat Tulis Kantor', '1', '2021-07-02 09:29:02', 'Admin', '2021-07-01 23:50:17', '2021-07-02 02:29:02'),
(2, 'Elektronik', 'Perlengkapan Elektronik', '1', '2021-07-02 09:28:43', 'Admin', '2021-07-02 00:00:06', '2021-07-02 02:28:43'),
(3, 'Aset Terdepresiasi', 'Buang uang', '0', '2021-07-05 07:29:35', 'Admin', '2021-07-05 00:29:35', '2021-07-07 20:28:45'),
(4, 'Aset Tetap', 'ket', '1', '2021-07-08 03:28:37', 'Admin', '2021-07-07 20:28:37', '2021-07-07 20:28:37');

-- --------------------------------------------------------

--
-- Table structure for table `m_karyawan`
--

CREATE TABLE `m_karyawan` (
  `id` bigint(20) NOT NULL,
  `id_unit` int(11) NOT NULL,
  `nama_unit` varchar(128) NOT NULL,
  `nip` varchar(25) NOT NULL,
  `nik` varchar(25) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `telp` varchar(20) NOT NULL,
  `email` varchar(30) NOT NULL,
  `jabatan` varchar(20) NOT NULL,
  `status` char(1) NOT NULL,
  `tanggal_update` datetime NOT NULL,
  `user_update` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `m_karyawan`
--

INSERT INTO `m_karyawan` (`id`, `id_unit`, `nama_unit`, `nip`, `nik`, `nama`, `alamat`, `telp`, `email`, `jabatan`, `status`, `tanggal_update`, `user_update`, `created_at`, `updated_at`) VALUES
(1, 1, 'Klinik Pratama', '155150407111052', '155150407111052', 'Mohammad Alfan Iqbal Aknaf', 'Jurangpelen 02/16 Bulusari Gempol Pasuruan', '081334744293', 'mohalfan8@gmail.com', 'Staff IT', '1', '2021-07-18 02:01:35', 'Admin', '2021-03-26 16:37:32', '2021-07-17 19:01:35'),
(2, 1, 'Klinik Pratama', '202101', '6474031208950002', 'Obby Ilham', 'Jl. Gn agung 3 Gg mawar no 1, sumbersari', '081251000655', 'obbyilham30@gmail.com', 'Staff Ahli', '1', '2021-07-12 03:40:21', 'Admin', '2021-07-07 20:32:02', '2021-07-11 20:40:21'),
(3, 1, 'Klinik Pratama', '3514122805970003', '3514122805970003', 'Mohammad Alfan', 'Jurangpelen 02/16 Gg. Cempaka Putih, Bulusari, Gempol', '08819072350', 'mohalfan10@gmail.com', 'Staff IT', '1', '2021-07-18 02:06:20', 'Admin', '2021-07-17 19:06:20', '2021-07-17 19:06:20');

-- --------------------------------------------------------

--
-- Table structure for table `m_lab`
--

CREATE TABLE `m_lab` (
  `id` bigint(20) NOT NULL,
  `nama` varchar(128) NOT NULL,
  `tarif` varchar(20) NOT NULL,
  `status` char(1) NOT NULL,
  `tanggal_update` datetime NOT NULL,
  `user_update` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `keterangan` varchar(100) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `m_lab`
--

INSERT INTO `m_lab` (`id`, `nama`, `tarif`, `status`, `tanggal_update`, `user_update`, `created_at`, `updated_at`, `keterangan`) VALUES
(1, 'Darah Lengkap', '95000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-07-20 20:26:22', '-'),
(2, 'Darah Rutin', '80000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(3, 'Hemoglobin', '50000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-06-28 13:27:32', '-'),
(4, 'Lekosit', '50000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(5, 'Hitung Jenis', '55000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(6, 'LED', '45000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(7, 'Trombosit', '55000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(8, 'Hematrokit', '45000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(9, 'Eritrosit', '45000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(10, 'Eosinopil', '55000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(11, 'Retikulosit', '120000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(12, 'Gol Darah ABO', '70000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(13, 'Gol Darah ABO Rhesus', '70000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(14, 'Wkt Perdarahan (BT)', '50000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(15, 'Wkt Perdarahan (CT)', '50000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(16, 'Protrombin Time (PT)', '250000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(17, 'APTT', '180000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(18, 'INR', '250000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(19, 'Fibrinogen', '270000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(20, 'Viskositas Darah', '120000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(21, 'Viskositas Plasma', '120000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(22, 'Serum Iron', '165000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(23, 'TIBC', '195000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(24, 'Ferritin', '310000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(25, 'Agregasi Trombosit (TAT)', '270000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(26, 'Sel LE', '120000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(27, 'Malaria', '90000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(28, 'Rumple Leede', '50000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(29, 'D-Dimer', '600000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(30, 'ICT Malaria', '425000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(31, 'Urin Lengkap', '70000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(32, 'Sedimen', '50000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(33, 'Protein / Albumin Urin', '30000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(34, 'Glukosa Urin', '30000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(35, 'Bilirubin Urin', '30000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(36, 'Keton / Aseton Urin', '22000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(37, 'Berat Jenis', '50000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(38, 'Protein esbach', '68000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(39, 'Tes Kehamilan', '93000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(40, 'Faeces Rutin', '85000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(41, 'Darah Samar / Bensidin', '150000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(42, 'Pencernaan', '98000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(43, 'Amphetamine', '90000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(44, 'Metamphetamine', '90000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(45, 'Cannabinoid', '90000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(46, 'Benzodiazepine', '90000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(47, 'Morphin', '90000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(48, 'Cocaine', '90000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(49, 'Barbiturat', '90000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(50, 'OPIATE', '90000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(51, 'SGOT', '60000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-06-28 14:05:09', NULL),
(52, 'SGPT', '60000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(53, 'Gamma GT', '100000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(54, 'Alkali Phospatase', '95000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(55, 'Bilirubin Total', '75000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(56, 'Bilirubin Direct', '75000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(57, 'Bilirubin Indirect', '75000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(58, 'Albumin', '80000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(59, 'Globulin', '90000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(60, 'Total Protein', '80000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(61, 'Lemak Lengkap', '250000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(62, 'Cholesterol Total', '50000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(63, 'Trigleserida', '70000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(64, 'HDL', '67000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(65, 'LDL. Cholesterol Direk', '90000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(66, 'CPK/CK', '180000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(67, 'CK MB', '390000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(68, 'BUN', '60000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(69, 'Kreatinin', '60000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(70, 'Asam Urat', '60000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(71, 'Ureum', '60000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(72, 'Kreatinin Urin', '60000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(73, 'Creatinin Clearance', '150000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(74, 'Glukosa Puasa', '40000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(75, 'Glukosa 2 Jam PP', '40000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(76, 'GTT (Tes Toleransi)', '150000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(77, 'HBA 1c', '200000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(78, 'Glukosa Darah Sewaktu', '40000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(79, 'Lipase', '250000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(80, 'Amilase', '250000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(81, 'Natrium Urin', '120000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(82, 'Kalium Urin', '120000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(83, 'Chlorida Urin', '120000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(84, 'Natrium (Na)', '120000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(85, 'Kalium (K)', '150000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(86, 'Clorida (Cl)', '120000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(87, 'Calsium (Ca)', '120000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(88, 'Ca (Ionized)', '315000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(89, 'Magnesium', '104000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(90, 'HBs Ag', '160000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(91, 'Anti HBs', '210000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(92, 'Anti HBs Titer', '407000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(93, 'IgG Anti Toxoplasma', '310000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(94, 'IgM Anti Toxoplasma', '310000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(95, 'IgG Anti Rubella', '315000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(96, 'IgM Anti Rubella', '390000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(97, 'IgG Anti CMV', '330000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(98, 'IgM Anti CMV', '409000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(99, 'TPHA', '170000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(100, 'VDRL', '100000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(101, 'CRP Kualitatif', '200000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(102, 'CRP Kuantitatif', '280000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(103, 'Rhematoid Faktor (RF) Kualitatif', '198000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(104, 'Rhematoid Faktor (RF) Kuantatif', '220000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(105, 'ASTO Kualitatif', '140000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(106, 'ASTO Kuantitatif', '253000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(107, 'WIDAL', '115000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(108, 'Tubex TF/IgM Salmonellathypi', '300000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(109, 'Anti M. TBC (ICT TBC)', '290000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(110, 'DHF RAPID', '480000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(111, 'CEA', '310000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(112, 'PSA TOTAL', '400000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(113, 'T-3', '295000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(114, 'T-4', '295000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(115, 'TSH-s', '265000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(116, 'Free-T-4', '320000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(117, 'Free T-3', '380000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(118, 'Preparat Gram', '87000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(119, 'Preparat GO', '87000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(120, 'Preparat Jamur/Spora', '87000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(121, 'Preparat Trichomonas', '87000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(122, 'PREPARAT BTA (SPS)', '170000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(123, 'PREPARAT BTA I', '65000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(124, 'PREPARAT BTA II', '105000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(125, 'PREPARAT BTA III', '170000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(126, 'ANALISA SPERMA', '240000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(127, 'PAPSMEAR', '335000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(128, 'CYTOLOGI URINE', '600000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(129, 'ANALISA LCS', '550000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(130, 'ANALISA CAIRAN PLEURA', '550000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(131, 'CYTOLOGI PLEURA', '600000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(132, 'CYTOLOGI SPUTUM', '600000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(133, 'VAKSIN HEPATITIS B (3 PACK)', '600000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(134, 'PATOLOGI JAR. KECIL', '450000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(135, 'PATOLOGI JAR. SEDANG', '600000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(136, 'PATOLOGI JAR. BESAR', '800000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(137, 'DIGOXIN', '750000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(138, 'CARBAMAZEPIN', '2166000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(139, 'PHENOL BARBITAL', '3233000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(140, 'PHENITOIN / DILANTIN', '1530000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(141, 'DEPACOTE', '2000000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(142, 'ALCOHOL', '275000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(143, 'Paket Hapusan Darah', '200000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(144, 'Saturasi Transferin', '483000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(145, 'Tes Coombs', '512000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(146, 'VIT B-12', '1182000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(147, 'HB elektroforesa', '600000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(148, 'Trombotest Owren', '250000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(149, 'Asam Folat', '1187000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(150, 'CD 4', '310000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(151, 'CD 4-CD 8', '580000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(152, 'G-6PD', '242000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(153, 'AT II', '722000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(154, 'ANTIBODI TROMOSIT', '200000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(155, 'TROMBINE TIME', '360000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(156, 'FAKTOR VIII', '700000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(157, 'FAKTOR IX', '720000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(158, 'PROTEIN S', '1267000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(159, 'PROTEIN C', '1267000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(160, 'BILE ACID', '820000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(161, 'TTT', '150000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(162, 'Cholinestrase', '160000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(163, 'Protein elektroforesa', '416000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(164, 'Small Dense LDL', '320000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(165, 'Total Lipid', '100000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(166, 'Lippoprotein (a)', '371000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(167, 'CHOL APO A-1', '320000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(168, 'CHOL APO B', '330000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(169, 'LDH', '130000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(170, 'GLDH', '660000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(171, 'Homocystein', '946000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(172, 'NT-PRO BNP', '735000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(173, 'Troponin T', '450000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(174, 'Troponin I', '520000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(175, 'Acid phospatase', '310000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(176, 'Insulin', '450000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(177, 'Amilase Pankreatik', '320000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(178, 'Cystatin C', '365000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(179, 'Fruktosamin', '1320000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(180, 'ALFA HBDH', '160000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(181, 'Keton darah', '100000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(182, 'Fosfor Anorganik', '123000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(183, 'ProCalcitonin', '700000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(184, 'Mikro albumin urin', '185000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(185, 'BENCE JONES', '70000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(186, 'Hbs Ag ( TITER )', '450000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(187, 'Anti HAV', '470000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(188, 'Anti HCV', '450000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(189, 'Anti HBc', '350000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(190, 'HBe Ag', '450000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(191, 'Anti HBe', '583000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(192, 'IgM Anti HAV', '465000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(193, 'IgM Anti HBc', '570000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(194, 'IgM Anti HCV', '620000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(195, 'NS 1 Antigen (Rapid)', '400000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-09-05 03:06:48', 'Bahaya'),
(196, 'IgG Toxo Aviditas', '620000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(197, 'IgG Anti HSV2', '325000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(198, 'IgM Anti HSV2', '325000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(199, 'IgG Anti HSV1', '351000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(200, 'IgM Anti HSV1', '351000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(201, 'IgM', '521000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(202, 'IgG', '521000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(203, 'IgA', '500000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(204, 'IgG Anti Clamyda', '650000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(205, 'IgM Anti Clamyda', '650000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(206, 'Anti HIV', '465000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(207, 'IgM Mycoplasma', '1365000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(208, 'IgG Mycoplasma', '1365000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(209, 'IgG CMVAviditas', '600000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(210, 'Anti-ds DNA', '545000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(211, 'ACA IgG', '637000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(212, 'ACA IgM', '637000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(213, 'hs. CRP', '285000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(214, 'Seramoeba', '415000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(215, 'IgG Helicobacter Pylori', '480000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(216, 'IgM Helicobacter Pylori', '520000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(217, 'ANA TEST', '550000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(218, 'C-3 Complemen', '500000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(219, 'C-4 Complemen', '500000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(220, 'Ca-19-9 (Pancreas)', '620000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(221, 'NSE (Lung, Brain)', '650000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(222, 'Squamos Cell Ca/SCC', '650000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(223, 'Ca 125 (Ovarium)', '600000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(224, 'Ca 15-3 (Breast)', '550000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(225, 'Ca 72-4', '900000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(226, 'Free PSA', '750000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(227, 'Ratio PSA', '875000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(228, 'CYFRA 21.1 (Lung)', '670000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(229, 'AFP', '320000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(230, 'PAP (Pros. Ac. Phos)', '355000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(231, 'LH', '330000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(232, 'FSH', '350000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(233, 'PROLAKTIN', '350000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(234, 'TESTOSTERON', '420000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(235, 'ESTRADIOL', '450000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(236, 'PROGRESTERON', '450000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(237, 'C-PEPTIDE', '440000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(238, 'B HCG Kuantitatif', '440000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(239, 'IgF-1', '1300000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(240, 'DHEA S', '1600000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(241, 'Cortisol pagi', '460000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(242, 'Cortisol sore', '460000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(243, 'Growth Hormon Exero', '793000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(244, 'Growth Hormon Basal', '793000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(245, 'T3 ', '467000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(246, 'T-UPTAKE', '565000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(247, 'Thyroglobulin Ag', '866000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(248, 'Thyroglobulin Ab', '640000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(249, 'IPTH', '950000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(250, 'IgE Rast Daging Ayam', '612000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(251, 'IgE Rast Ikan', '612000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(252, 'IgE Rast Udang', '612000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(253, 'IgE Rast Kerang', '612000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(254, 'IgE Rast Susu Sapi', '612000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(255, 'IgE Rast kacang', '612000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(256, 'IgE Rast Coklat', '612000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(257, 'IgE Rast Putih Telur', '612000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(258, 'IgE Rast KN. Telur', '612000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(259, 'IgE Rast Debu Rumah', '612000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(260, 'IgE Total', '325000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(261, 'IgE ATOPY', '1850000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(262, 'Anti M. TBC (PCR)', '800000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-09-05 02:43:49', 'Hasil Swab PCR'),
(263, 'Salmonella Thypi (PCR)', '800000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(264, 'HBV-DNA Kuantitatif', '3300000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(265, 'HCV-RNA PCR Kuantitatif', '3300000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(266, 'HCV-RNA Genotyping', '4300000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(267, 'Kultur Urin', '450000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(268, 'Kultur Faeces', '450000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(269, 'Kultur Darah', '450000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(270, 'Kultur Gall', '450000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(271, 'Kultur Pus', '450000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(272, 'Kultur Sputum', '450000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(273, 'Kultur Usap Tenggorok', '450000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(274, 'Kultur Sekret', '520000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(275, 'Kultur Cairan Pluera', '520000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(276, 'Kultur BTA', '650000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(277, 'Kultur Jamur +', '800000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(278, 'Resistensi', '800000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(279, 'Kultur Liquor', '450000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(280, 'Kultur usap sekret uretra', '450000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(281, 'Rectal Swab', '150000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(282, 'Kultur MO Aerob', '450000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(283, 'Kultur MO Anaerob', '550000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(284, 'Kultur sekret Vagina', '450000', '1', '2021-04-29 18:05:00', 'Admin', '2021-04-29 04:00:00', '2021-04-29 04:05:00', ''),
(285, 'Screening Covid 19 - Rapid Antibody', '100000', '1', '2021-06-02 08:06:13', 'Admin', '2021-06-01 18:06:13', '2021-06-01 18:06:13', ''),
(286, 'Screening Covid 19 - Rapid Antigen', '190000', '1', '2021-06-02 08:06:40', 'Admin', '2021-06-01 18:06:40', '2021-08-12 23:44:58', 'Isoman'),
(287, 'Screening Covid 19 - Swab PCR', '850000', '1', '2021-06-02 08:07:02', 'Admin', '2021-06-01 18:07:02', '2021-06-01 18:07:02', '');

-- --------------------------------------------------------

--
-- Table structure for table `m_perujuk`
--

CREATE TABLE `m_perujuk` (
  `id` bigint(20) NOT NULL,
  `id_jenis` bigint(20) NOT NULL,
  `nama` varchar(128) NOT NULL,
  `pic` varchar(50) NOT NULL,
  `telp` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `alamat` varchar(128) NOT NULL,
  `keterangan` varchar(128) NOT NULL,
  `marketing` varchar(50) NOT NULL,
  `persen_umum` int(11) NOT NULL,
  `persen_khusus` int(11) NOT NULL,
  `persen_marketing` int(11) NOT NULL,
  `status` varchar(20) NOT NULL,
  `tanggal_update` datetime NOT NULL,
  `user_update` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `m_perujuk`
--

INSERT INTO `m_perujuk` (`id`, `id_jenis`, `nama`, `pic`, `telp`, `email`, `alamat`, `keterangan`, `marketing`, `persen_umum`, `persen_khusus`, `persen_marketing`, `status`, `tanggal_update`, `user_update`, `created_at`, `updated_at`) VALUES
(1, 1, 'Tes', 'Mohammad Alfan Iqbal Aknaf', '08819072350', 'mohalfan8@gmail.com', 'Jurangpelen 02/16 Bulusari Gempol Pasuruan', 'Tes Keterangan', 'Alfan', 50, 30, 20, '1', '2021-04-04 07:25:05', 'Admin', '2021-03-25 16:53:04', '2021-04-03 17:25:05'),
(2, 1, 'Perujuk Baru', 'Mohammad Alfan', '0895317169009', 'mohalfan10@gmail.com', 'Gempol, Pasuruan', 'Coba aja', 'Lorem', 0, 0, 0, '1', '2021-08-27 09:58:13', 'Admin', '2021-08-27 02:58:13', '2021-08-27 02:58:13');

-- --------------------------------------------------------

--
-- Table structure for table `m_perusahaan`
--

CREATE TABLE `m_perusahaan` (
  `id` bigint(20) NOT NULL,
  `logo` varchar(50) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `telp` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `website` varchar(50) NOT NULL,
  `direktur` varchar(50) NOT NULL,
  `status` char(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `m_perusahaan`
--

INSERT INTO `m_perusahaan` (`id`, `logo`, `nama`, `alamat`, `telp`, `email`, `website`, `direktur`, `status`, `created_at`, `updated_at`) VALUES
(2, 'logocaya.png', 'Ideplex', 'Sidoarjo', '081334744293', 'ideplex@gmail.com', 'ideplex.com', 'Jaka Abdillah', '1', '2021-03-26 15:32:10', '2021-03-29 10:43:41');

-- --------------------------------------------------------

--
-- Table structure for table `m_radio`
--

CREATE TABLE `m_radio` (
  `id` bigint(20) NOT NULL,
  `nama` varchar(128) NOT NULL,
  `tarif` varchar(20) NOT NULL,
  `status` char(1) NOT NULL,
  `keterangan` varchar(100) DEFAULT NULL,
  `tanggal_update` datetime NOT NULL,
  `user_update` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `m_radio`
--

INSERT INTO `m_radio` (`id`, `nama`, `tarif`, `status`, `keterangan`, `tanggal_update`, `user_update`, `created_at`, `updated_at`) VALUES
(1, 'Tes Radiologi Edited', '800000', '0', NULL, '2021-03-26 12:06:17', 'Admin', '2021-03-25 13:58:36', '2021-03-25 22:06:17'),
(2, 'Tes Radiologi Edit', '800000', '0', 'Tes hasil radiologi', '2021-03-26 03:59:15', 'Admin', '2021-03-25 13:58:36', '2021-06-11 16:09:49'),
(3, 'Tes Radiologi Edit', '800000', '0', NULL, '2021-03-26 03:59:15', 'Admin', '2021-03-25 13:58:36', '2021-03-25 22:14:07'),
(4, 'Tes Radiologi Edit', '800000', '0', NULL, '2021-03-26 03:59:15', 'Admin', '2021-03-25 13:58:36', '2021-03-25 13:59:20'),
(5, 'Tes Radiologi Edit', '800000', '0', NULL, '2021-03-26 03:59:15', 'Admin', '2021-03-25 13:58:36', '2021-03-25 13:59:20'),
(6, 'Tes Radiologi Edit', '800000', '0', NULL, '2021-03-26 03:59:15', 'Admin', '2021-03-25 13:58:36', '2021-03-25 22:14:10'),
(7, 'Tes Radiologi Edit', '800000', '0', NULL, '2021-03-26 03:59:15', 'Admin', '2021-03-25 13:58:36', '2021-03-25 13:59:20'),
(8, 'Tes Radiologi Edit', '800000', '0', NULL, '2021-03-26 03:59:15', 'Admin', '2021-03-25 13:58:36', '2021-03-25 13:59:20'),
(9, 'Tes Radiologi Edit', '800000', '1', NULL, '2021-03-26 03:59:15', 'Admin', '2021-03-25 13:58:36', '2021-03-25 13:59:20'),
(10, 'Tes Radiologi Edit', '800000', '0', NULL, '2021-03-26 03:59:15', 'Admin', '2021-03-25 13:58:36', '2021-03-25 13:59:20'),
(12, 'Tes Radiologi Edit', '800000', '1', NULL, '2021-03-26 03:59:15', 'Admin', '2021-03-25 13:58:36', '2021-03-25 13:59:20');

-- --------------------------------------------------------

--
-- Table structure for table `m_unit`
--

CREATE TABLE `m_unit` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode` int(11) NOT NULL,
  `nama_unit` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` char(1) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_update` datetime NOT NULL,
  `user_update` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `m_unit`
--

INSERT INTO `m_unit` (`id`, `kode`, `nama_unit`, `status`, `last_update`, `user_update`, `created_at`, `updated_at`) VALUES
(1, 1, 'Klinik Pratama', '1', '2021-07-10 02:07:27', 'Admin', '2021-07-09 19:07:27', '2021-07-09 19:07:27');

-- --------------------------------------------------------

--
-- Table structure for table `m_vendor`
--

CREATE TABLE `m_vendor` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_vendor` varchar(512) COLLATE utf8mb4_unicode_ci NOT NULL,
  `npwp` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` varchar(512) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_telp` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(512) COLLATE utf8mb4_unicode_ci NOT NULL,
  `website` varchar(512) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_kontrak` varchar(512) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kontrak` varchar(512) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_pic` varchar(512) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telp_pic` varchar(512) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_pic` varchar(512) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` char(1) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_update` datetime NOT NULL,
  `user_update` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `m_vendor`
--

INSERT INTO `m_vendor` (`id`, `kode`, `nama_vendor`, `npwp`, `alamat`, `no_telp`, `email`, `website`, `nomor_kontrak`, `jenis_kontrak`, `nama_pic`, `telp_pic`, `email_pic`, `status`, `tanggal_update`, `user_update`, `created_at`, `updated_at`) VALUES
(1, 'V201', 'MITSUBISHI MOTOR', '21.0141.11.2021-21', 'JL Gajah Mada', '(0331) 22401', 'mitsubishi.ind@gmail.com', 'mitsubishimobil.com', '091-2021-04-23', 'KONTRAK KSO', 'RENDY', '089139014192', 'rendy.nugrah@gmail.com', '1', '2021-07-07 03:52:26', 'Admin', '2021-07-06 20:52:26', '2021-07-06 20:52:26'),
(2, 'V202', 'SENYUM MEDIA', '9140121.02902/1-01-2021', 'JL Kalimantan', '0331-29941', 'senyummedia@gmail.com', 'senyum.com', '980-013-2021-03', 'TETAP', 'DEDI MARYUDI', '089120312', 'dedimaryudi@gmail.com', '0', '2021-07-08 03:27:54', 'Admin', '2021-07-07 20:27:38', '2021-07-07 20:28:03');

-- --------------------------------------------------------

--
-- Table structure for table `pasien`
--

CREATE TABLE `pasien` (
  `id` bigint(20) NOT NULL,
  `nrm` varchar(20) NOT NULL,
  `ktp` varchar(20) NOT NULL,
  `sebutan` varchar(20) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `jk` char(1) NOT NULL,
  `tempat_lahir` varchar(20) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `umur` varchar(5) NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `provinsi` varchar(20) NOT NULL,
  `kota` varchar(20) NOT NULL,
  `kecamatan` varchar(20) NOT NULL,
  `kelurahan` varchar(20) NOT NULL,
  `telp` varchar(20) DEFAULT NULL,
  `hp` varchar(20) DEFAULT NULL,
  `email` varchar(30) NOT NULL,
  `pekerjaan` varchar(20) NOT NULL,
  `pendidikan` varchar(50) NOT NULL,
  `agama` varchar(10) NOT NULL,
  `istri` varchar(50) NOT NULL,
  `suami` varchar(50) NOT NULL,
  `ayah` varchar(50) NOT NULL,
  `ibu` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pasien`
--

INSERT INTO `pasien` (`id`, `nrm`, `ktp`, `sebutan`, `nama`, `jk`, `tempat_lahir`, `tanggal_lahir`, `umur`, `alamat`, `provinsi`, `kota`, `kecamatan`, `kelurahan`, `telp`, `hp`, `email`, `pekerjaan`, `pendidikan`, `agama`, `istri`, `suami`, `ayah`, `ibu`, `created_at`, `updated_at`) VALUES
(1, '155150407111052', '3514122805970003', 'Tuan', 'Mohammad Alfan Iqbal Aknaf', 'L', 'Pasuruan', '1997-05-28', '23', 'Jurangpelen 02/16 Gg. Cempaka Putih', 'Jawa Timur', 'Kabupaten Pasuruan', 'Gempol', 'Bulusari', '0343859532', '08819072350', 'mohalfan8@gmail.com', 'Ngopi', 'S1', 'Islam', '-', '-', 'MyDaddy', 'MyMommy', '2021-04-02 12:56:18', '2021-07-22 04:25:30'),
(2, '15432534', '354345', 'Tuan', 'becakmalek', 'L', 'pasuruan', '2003-08-10', '17', 'jurangpelen', 'Jawa Timur', 'Kabupaten Pasuruan', 'Gempol', 'Bulusari', '', '081334744293', 'becakmalek@gmail.com', 'Sekolah', 'SMA', 'Islam', '-', '-', 'dad', 'mom', '2021-04-03 16:32:01', '2021-04-03 16:32:01'),
(10, '5325435', '34534534', 'Tuan', 'becakmalek', 'L', 'pasuruan', '2003-08-10', '17', 'jurangpelen', 'Jawa Timur', 'Kabupaten Pasuruan', 'Gempol', 'Bulusari', '081334744293', '', 'becakmalek@gmail.com', 'Sekolah', 'SMA', 'Islam', '-', '-', 'dad', 'mom', '2021-04-03 17:12:03', '2021-04-03 17:12:03'),
(11, 'A11', '3514122805970005', 'Sdr', 'Becak Malek', 'L', 'Pasuruan', '1997-05-28', '23', 'Jurangpelen 02/16 Gg. Cempaka Putih', 'Jawa Timur', 'Kabupaten Pasuruan', 'Gempol', 'Bulusari', '0343859532', '08819072350', 'mohalfan10@gmail.com', 'Seadanya', 'S1', 'Islam', '-', '-', 'Dad', 'Mom', '2021-04-07 19:38:25', '2021-04-07 19:38:25'),
(12, 'A12', '3514122205980003', 'Sdr', 'Tes', 'L', 'Pasuruan', '1998-05-22', '22', 'Jurangpelen 02/16 Bulusari Gempol Pasuruan', 'Jawa Timur', 'Kabupaten Pasuruan', 'Gempol', 'Bulusari', '0343859532', '081234567890', 'mohalfan10@gmail.com', 'Seadanya', 'S1', 'Islam', '-', '-', 'Bapak', 'Ibuk', '2021-04-13 17:46:45', '2021-04-13 17:46:46'),
(13, 'A13', '3514122805970003', 'Sdr', 'Mohammad Alfan Iqbal Aknaf', 'L', 'Pasuruan', '1997-05-28', '23', 'Jurangpelen 02/16 Gg. Cempaka Putih', 'Jawa Timur', 'Kabupaten Pasuruan', 'Gempol', 'Bulusari', '0343859532', '08819072350', 'mohalfan8@gmail.com', 'Lepas', 'S1', 'Islam', '-', '-', 'Khoirudin', 'Nor Faizah', '2021-04-14 01:35:40', '2021-04-14 01:36:39'),
(23, 'A23', '3514122805970003', 'Sdr', 'becakmalek', 'L', 'pasuruan', '1997-05-10', '24', 'jurangpelen', 'Jawa Timur', 'Kabupaten Pasuruan', 'Gempol', 'Bulusari', '0343859532', '08819072350', 'becakmalek@gmail.com', 'Sekolah', 'S1', 'Islam', '-', '-', 'dad', 'mom', '2021-05-09 18:33:21', '2021-05-09 18:33:21'),
(24, 'A24', '', '', 'Mohammad Alfan Iqbal Aknaf', '', '', '1970-01-01', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2021-05-09 18:45:57', '2021-05-09 18:45:57'),
(25, 'A25', '', '', 'Mohammad Alfan Iqbal Aknaf', '', '', '1970-01-01', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2021-05-09 18:55:52', '2021-05-09 18:55:52'),
(26, 'A26', '', '', '', '', '', '1970-01-01', '', '', '[\"\"]', '[\"\"]', '[\"\"]', '[\"\"]', '', '', '', '', '', '', '', '', '', '', '2021-05-20 16:43:36', '2021-07-22 04:30:39'),
(27, 'A27', '', '', '', '', '', '1970-01-01', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2021-05-20 16:44:09', '2021-05-20 16:44:09'),
(28, 'A28', '', '', '', '', '', '1970-01-01', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2021-05-20 16:48:00', '2021-05-20 16:48:00'),
(29, 'A29', '', '', 'becakmalek', '', '', '1970-01-01', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2021-06-29 12:47:43', '2021-06-29 12:47:43'),
(30, 'A30', '', '', 'tes', '', '', '1970-01-01', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2021-06-29 12:50:56', '2021-06-29 12:50:56'),
(31, 'A31', '', '', 'alfan', '', '', '1970-01-01', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2021-06-29 12:52:52', '2021-06-29 12:52:52'),
(32, 'A32', '', '', 'Alfan New', '', '', '1970-01-01', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2021-07-22 04:26:48', '2021-07-22 04:26:48');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id` bigint(20) NOT NULL,
  `id_pendaftaran` bigint(20) NOT NULL,
  `kwitansi` varchar(20) NOT NULL,
  `tanggal_bayar` date NOT NULL,
  `jenis_bayar` varchar(15) NOT NULL,
  `bank` varchar(10) NOT NULL,
  `referensi` varchar(20) NOT NULL,
  `nilai` varchar(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id`, `id_pendaftaran`, `kwitansi`, `tanggal_bayar`, `jenis_bayar`, `bank`, `referensi`, `nilai`, `created_at`, `updated_at`) VALUES
(1, 1, '1', '2021-06-27', 'Tunai', '', '', '6800000', '2021-06-26 22:14:01', '2021-06-26 22:14:01'),
(2, 2, '2', '2021-06-29', 'Tunai', '', '', '155000', '2021-06-28 14:59:32', '2021-06-28 14:59:32'),
(3, 4, '3', '2021-06-30', 'Tunai', '', '', '95000', '2021-06-29 12:55:25', '2021-06-29 12:55:25'),
(4, 5, '4', '2021-07-21', 'Tunai', '', '', '295000', '2021-07-20 19:08:29', '2021-07-20 19:08:29'),
(5, 6, '5', '2021-07-21', 'Tunai', '', '', '100000', '2021-07-21 02:25:11', '2021-07-21 02:25:11'),
(6, 8, '6', '2021-07-21', 'Tunai', '', '', '150000', '2021-07-21 02:52:24', '2021-07-21 02:52:24'),
(7, 8, '7', '2021-07-21', 'Piutang', '', '', '200000', '2021-07-21 02:52:24', '2021-07-21 02:52:24'),
(8, 9, '8', '2021-07-21', 'Tunai', '', '', '167500', '2021-07-21 03:16:20', '2021-07-21 03:16:20'),
(9, 9, '9', '2021-07-21', 'Tunai', '', '', '150000', '2021-07-21 03:16:20', '2021-07-21 03:16:20'),
(10, 9, '10', '2021-07-21', 'Tunai', '', '', '150000', '2021-07-21 03:16:20', '2021-07-21 03:16:20'),
(11, 10, '11', '2021-07-22', 'Tunai', '', '', '800000', '2021-07-21 18:51:46', '2021-07-21 18:51:46'),
(12, 12, '12', '2021-08-06', 'Tunai', '', '', '145500', '2021-08-05 23:29:37', '2021-08-05 23:29:37'),
(13, 13, '13', '2021-08-13', 'Tunai', '', '', '400000', '2021-08-12 23:18:30', '2021-08-12 23:18:30'),
(14, 14, '14', '2021-08-27', 'Tunai', '', '', '95000', '2021-08-27 02:58:55', '2021-08-27 02:58:55'),
(15, 15, '15', '2021-09-04', 'Tunai', '', '', '850000', '2021-09-04 03:15:47', '2021-09-04 03:15:47'),
(16, 16, '16', '2021-09-04', 'Tunai', '', '', '800000', '2021-09-04 03:16:57', '2021-09-04 03:16:57'),
(17, 17, '17', '2021-09-06', 'Tunai', '', '', '895000', '2021-09-06 00:06:38', '2021-09-06 00:06:38'),
(18, 18, '18', '2021-09-06', 'Tunai', '', '', '895000', '2021-09-06 00:12:01', '2021-09-06 00:12:01'),
(19, 19, '19', '2021-09-06', 'Tunai', '', '', '975000', '2021-09-06 01:21:39', '2021-09-06 01:21:39'),
(20, 20, '20', '1970-01-01', 'Transfer', 'BCA', '654321', '150000', '2021-09-09 04:56:11', '2021-09-10 00:32:12'),
(26, 21, '26', '2021-09-15', 'Tunai', '', '', '6650000', '2021-09-14 20:40:28', '2021-09-14 20:40:28'),
(27, 25, '27', '2021-09-30', 'Tunai', '', '', '135500', '2021-09-29 20:16:01', '2021-09-29 20:16:01'),
(28, 26, '28', '2021-10-05', 'Tunai', '', '', '95000', '2021-10-04 18:48:39', '2021-10-04 18:48:39');

-- --------------------------------------------------------

--
-- Table structure for table `pemeriksaan`
--

CREATE TABLE `pemeriksaan` (
  `id` bigint(20) NOT NULL,
  `id_pendaftaran` bigint(20) NOT NULL,
  `id_layanan` bigint(20) NOT NULL,
  `jenis` varchar(20) NOT NULL,
  `layanan` varchar(50) NOT NULL,
  `tarif` varchar(20) NOT NULL,
  `sub` varchar(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pemeriksaan`
--

INSERT INTO `pemeriksaan` (`id`, `id_pendaftaran`, `id_layanan`, `jenis`, `layanan`, `tarif`, `sub`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Laboratorium', 'Pemeriksaan Alat Lab', '1000000', '1000000', '2021-06-26 22:14:01', '2021-06-26 22:14:01'),
(2, 1, 2, 'Radiologi', 'Tes Radiologi Edit', '800000', '800000', '2021-06-26 22:14:01', '2021-06-26 22:14:01'),
(3, 1, 3, 'Laboratorium', 'Tes Thousand Separator', '5000000', '5000000', '2021-06-26 22:14:01', '2021-06-26 22:14:01'),
(4, 2, 1, 'Laboratorium', 'Darah Lengkap', '95000', '95000', '2021-06-28 14:59:32', '2021-06-28 14:59:32'),
(5, 2, 51, 'Laboratorium', 'SGOT', '60000', '60000', '2021-06-28 14:59:32', '2021-06-28 14:59:32'),
(6, 4, 1, 'Laboratorium', 'Darah Lengkap', '95000', '95000', '2021-06-29 12:55:25', '2021-06-29 12:55:25'),
(7, 5, 1, 'Laboratorium', 'Darah Lengkap', '95000', '95000', '2021-07-20 19:08:29', '2021-07-20 19:08:29'),
(8, 5, 195, 'Laboratorium', 'NS 1 Antigen (Rapid)', '400000', '400000', '2021-07-20 19:08:29', '2021-07-20 19:08:29'),
(9, 6, 286, 'Laboratorium', 'Screening Covid 19 - Rapid Antigen', '190000', '190000', '2021-07-21 02:25:11', '2021-07-21 02:25:11'),
(10, 8, 286, 'Laboratorium', 'Screening Covid 19 - Rapid Antigen', '150000', '150000', '2021-07-21 02:52:24', '2021-07-21 02:52:24'),
(11, 8, 195, 'Laboratorium', 'NS 1 Antigen (Rapid)', '400000', '400000', '2021-07-21 02:52:24', '2021-07-21 02:52:24'),
(12, 9, 286, 'Laboratorium', 'Screening Covid 19 - Rapid Antigen', '150000', '150000', '2021-07-21 03:16:20', '2021-07-21 03:16:20'),
(13, 9, 195, 'Laboratorium', 'NS 1 Antigen (Rapid)', '400000', '400000', '2021-07-21 03:16:20', '2021-07-21 03:16:20'),
(14, 10, 262, 'Laboratorium', 'Anti M. TBC (PCR)', '800000', '800000', '2021-07-21 18:51:46', '2021-07-21 18:51:46'),
(15, 11, 1, 'Laboratorium', 'Darah Lengkap', '95000', '0', '2021-07-30 03:47:15', '2021-07-30 03:47:15'),
(16, 11, 2, 'Laboratorium', 'Darah Rutin', '80000', '0', '2021-07-30 03:47:15', '2021-07-30 03:47:15'),
(17, 12, 1, 'Laboratorium', 'Darah Lengkap', '95000', '85500', '2021-08-05 23:29:36', '2021-08-05 23:29:36'),
(18, 12, 2, 'Laboratorium', 'Darah Rutin', '80000', '60000', '2021-08-05 23:29:37', '2021-08-05 23:29:37'),
(19, 13, 195, 'Laboratorium', 'NS 1 Antigen (Rapid)', '400000', '400000', '2021-08-12 23:18:30', '2021-08-12 23:18:30'),
(20, 14, 1, 'Laboratorium', 'Darah Lengkap', '95000', '95000', '2021-08-27 02:58:55', '2021-08-27 02:58:55'),
(21, 15, 287, 'Laboratorium', 'Screening Covid 19 - Swab PCR', '850000', '850000', '2021-09-04 03:15:47', '2021-09-04 03:15:47'),
(22, 16, 262, 'Laboratorium', 'Anti M. TBC (PCR)', '800000', '800000', '2021-09-04 03:16:57', '2021-09-04 03:16:57'),
(23, 17, 1, 'Laboratorium', 'Darah Lengkap', '95000', '95000', '2021-09-06 00:06:38', '2021-09-06 00:06:38'),
(24, 17, 9, 'Radiologi', 'Tes Radiologi Edit', '800000', '800000', '2021-09-06 00:06:38', '2021-09-06 00:06:38'),
(25, 18, 12, 'Radiologi', 'Tes Radiologi Edit', '800000', '800000', '2021-09-06 00:12:01', '2021-09-06 00:12:01'),
(26, 18, 1, 'Laboratorium', 'Darah Lengkap', '95000', '95000', '2021-09-06 00:12:01', '2021-09-06 00:12:01'),
(27, 19, 9, 'Radiologi', 'Tes Radiologi Edit', '800000', '800000', '2021-09-06 01:21:39', '2021-09-06 01:21:39'),
(28, 19, 2, 'Laboratorium', 'Darah Rutin', '80000', '80000', '2021-09-06 01:21:39', '2021-09-06 01:21:39'),
(29, 19, 1, 'Laboratorium', 'Darah Lengkap', '95000', '95000', '2021-09-06 01:21:39', '2021-09-06 01:21:39'),
(30, 20, 1, 'Laboratorium', 'Fibrinogen', '270000', '250000', '2021-09-09 04:56:11', '2021-09-10 00:32:12'),
(31, 20, 2, 'Laboratorium', 'Eritrosit', '45000', '40000', '2021-09-09 04:56:11', '2021-09-10 00:32:12'),
(40, 21, 0, 'Laboratorium', 'Pemeriksaan Alat Lab', '5000000', '5000000', '2021-09-14 20:40:28', '2021-09-14 20:40:28'),
(41, 21, 0, 'Radiologi', 'Tes Radiologi Edit', '2000000', '2000000', '2021-09-14 20:40:28', '2021-09-14 20:40:28'),
(42, 25, 1, 'Laboratorium', 'Darah Lengkap', '95000', '85500', '2021-09-29 20:16:01', '2021-09-29 20:16:01'),
(43, 25, 3, 'Laboratorium', 'Hemoglobin', '50000', '50000', '2021-09-29 20:16:01', '2021-09-29 20:16:01'),
(44, 26, 1, 'Laboratorium', 'Darah Lengkap', '95000', '95000', '2021-10-04 18:48:39', '2021-10-04 18:48:39');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran`
--

CREATE TABLE `pendaftaran` (
  `id` int(11) NOT NULL,
  `noreg` varchar(20) NOT NULL,
  `tanggal` date NOT NULL,
  `norm` varchar(20) NOT NULL,
  `pasien` varchar(50) NOT NULL,
  `jk` char(1) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `usia` varchar(5) NOT NULL,
  `telp` varchar(20) NOT NULL,
  `alamat` varchar(128) NOT NULL,
  `id_perujuk` bigint(20) NOT NULL,
  `subtotal` varchar(20) NOT NULL,
  `diskon` varchar(20) NOT NULL,
  `total` varchar(20) NOT NULL,
  `bayar` varchar(20) NOT NULL,
  `sisa` varchar(20) NOT NULL,
  `status` varchar(20) NOT NULL,
  `batal` char(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pendaftaran`
--

INSERT INTO `pendaftaran` (`id`, `noreg`, `tanggal`, `norm`, `pasien`, `jk`, `tanggal_lahir`, `usia`, `telp`, `alamat`, `id_perujuk`, `subtotal`, `diskon`, `total`, `bayar`, `sisa`, `status`, `batal`, `created_at`, `updated_at`) VALUES
(1, '1', '2021-06-27', '155150407111052', 'Mohammad Alfan Iqbal Aknaf', 'L', '1997-05-28', '23', '0343859532', 'Jurangpelen 02/16 Gg. Cempaka Putih', 1, '6800000', '0', '6800000', '6800000', '0', 'Lunas', '0', '2021-06-26 22:14:01', '2021-06-26 22:14:01'),
(2, '2', '2021-06-29', '155150407111052', 'Mohammad Alfan Iqbal Aknaf', 'L', '1997-05-28', '23', '0343859532', 'Jurangpelen 02/16 Gg. Cempaka Putih', 1, '155000', '0', '155000', '155000', '0', 'Lunas', '0', '2021-06-28 14:59:32', '2021-06-28 14:59:32'),
(3, '3', '2021-06-30', 'A31', 'alfan', '', '1970-01-01', '', '', '', 1, '13000000', '10', '11700000', '11700000', '0', 'Lunas', '0', '2021-06-29 12:53:42', '2021-06-29 12:53:42'),
(4, '4', '2021-06-30', 'A31', 'alfan', '', '1970-01-01', '', '', '', 1, '95000', '0', '95000', '95000', '0', 'Lunas', '0', '2021-06-29 12:55:25', '2021-06-29 12:55:25'),
(5, '5', '2021-07-21', '155150407111052', 'Mohammad Alfan Iqbal Aknaf', 'L', '1997-05-28', '23', '0343859532', 'Jurangpelen 02/16 Gg. Cempaka Putih', 1, '495000', '0', '495000', '495000', '0', 'Belum Lunas', '0', '2021-07-20 19:08:29', '2021-07-20 19:08:29'),
(6, '6', '2021-07-21', '155150407111052', 'Mohammad Alfan Iqbal Aknaf', 'L', '1997-05-28', '23', '0343859532', 'Jurangpelen 02/16 Gg. Cempaka Putih', 1, '190000', '0', '190000', '100000', '90000', 'Belum Lunas', '0', '2021-07-21 02:25:11', '2021-07-21 02:25:11'),
(7, '7', '2021-07-21', '155150407111052', 'Mohammad Alfan Iqbal Aknaf', 'L', '1997-05-28', '23', '0343859532', 'Jurangpelen 02/16 Gg. Cempaka Putih', 1, '550000', '0', '550000', '250000', '300000', 'Belum Lunas', '1', '2021-07-21 02:32:02', '2021-07-21 02:47:34'),
(8, '8', '2021-07-21', '155150407111052', 'Mohammad Alfan Iqbal Aknaf', 'L', '1997-05-28', '23', '0343859532', 'Jurangpelen 02/16 Gg. Cempaka Putih', 1, '550000', '0', '550000', '350000', '200000', 'Belum Lunas', '0', '2021-07-21 02:52:24', '2021-07-21 02:52:24'),
(9, '9', '2021-07-21', '155150407111052', 'Mohammad Alfan Iqbal Aknaf', 'L', '1997-05-28', '23', '0343859532', 'Jurangpelen 02/16 Gg. Cempaka Putih', 1, '550000', '15', '467500', '467500', '0', 'Lunas', '0', '2021-07-21 03:16:20', '2021-07-21 03:16:20'),
(10, '10', '2021-07-22', '155150407111052', 'Mohammad Alfan Iqbal Aknaf', 'L', '1997-05-28', '23', '0343859532', 'Jurangpelen 02/16 Gg. Cempaka Putih', 1, '800000', '0', '800000', '800000', '0', 'Lunas', '0', '2021-07-21 18:51:46', '2021-07-21 18:51:46'),
(11, '11', '2021-07-30', '155150407111052', 'Mohammad Alfan Iqbal Aknaf', 'L', '1997-05-28', '23', '0343859532', 'Jurangpelen 02/16 Gg. Cempaka Putih', 1, '175000', '100.00', '0', '', '0', 'Lunas', '0', '2021-07-30 03:47:15', '2021-07-30 03:47:15'),
(12, '12', '2021-08-06', '155150407111052', 'Mohammad Alfan Iqbal Aknaf', 'L', '1997-05-28', '23', '0343859532', 'Jurangpelen 02/16 Gg. Cempaka Putih', 1, '175000', '29500', '145500', '145500', '0', 'Lunas', '0', '2021-08-05 23:29:36', '2021-08-05 23:29:36'),
(13, '13', '2021-08-13', 'A11', 'Becak Malek', 'L', '1997-05-28', '23', '0343859532', 'Jurangpelen 02/16 Gg. Cempaka Putih', 1, '400000', '0', '400000', '400000', '0', 'Lunas', '0', '2021-08-12 23:18:30', '2021-08-12 23:18:30'),
(14, '14', '2021-08-06', '155150407111052', 'Mohammad Alfan Iqbal Aknaf', 'L', '1997-05-28', '23', '0343859532', 'Jurangpelen 02/16 Gg. Cempaka Putih', 2, '95000', '0', '95000', '95000', '0', 'Lunas', '0', '2021-08-27 02:58:55', '2021-08-27 02:58:55'),
(15, '15', '2021-09-04', '155150407111052', 'Mohammad Alfan Iqbal Aknaf', 'L', '1997-05-28', '23', '0343859532', 'Jurangpelen 02/16 Gg. Cempaka Putih', 1, '850000', '0', '850000', '850000', '0', 'Lunas', '0', '2021-09-04 03:15:47', '2021-09-04 03:15:47'),
(16, '16', '2021-09-04', '155150407111052', 'Mohammad Alfan Iqbal Aknaf', 'L', '1997-05-28', '23', '0343859532', 'Jurangpelen 02/16 Gg. Cempaka Putih', 1, '800000', '0', '800000', '800000', '0', 'Lunas', '0', '2021-09-04 03:16:57', '2021-09-04 03:16:57'),
(17, '17', '2021-09-06', '155150407111052', 'Mohammad Alfan Iqbal Aknaf', 'L', '1997-05-28', '23', '0343859532', 'Jurangpelen 02/16 Gg. Cempaka Putih', 1, '895000', '0', '895000', '895000', '0', 'Lunas', '0', '2021-09-06 00:06:38', '2021-09-06 00:06:38'),
(18, '18', '2021-09-06', '155150407111052', 'Mohammad Alfan Iqbal Aknaf', 'L', '1997-05-28', '23', '0343859532', 'Jurangpelen 02/16 Gg. Cempaka Putih', 1, '895000', '0', '895000', '895000', '0', 'Lunas', '0', '2021-09-06 00:12:01', '2021-09-06 00:12:01'),
(19, '19', '2021-09-06', '155150407111052', 'Mohammad Alfan Iqbal Aknaf', 'L', '1997-05-28', '23', '0343859532', 'Jurangpelen 02/16 Gg. Cempaka Putih', 2, '975000', '0', '975000', '975000', '0', 'Lunas', '0', '2021-09-06 01:21:39', '2021-09-06 01:21:39'),
(20, '20', '2021-09-10', '155150407111052', 'Mohammad Alfan Iqbal Aknaf', 'L', '1997-05-28', '23', '0343859532', 'Jurangpelen 02/16 Gg. Cempaka Putih', 1, '315000', '25000', '290000', '150000', '140000', 'Belum Lunas', '0', '2021-09-09 04:56:11', '2021-09-10 00:32:12'),
(21, '21', '2021-09-15', '155150407111052', 'Mohammad Alfan Iqbal Aknaf', 'L', '1997-05-28', '23', '0343859532', 'Jurangpelen 02/16 Gg. Cempaka Putih', 1, '550000', '30000', '520000', '520000', '0', 'Lunas', '0', '2021-09-14 02:52:21', '2021-09-14 02:53:22'),
(25, '25', '2021-09-30', '155150407111052', 'Mohammad Alfan Iqbal Aknaf', 'L', '1997-05-28', '23', '0343859532', 'Jurangpelen 02/16 Gg. Cempaka Putih', 1, '145000', '9500', '135500', '135500', '0', 'Lunas', '0', '2021-09-29 20:16:01', '2021-09-29 20:16:01'),
(26, '26', '2021-10-05', '155150407111052', 'Mohammad Alfan Iqbal Aknaf', 'L', '1997-05-28', '23', '0343859532', 'Jurangpelen 02/16 Gg. Cempaka Putih', 1, '95000', '0', '95000', '95000', '0', 'Lunas', '0', '2021-10-04 18:48:39', '2021-10-04 18:48:39');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) NOT NULL,
  `id_karyawan` bigint(20) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(100) NOT NULL,
  `status` char(1) NOT NULL,
  `tanggal_update` datetime NOT NULL,
  `user_update` varchar(50) NOT NULL,
  `menu` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `id_karyawan`, `nama`, `username`, `password`, `status`, `tanggal_update`, `user_update`, `menu`, `created_at`, `updated_at`) VALUES
(1, 0, 'Admin', 'admin', '$2y$10$p5PvRPi6yqd3UtxlQenpUeUcHrQI.bFCPz3Hy.A9jumiNwdr2oFs2', '1', '2021-03-26 04:15:19', 'Admin', '[\"mlab\",\"mradio\",\"melektro\",\"mfisik\",\"mtarifpaket\",\"mjenisperujuk\",\"mperujuk\",\"mbank\",\"munit\",\"mperusahaan\",\"mpegawai\",\"mpengguna\",\"mjenisbarang\",\"mbarang\",\"mvendor\",\"pasien\",\"pendaftaran\",\"mcs\",\"cetakhasil\",\"hplab\",\"hpradio\",\"hpelektro\",\"hpfisik\",\"psp\",\"tb\",\"mb\",\"pb\",\"rb\",\"ks\",\"so\",\"kk\",\"ph\",\"kunjungan\",\"pendapatan\",\"bukukas\",\"hutang\",\"stok\"]', '2021-03-25 12:03:12', '2021-08-06 23:22:40'),
(2, 1, 'Mohammad Alfan Iqbal Aknaf', 'mohammadalfan', '$2y$10$w5ZlNT4TbD.Ak0h9e4FDpeX7SZANbmpRRcam9WVOpHu8GsEs37Pxu', '1', '2021-07-17 22:05:16', 'Admin', '[\"mlab\",\"mradio\",\"melektro\",\"mfisik\",\"mtarifpaket\",\"mjenisperujuk\",\"mperujuk\",\"mbank\",\"munit\",\"mperusahaan\",\"mpegawai\",\"mpengguna\",\"mjenisbarang\",\"mbarang\",\"mvendor\",\"pasien\",\"pendaftaran\",\"mcs\",\"cetakhasil\",\"hplab\",\"hpradio\",\"hpelektro\",\"hpfisik\",\"psp\",\"tb\",\"mb\",\"pb\",\"rb\",\"ks\",\"so\",\"kk\",\"ph\",\"kunjungan\",\"pendapatan\",\"bukukas\",\"hutang\",\"stok\"]', '2021-03-26 16:37:32', '2021-07-18 17:54:47'),
(3, 3, 'Mohammad Alfan', 'becakmalek', '$2y$10$s9KZtEhBUDWY1Tx61ZQ1v.Xjk8ACYNGIVnbyWeqsgGZ/Xx0VSJsaq', '1', '2021-07-18 02:06:20', 'Admin', '[\"mlab\",\"mradio\",\"melektro\",\"mfisik\",\"mtarifpaket\",\"mjenisperujuk\",\"mperujuk\",\"mbank\",\"munit\",\"mperusahaan\",\"mpegawai\",\"mpengguna\",\"mjenisbarang\",\"mbarang\",\"mvendor\",\"pasien\",\"pendaftaran\",\"mcs\",\"cetakhasil\",\"hplab\",\"hpradio\",\"hpelektro\",\"hpfisik\",\"psp\",\"tb\",\"mb\",\"pb\",\"rb\",\"ks\",\"so\",\"kk\",\"ph\",\"kunjungan\",\"pendapatan\",\"bukukas\",\"hutang\",\"stok\"]', '2021-07-17 19:06:20', '2021-09-13 20:03:31');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `banner`
--
ALTER TABLE `banner`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `d_tarif_paket`
--
ALTER TABLE `d_tarif_paket`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hasil_melektro`
--
ALTER TABLE `hasil_melektro`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hasil_mfisik`
--
ALTER TABLE `hasil_mfisik`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hasil_mlab`
--
ALTER TABLE `hasil_mlab`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hasil_mradio`
--
ALTER TABLE `hasil_mradio`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hp_elektro`
--
ALTER TABLE `hp_elektro`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hp_fisik`
--
ALTER TABLE `hp_fisik`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hp_lab`
--
ALTER TABLE `hp_lab`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hp_radio`
--
ALTER TABLE `hp_radio`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `h_tarif_paket`
--
ALTER TABLE `h_tarif_paket`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `m_bank`
--
ALTER TABLE `m_bank`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `m_barang`
--
ALTER TABLE `m_barang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `m_elektro`
--
ALTER TABLE `m_elektro`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `m_fisik`
--
ALTER TABLE `m_fisik`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `m_jenis`
--
ALTER TABLE `m_jenis`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `m_jenisbarang`
--
ALTER TABLE `m_jenisbarang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `m_karyawan`
--
ALTER TABLE `m_karyawan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `m_lab`
--
ALTER TABLE `m_lab`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `m_perujuk`
--
ALTER TABLE `m_perujuk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `m_perusahaan`
--
ALTER TABLE `m_perusahaan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `m_radio`
--
ALTER TABLE `m_radio`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `m_unit`
--
ALTER TABLE `m_unit`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `m_vendor`
--
ALTER TABLE `m_vendor`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pasien`
--
ALTER TABLE `pasien`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pemeriksaan`
--
ALTER TABLE `pemeriksaan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `banner`
--
ALTER TABLE `banner`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `d_tarif_paket`
--
ALTER TABLE `d_tarif_paket`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `hasil_melektro`
--
ALTER TABLE `hasil_melektro`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `hasil_mfisik`
--
ALTER TABLE `hasil_mfisik`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `hasil_mlab`
--
ALTER TABLE `hasil_mlab`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `hasil_mradio`
--
ALTER TABLE `hasil_mradio`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `hp_elektro`
--
ALTER TABLE `hp_elektro`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `hp_fisik`
--
ALTER TABLE `hp_fisik`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `hp_lab`
--
ALTER TABLE `hp_lab`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=222;

--
-- AUTO_INCREMENT for table `hp_radio`
--
ALTER TABLE `hp_radio`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `h_tarif_paket`
--
ALTER TABLE `h_tarif_paket`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `m_bank`
--
ALTER TABLE `m_bank`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `m_barang`
--
ALTER TABLE `m_barang`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `m_elektro`
--
ALTER TABLE `m_elektro`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `m_fisik`
--
ALTER TABLE `m_fisik`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `m_jenis`
--
ALTER TABLE `m_jenis`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `m_jenisbarang`
--
ALTER TABLE `m_jenisbarang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `m_karyawan`
--
ALTER TABLE `m_karyawan`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `m_lab`
--
ALTER TABLE `m_lab`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=288;

--
-- AUTO_INCREMENT for table `m_perujuk`
--
ALTER TABLE `m_perujuk`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `m_perusahaan`
--
ALTER TABLE `m_perusahaan`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `m_radio`
--
ALTER TABLE `m_radio`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `m_unit`
--
ALTER TABLE `m_unit`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `m_vendor`
--
ALTER TABLE `m_vendor`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `pasien`
--
ALTER TABLE `pasien`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `pemeriksaan`
--
ALTER TABLE `pemeriksaan`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
