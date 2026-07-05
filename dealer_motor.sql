-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 05, 2026 at 04:58 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dealer_motor`
--

-- --------------------------------------------------------

--
-- Table structure for table `ci_sessions`
--

CREATE TABLE `ci_sessions` (
  `id` varchar(128) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `timestamp` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `data` blob NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `motor`
--

CREATE TABLE `motor` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama_motor` varchar(100) NOT NULL,
  `merek` varchar(50) NOT NULL,
  `tipe` varchar(50) NOT NULL COMMENT 'Matic/Sport/Cub',
  `tahun` year(4) NOT NULL,
  `warna` varchar(50) NOT NULL,
  `harga` decimal(15,2) NOT NULL,
  `stok` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `gambar` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `status` tinyint(3) UNSIGNED NOT NULL DEFAULT 1 COMMENT '1=Aktif, 0=Nonaktif',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `motor`
--

INSERT INTO `motor` (`id`, `nama_motor`, `merek`, `tipe`, `tahun`, `warna`, `harga`, `stok`, `gambar`, `deskripsi`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Honda Beat Street', 'Honda', 'Matic', '2024', 'Hitam', 20250000.00, 19, 'uploads/motor/1782021772_cc36e5f087458bc7f59f.png', 'Honda Beat Street dengan desain sporty. Mesin 110cc eSP, tangki 5.5L, CBS.', 1, '2026-06-09 08:34:30', '2026-07-05 14:02:35'),
(2, 'Honda Vario 160', 'Honda', 'Matic', '2024', 'Merah', 28500000.00, 13, 'uploads/motor/1782023931_7c8468a790bb3f13cf77.png', 'Honda Vario 160 mesin 156cc, fitur ABS, LED, digital speedometer.', 1, '2026-06-09 08:34:30', '2026-07-05 14:31:57'),
(3, 'Honda Supra GTR', 'Honda', 'Cub', '2024', 'Putih', 27822000.00, 20, 'uploads/motor/1782024594_3a29eb338d27694ca049.jpg', 'Honda Supra GTR', 1, '2026-06-09 08:34:30', '2026-06-21 06:49:54'),
(4, 'Honda Vario 125', 'Honda', 'Matic', '2024', 'Biru', 26500000.00, 19, 'uploads/motor/1782023482_974ad067b9aae4cc2678.png', 'Honda Vario 125', 1, '2026-06-09 08:34:30', '2026-07-05 14:44:13'),
(5, 'Honda CB150X', 'Honda', 'Sport', '2024', 'Hitam Doff', 34500000.00, 14, 'uploads/motor/1782023542_eec0d99cfe0bcbf3eb64.jpg', 'Honda CB150X adventure style, mesin 150cc DOHC 6-speed.', 1, '2026-06-09 08:34:30', '2026-07-05 14:54:44'),
(6, 'Honda CBR250RR', 'Honda', 'Sport', '2024', 'Merah Hitam', 66985000.00, 19, 'uploads/motor/1782023781_ee26351c4a8bebedf04d.jpg', 'Honda CBR250RR Twin-Cylinder, Throttle By Wire, 41PS.', 1, '2026-06-09 08:34:30', '2026-07-05 13:50:37'),
(7, 'Honda CRF 150L', 'Honda', 'Sport', '2024', 'Hijau', 38900000.00, 10, 'uploads/motor/1782024464_dbdd286a62956f9f4202.webp', 'Honda CRF 150L', 1, '2026-06-09 08:34:30', '2026-06-21 06:47:44'),
(8, 'Honda Revo X', 'Honda', 'Cub', '2024', 'Hitam', 14500000.00, 23, 'uploads/motor/1782023864_07e84b0fd8cf57478315.jpg', 'Honda Revo X 110cc, irit bahan bakar, cocok untuk harian.', 1, '2026-06-09 08:34:30', '2026-06-23 14:12:08'),
(9, 'Honda Vario 150', 'Honda', 'Matic', '2023', 'merah', 22750000.00, 15, 'uploads/motor/1782026277_1ea8260fab19af397d8e.jpeg', 'Honda Vario 150', 1, '2026-06-13 15:42:04', '2026-06-21 07:17:57'),
(10, 'Honda Stylo 160', 'Honde', 'Matic', '2025', 'Hitam, putih', 33534500.00, 15, 'uploads/motor/1782024740_c4d6f881f77a6a9c3bf3.jpg', 'Honda Stylo 160', 1, '2026-06-15 04:09:44', '2026-06-22 15:57:14'),
(11, 'Honda PCX 160', 'Honda', 'Matic', '2024', '-', 40975000.00, 17, 'uploads/motor/1782024273_a35a69961825506e5f31.jpg', 'Honda PCX 160', 1, '2026-06-15 07:21:55', '2026-06-21 06:50:11'),
(12, 'CBR250RR', 'Honda', 'Sport', '2024', '-', 80000000.00, 0, 'uploads/motor/1781591435_f57a5ddce6a952e60af0.jpg', 'Motor Sport Fairing', 0, '2026-06-16 06:30:35', '2026-06-21 07:16:01'),
(13, 'Honda ADV 160', 'Honda', 'Matic', '2026', '-', 41507500.00, 16, 'uploads/motor/1782024853_500e9516d5bccda550a8.jpg', 'Honda ADV 160', 1, '2026-06-19 08:36:38', '2026-06-21 07:50:07');

-- --------------------------------------------------------

--
-- Table structure for table `motor_warna`
--

CREATE TABLE `motor_warna` (
  `id` int(11) NOT NULL,
  `motor_id` int(11) NOT NULL,
  `warna` varchar(100) NOT NULL,
  `stok` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `motor_warna`
--

INSERT INTO `motor_warna` (`id`, `motor_id`, `warna`, `stok`, `created_at`, `updated_at`) VALUES
(14, 4, 'Hitam', 9, '2026-06-20 23:31:22', '2026-07-05 07:44:13'),
(15, 4, 'Biru', 10, '2026-06-20 23:31:22', '2026-06-20 23:31:22'),
(19, 1, 'Biru', 9, '2026-06-20 23:33:13', '2026-07-05 07:02:35'),
(20, 1, 'Hitam', 10, '2026-06-20 23:33:13', '2026-06-20 23:33:13'),
(21, 5, 'Hitam', 5, '2026-06-20 23:34:50', '2026-06-20 23:34:50'),
(22, 5, 'Merah', 4, '2026-06-20 23:34:50', '2026-07-05 07:54:44'),
(23, 5, 'Silver', 5, '2026-06-20 23:34:50', '2026-06-20 23:34:50'),
(24, 6, 'Hitam', 9, '2026-06-20 23:36:21', '2026-07-05 06:50:37'),
(25, 6, 'Merah', 10, '2026-06-20 23:36:21', '2026-06-20 23:36:21'),
(26, 8, 'Biru', 7, '2026-06-20 23:37:44', '2026-06-23 07:12:08'),
(27, 8, 'Merah', 8, '2026-06-20 23:37:44', '2026-06-20 23:37:44'),
(28, 8, 'Hitam', 8, '2026-06-20 23:37:44', '2026-06-20 23:37:44'),
(29, 2, 'Hitam', 4, '2026-06-20 23:38:51', '2026-06-23 07:10:20'),
(30, 2, 'Merah', 5, '2026-06-20 23:38:51', '2026-06-20 23:38:51'),
(31, 2, 'Biru', 4, '2026-06-20 23:38:51', '2026-07-05 07:31:57'),
(40, 7, 'Merah', 5, '2026-06-20 23:47:44', '2026-06-20 23:47:44'),
(41, 7, 'Hitam', 5, '2026-06-20 23:47:44', '2026-06-20 23:47:44'),
(42, 3, 'Hitam', 10, '2026-06-20 23:49:54', '2026-06-20 23:49:54'),
(43, 3, 'Merah', 10, '2026-06-20 23:49:54', '2026-06-20 23:49:54'),
(44, 11, 'Merah', 5, '2026-06-20 23:50:11', '2026-06-20 23:50:11'),
(45, 11, 'Hitam', 3, '2026-06-20 23:50:11', '2026-06-20 23:50:11'),
(46, 11, 'Biru', 4, '2026-06-20 23:50:11', '2026-06-20 23:50:11'),
(47, 11, 'Hijau', 5, '2026-06-20 23:50:11', '2026-06-20 23:50:11'),
(59, 12, 'Merah', 0, '2026-06-21 00:16:01', '2026-06-21 00:16:01'),
(60, 12, 'Hitam', 0, '2026-06-21 00:16:01', '2026-06-21 00:16:01'),
(61, 9, 'Putih', 5, '2026-06-21 00:17:57', '2026-06-21 00:17:57'),
(62, 9, 'Biru', 5, '2026-06-21 00:17:57', '2026-06-21 00:17:57'),
(63, 9, 'Hitam', 5, '2026-06-21 00:17:57', '2026-06-21 00:17:57'),
(64, 13, 'Merah', 2, '2026-06-21 00:45:26', '2026-06-21 00:50:07'),
(65, 13, 'Coklat', 4, '2026-06-21 00:45:26', '2026-06-21 00:45:26'),
(66, 13, 'Kuning', 5, '2026-06-21 00:45:26', '2026-06-21 00:45:26'),
(67, 13, 'Putih', 5, '2026-06-21 00:45:26', '2026-06-21 00:45:26'),
(68, 10, 'Merah', 5, '2026-06-22 08:57:14', '2026-06-22 08:57:14'),
(69, 10, 'Hijau', 5, '2026-06-22 08:57:14', '2026-06-22 08:57:14'),
(70, 10, 'Putih', 5, '2026-06-22 08:57:14', '2026-06-22 08:57:14');

-- --------------------------------------------------------

--
-- Table structure for table `pdi`
--

CREATE TABLE `pdi` (
  `id` int(10) UNSIGNED NOT NULL,
  `transaksi_id` int(10) UNSIGNED NOT NULL,
  `body` text DEFAULT NULL,
  `rangka` text DEFAULT NULL,
  `listrik` text DEFAULT NULL,
  `mesin` text DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `status` enum('menunggu','lulus','gagal') NOT NULL DEFAULT 'menunggu',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pdi`
--

INSERT INTO `pdi` (`id`, `transaksi_id`, `body`, `rangka`, `listrik`, `mesin`, `catatan`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, '[{\"item\":\"Tidak ada goresan atau lecet pada body\",\"status\":true},{\"item\":\"Cat body tidak mengelupas\",\"status\":true},{\"item\":\"Dempul body rata dan halus\",\"status\":true},{\"item\":\"Warna body sesuai spesifikasi\",\"status\":true},{\"item\":\"Stiker dan label terpasang benar\",\"status\":true},{\"item\":\"Spion tidak retak dan berfungsi\",\"status\":true},{\"item\":\"Jok bersih, tidak sobek, busa normal\",\"status\":true},{\"item\":\"Tangki bahan bakar tidak penyok\",\"status\":true},{\"item\":\"Cover tangki terpasang dengan benar\",\"status\":true},{\"item\":\"Fairing dan knalpot terpasang benar\",\"status\":true}]', '[{\"item\":\"Tidak ada karat pada rangka\",\"status\":true},{\"item\":\"Lasan rangka rapi dan rata\",\"status\":true},{\"item\":\"Baut dan mur terpasang kencang\",\"status\":true},{\"item\":\"Nomor rangka sesuai dokumen\",\"status\":true},{\"item\":\"Suspensi depan berfungsi baik\",\"status\":true},{\"item\":\"Suspensi belakang berfungsi baik\",\"status\":true},{\"item\":\"Ban tidak botak, sesuai spesifikasi\",\"status\":true},{\"item\":\"Tekanan ban sesuai standar\",\"status\":true},{\"item\":\"Velg tidak cacat\",\"status\":true},{\"item\":\"Chain\\/belt terpasang benar dan tegang\",\"status\":true},{\"item\":\"Standar samping tengah berfungsi baik\",\"status\":true}]', '[{\"item\":\"Lampu depan menyala normal\",\"status\":true},{\"item\":\"Lampu belakang menyala normal\",\"status\":true},{\"item\":\"Lampu sein kiri menyala normal\",\"status\":true},{\"item\":\"Lampu sein kanan menyala normal\",\"status\":true},{\"item\":\"Lampu rem menyala normal\",\"status\":true},{\"item\":\"Klakson berfungsi baik\",\"status\":true},{\"item\":\"Speedometer berfungsi baik\",\"status\":true},{\"item\":\"Indikator dashboard menyala normal\",\"status\":true},{\"item\":\"Starter berfungsi baik\",\"status\":true},{\"item\":\"Soket pengisian daya berfungsi baik\",\"status\":true},{\"item\":\"Kunci kontak berfungsi baik\",\"status\":true},{\"item\":\"Kabel listrik tidak terkelupas\",\"status\":true}]', '[{\"item\":\"Suara mesin normal saat idle\",\"status\":true},{\"item\":\"Suara mesin normal saat digas\",\"status\":true},{\"item\":\"Tidak ada kebocoran oli\",\"status\":true},{\"item\":\"Level oli mesin sesuai standar\",\"status\":true},{\"item\":\"Tidak ada kebocoran bahan bakar\",\"status\":true},{\"item\":\"Tangki bahan bakar tidak bocor\",\"status\":true},{\"item\":\"Gas throttle berfungsi halus\",\"status\":true},{\"item\":\"Rem depan berfungsi baik\",\"status\":true},{\"item\":\"Rem belakang berfungsi baik\",\"status\":true},{\"item\":\"Kopling \\/ CVT berfungsi baik\",\"status\":true},{\"item\":\"Filter udara bersih\",\"status\":true},{\"item\":\"Busi dalam kondisi baik\",\"status\":true},{\"item\":\"Aki terisi penuh dan berfungsi\",\"status\":true},{\"item\":\"Tarikan gas responsif\",\"status\":true},{\"item\":\"Tidak ada asap abnormal dari knalpot\",\"status\":true}]', '', 'lulus', '2026-07-05 13:52:14', '2026-07-05 13:52:14'),
(2, 3, '[{\"item\":\"Tidak ada goresan atau lecet pada body\",\"status\":true},{\"item\":\"Cat body tidak mengelupas\",\"status\":true},{\"item\":\"Dempul body rata dan halus\",\"status\":true},{\"item\":\"Warna body sesuai spesifikasi\",\"status\":true},{\"item\":\"Stiker dan label terpasang benar\",\"status\":true},{\"item\":\"Spion tidak retak dan berfungsi\",\"status\":true},{\"item\":\"Jok bersih, tidak sobek, busa normal\",\"status\":true},{\"item\":\"Tangki bahan bakar tidak penyok\",\"status\":true},{\"item\":\"Cover tangki terpasang dengan benar\",\"status\":true},{\"item\":\"Fairing dan knalpot terpasang benar\",\"status\":true}]', '[{\"item\":\"Tidak ada karat pada rangka\",\"status\":true},{\"item\":\"Lasan rangka rapi dan rata\",\"status\":true},{\"item\":\"Baut dan mur terpasang kencang\",\"status\":true},{\"item\":\"Nomor rangka sesuai dokumen\",\"status\":true},{\"item\":\"Suspensi depan berfungsi baik\",\"status\":true},{\"item\":\"Suspensi belakang berfungsi baik\",\"status\":true},{\"item\":\"Ban tidak botak, sesuai spesifikasi\",\"status\":true},{\"item\":\"Tekanan ban sesuai standar\",\"status\":true},{\"item\":\"Velg tidak cacat\",\"status\":true},{\"item\":\"Chain\\/belt terpasang benar dan tegang\",\"status\":true},{\"item\":\"Standar samping tengah berfungsi baik\",\"status\":true}]', '[{\"item\":\"Lampu depan menyala normal\",\"status\":true},{\"item\":\"Lampu belakang menyala normal\",\"status\":true},{\"item\":\"Lampu sein kiri menyala normal\",\"status\":true},{\"item\":\"Lampu sein kanan menyala normal\",\"status\":true},{\"item\":\"Lampu rem menyala normal\",\"status\":true},{\"item\":\"Klakson berfungsi baik\",\"status\":true},{\"item\":\"Speedometer berfungsi baik\",\"status\":true},{\"item\":\"Indikator dashboard menyala normal\",\"status\":true},{\"item\":\"Starter berfungsi baik\",\"status\":true},{\"item\":\"Soket pengisian daya berfungsi baik\",\"status\":true},{\"item\":\"Kunci kontak berfungsi baik\",\"status\":true},{\"item\":\"Kabel listrik tidak terkelupas\",\"status\":true}]', '[{\"item\":\"Suara mesin normal saat idle\",\"status\":true},{\"item\":\"Suara mesin normal saat digas\",\"status\":true},{\"item\":\"Tidak ada kebocoran oli\",\"status\":true},{\"item\":\"Level oli mesin sesuai standar\",\"status\":true},{\"item\":\"Tidak ada kebocoran bahan bakar\",\"status\":true},{\"item\":\"Tangki bahan bakar tidak bocor\",\"status\":true},{\"item\":\"Gas throttle berfungsi halus\",\"status\":true},{\"item\":\"Rem depan berfungsi baik\",\"status\":true},{\"item\":\"Rem belakang berfungsi baik\",\"status\":true},{\"item\":\"Kopling \\/ CVT berfungsi baik\",\"status\":true},{\"item\":\"Filter udara bersih\",\"status\":true},{\"item\":\"Busi dalam kondisi baik\",\"status\":true},{\"item\":\"Aki terisi penuh dan berfungsi\",\"status\":true},{\"item\":\"Tarikan gas responsif\",\"status\":true},{\"item\":\"Tidak ada asap abnormal dari knalpot\",\"status\":true}]', '', 'lulus', '2026-07-05 14:04:25', '2026-07-05 14:04:25'),
(3, 4, '[{\"item\":\"Tidak ada goresan atau lecet pada body\",\"status\":true},{\"item\":\"Cat body tidak mengelupas\",\"status\":true},{\"item\":\"Dempul body rata dan halus\",\"status\":true},{\"item\":\"Warna body sesuai spesifikasi\",\"status\":true},{\"item\":\"Stiker dan label terpasang benar\",\"status\":true},{\"item\":\"Spion tidak retak dan berfungsi\",\"status\":true},{\"item\":\"Jok bersih, tidak sobek, busa normal\",\"status\":true},{\"item\":\"Tangki bahan bakar tidak penyok\",\"status\":true},{\"item\":\"Cover tangki terpasang dengan benar\",\"status\":true},{\"item\":\"Fairing dan knalpot terpasang benar\",\"status\":true}]', '[{\"item\":\"Tidak ada karat pada rangka\",\"status\":true},{\"item\":\"Lasan rangka rapi dan rata\",\"status\":true},{\"item\":\"Baut dan mur terpasang kencang\",\"status\":true},{\"item\":\"Nomor rangka sesuai dokumen\",\"status\":true},{\"item\":\"Suspensi depan berfungsi baik\",\"status\":true},{\"item\":\"Suspensi belakang berfungsi baik\",\"status\":true},{\"item\":\"Ban tidak botak, sesuai spesifikasi\",\"status\":true},{\"item\":\"Tekanan ban sesuai standar\",\"status\":true},{\"item\":\"Velg tidak cacat\",\"status\":true},{\"item\":\"Chain\\/belt terpasang benar dan tegang\",\"status\":true},{\"item\":\"Standar samping tengah berfungsi baik\",\"status\":true}]', '[{\"item\":\"Lampu depan menyala normal\",\"status\":true},{\"item\":\"Lampu belakang menyala normal\",\"status\":true},{\"item\":\"Lampu sein kiri menyala normal\",\"status\":true},{\"item\":\"Lampu sein kanan menyala normal\",\"status\":true},{\"item\":\"Lampu rem menyala normal\",\"status\":true},{\"item\":\"Klakson berfungsi baik\",\"status\":true},{\"item\":\"Speedometer berfungsi baik\",\"status\":true},{\"item\":\"Indikator dashboard menyala normal\",\"status\":true},{\"item\":\"Starter berfungsi baik\",\"status\":true},{\"item\":\"Soket pengisian daya berfungsi baik\",\"status\":true},{\"item\":\"Kunci kontak berfungsi baik\",\"status\":true},{\"item\":\"Kabel listrik tidak terkelupas\",\"status\":true}]', '[{\"item\":\"Suara mesin normal saat idle\",\"status\":true},{\"item\":\"Suara mesin normal saat digas\",\"status\":true},{\"item\":\"Tidak ada kebocoran oli\",\"status\":true},{\"item\":\"Level oli mesin sesuai standar\",\"status\":true},{\"item\":\"Tidak ada kebocoran bahan bakar\",\"status\":true},{\"item\":\"Tangki bahan bakar tidak bocor\",\"status\":true},{\"item\":\"Gas throttle berfungsi halus\",\"status\":true},{\"item\":\"Rem depan berfungsi baik\",\"status\":true},{\"item\":\"Rem belakang berfungsi baik\",\"status\":true},{\"item\":\"Kopling \\/ CVT berfungsi baik\",\"status\":true},{\"item\":\"Filter udara bersih\",\"status\":true},{\"item\":\"Busi dalam kondisi baik\",\"status\":true},{\"item\":\"Aki terisi penuh dan berfungsi\",\"status\":true},{\"item\":\"Tarikan gas responsif\",\"status\":true},{\"item\":\"Tidak ada asap abnormal dari knalpot\",\"status\":true}]', '', 'lulus', '2026-07-05 14:33:38', '2026-07-05 14:33:38'),
(4, 5, '[{\"item\":\"Tidak ada goresan atau lecet pada body\",\"status\":true},{\"item\":\"Cat body tidak mengelupas\",\"status\":true},{\"item\":\"Dempul body rata dan halus\",\"status\":true},{\"item\":\"Warna body sesuai spesifikasi\",\"status\":true},{\"item\":\"Stiker dan label terpasang benar\",\"status\":true},{\"item\":\"Spion tidak retak dan berfungsi\",\"status\":true},{\"item\":\"Jok bersih, tidak sobek, busa normal\",\"status\":true},{\"item\":\"Tangki bahan bakar tidak penyok\",\"status\":true},{\"item\":\"Cover tangki terpasang dengan benar\",\"status\":true},{\"item\":\"Fairing dan knalpot terpasang benar\",\"status\":true}]', '[{\"item\":\"Tidak ada karat pada rangka\",\"status\":true},{\"item\":\"Lasan rangka rapi dan rata\",\"status\":true},{\"item\":\"Baut dan mur terpasang kencang\",\"status\":true},{\"item\":\"Nomor rangka sesuai dokumen\",\"status\":true},{\"item\":\"Suspensi depan berfungsi baik\",\"status\":true},{\"item\":\"Suspensi belakang berfungsi baik\",\"status\":true},{\"item\":\"Ban tidak botak, sesuai spesifikasi\",\"status\":true},{\"item\":\"Tekanan ban sesuai standar\",\"status\":true},{\"item\":\"Velg tidak cacat\",\"status\":true},{\"item\":\"Chain\\/belt terpasang benar dan tegang\",\"status\":true},{\"item\":\"Standar samping tengah berfungsi baik\",\"status\":true}]', '[{\"item\":\"Lampu depan menyala normal\",\"status\":true},{\"item\":\"Lampu belakang menyala normal\",\"status\":true},{\"item\":\"Lampu sein kiri menyala normal\",\"status\":true},{\"item\":\"Lampu sein kanan menyala normal\",\"status\":true},{\"item\":\"Lampu rem menyala normal\",\"status\":true},{\"item\":\"Klakson berfungsi baik\",\"status\":true},{\"item\":\"Speedometer berfungsi baik\",\"status\":true},{\"item\":\"Indikator dashboard menyala normal\",\"status\":true},{\"item\":\"Starter berfungsi baik\",\"status\":true},{\"item\":\"Soket pengisian daya berfungsi baik\",\"status\":true},{\"item\":\"Kunci kontak berfungsi baik\",\"status\":true},{\"item\":\"Kabel listrik tidak terkelupas\",\"status\":true}]', '[{\"item\":\"Suara mesin normal saat idle\",\"status\":true},{\"item\":\"Suara mesin normal saat digas\",\"status\":true},{\"item\":\"Tidak ada kebocoran oli\",\"status\":true},{\"item\":\"Level oli mesin sesuai standar\",\"status\":true},{\"item\":\"Tidak ada kebocoran bahan bakar\",\"status\":true},{\"item\":\"Tangki bahan bakar tidak bocor\",\"status\":true},{\"item\":\"Gas throttle berfungsi halus\",\"status\":true},{\"item\":\"Rem depan berfungsi baik\",\"status\":true},{\"item\":\"Rem belakang berfungsi baik\",\"status\":true},{\"item\":\"Kopling \\/ CVT berfungsi baik\",\"status\":true},{\"item\":\"Filter udara bersih\",\"status\":true},{\"item\":\"Busi dalam kondisi baik\",\"status\":true},{\"item\":\"Aki terisi penuh dan berfungsi\",\"status\":true},{\"item\":\"Tarikan gas responsif\",\"status\":true},{\"item\":\"Tidak ada asap abnormal dari knalpot\",\"status\":true}]', '', 'lulus', '2026-07-05 14:45:40', '2026-07-05 14:45:40'),
(5, 6, '[{\"item\":\"Tidak ada goresan atau lecet pada body\",\"status\":true},{\"item\":\"Cat body tidak mengelupas\",\"status\":true},{\"item\":\"Dempul body rata dan halus\",\"status\":true},{\"item\":\"Warna body sesuai spesifikasi\",\"status\":true},{\"item\":\"Stiker dan label terpasang benar\",\"status\":true},{\"item\":\"Spion tidak retak dan berfungsi\",\"status\":true},{\"item\":\"Jok bersih, tidak sobek, busa normal\",\"status\":true},{\"item\":\"Tangki bahan bakar tidak penyok\",\"status\":true},{\"item\":\"Cover tangki terpasang dengan benar\",\"status\":true},{\"item\":\"Fairing dan knalpot terpasang benar\",\"status\":true}]', '[{\"item\":\"Tidak ada karat pada rangka\",\"status\":true},{\"item\":\"Lasan rangka rapi dan rata\",\"status\":true},{\"item\":\"Baut dan mur terpasang kencang\",\"status\":true},{\"item\":\"Nomor rangka sesuai dokumen\",\"status\":true},{\"item\":\"Suspensi depan berfungsi baik\",\"status\":true},{\"item\":\"Suspensi belakang berfungsi baik\",\"status\":true},{\"item\":\"Ban tidak botak, sesuai spesifikasi\",\"status\":true},{\"item\":\"Tekanan ban sesuai standar\",\"status\":true},{\"item\":\"Velg tidak cacat\",\"status\":true},{\"item\":\"Chain\\/belt terpasang benar dan tegang\",\"status\":true},{\"item\":\"Standar samping tengah berfungsi baik\",\"status\":true}]', '[{\"item\":\"Lampu depan menyala normal\",\"status\":true},{\"item\":\"Lampu belakang menyala normal\",\"status\":true},{\"item\":\"Lampu sein kiri menyala normal\",\"status\":true},{\"item\":\"Lampu sein kanan menyala normal\",\"status\":true},{\"item\":\"Lampu rem menyala normal\",\"status\":true},{\"item\":\"Klakson berfungsi baik\",\"status\":true},{\"item\":\"Speedometer berfungsi baik\",\"status\":true},{\"item\":\"Indikator dashboard menyala normal\",\"status\":true},{\"item\":\"Starter berfungsi baik\",\"status\":true},{\"item\":\"Soket pengisian daya berfungsi baik\",\"status\":true},{\"item\":\"Kunci kontak berfungsi baik\",\"status\":true},{\"item\":\"Kabel listrik tidak terkelupas\",\"status\":true}]', '[{\"item\":\"Suara mesin normal saat idle\",\"status\":true},{\"item\":\"Suara mesin normal saat digas\",\"status\":true},{\"item\":\"Tidak ada kebocoran oli\",\"status\":true},{\"item\":\"Level oli mesin sesuai standar\",\"status\":true},{\"item\":\"Tidak ada kebocoran bahan bakar\",\"status\":true},{\"item\":\"Tangki bahan bakar tidak bocor\",\"status\":true},{\"item\":\"Gas throttle berfungsi halus\",\"status\":true},{\"item\":\"Rem depan berfungsi baik\",\"status\":true},{\"item\":\"Rem belakang berfungsi baik\",\"status\":true},{\"item\":\"Kopling \\/ CVT berfungsi baik\",\"status\":true},{\"item\":\"Filter udara bersih\",\"status\":true},{\"item\":\"Busi dalam kondisi baik\",\"status\":true},{\"item\":\"Aki terisi penuh dan berfungsi\",\"status\":true},{\"item\":\"Tarikan gas responsif\",\"status\":true},{\"item\":\"Tidak ada asap abnormal dari knalpot\",\"status\":true}]', '', 'lulus', '2026-07-05 14:56:04', '2026-07-05 14:56:04');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran_cash`
--

CREATE TABLE `pembayaran_cash` (
  `id` int(10) UNSIGNED NOT NULL,
  `transaksi_id` int(10) UNSIGNED NOT NULL,
  `bukti_transfer` varchar(255) DEFAULT NULL,
  `status` enum('menunggu','valid','ditolak') NOT NULL DEFAULT 'menunggu',
  `metode` enum('online','offline') NOT NULL DEFAULT 'online',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembayaran_cash`
--

INSERT INTO `pembayaran_cash` (`id`, `transaksi_id`, `bukti_transfer`, `status`, `metode`, `created_at`, `updated_at`) VALUES
(1, 2, 'uploads/bukti_bayar/1783259455_bdce14e4072ae3e0ae1c.png', 'valid', 'online', '2026-07-05 13:50:37', '2026-07-05 13:51:22'),
(2, 4, 'uploads/bukti_bayar/1783261929_232ace49544cc512f313.png', 'valid', 'online', '2026-07-05 14:31:57', '2026-07-05 14:32:50'),
(3, 5, 'uploads/bukti_bayar/1783262662_73370b2e465a88c55d7d.png', 'valid', 'online', '2026-07-05 14:44:13', '2026-07-05 14:44:46'),
(4, 6, 'uploads/bukti_bayar/1783263293_fb5c5d82efeb5976d02f.png', 'valid', 'online', '2026-07-05 14:54:44', '2026-07-05 14:55:12');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran_leasing`
--

CREATE TABLE `pembayaran_leasing` (
  `id` int(10) UNSIGNED NOT NULL,
  `transaksi_id` int(10) UNSIGNED NOT NULL,
  `nama_leasing` varchar(100) NOT NULL,
  `tenor` int(10) UNSIGNED NOT NULL COMMENT 'Dalam bulan',
  `dp` decimal(15,2) NOT NULL COMMENT 'Uang muka',
  `cicilan_per_bulan` decimal(15,2) NOT NULL,
  `biaya_tambahan_per_bulan` decimal(15,2) DEFAULT 0.00,
  `total_biaya_leasing` decimal(15,2) DEFAULT 0.00,
  `denda_telat` decimal(15,2) DEFAULT 0.00,
  `bukti_transfer` varchar(255) DEFAULT NULL,
  `status_leasing` enum('menunggu','disetujui','ditolak') NOT NULL DEFAULT 'menunggu',
  `metode` enum('online','offline') NOT NULL DEFAULT 'online',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembayaran_leasing`
--

INSERT INTO `pembayaran_leasing` (`id`, `transaksi_id`, `nama_leasing`, `tenor`, `dp`, `cicilan_per_bulan`, `biaya_tambahan_per_bulan`, `total_biaya_leasing`, `denda_telat`, `bukti_transfer`, `status_leasing`, `metode`, `created_at`, `updated_at`) VALUES
(1, 3, 'FIFGROUP', 12, 1000000.00, 1925000.00, 320833.33, 24100000.00, 192500.00, 'uploads/bukti_bayar/1783260173_30d3f4e316e31c2005b1.png', 'disetujui', 'online', '2026-07-05 14:02:35', '2026-07-05 14:03:31');

-- --------------------------------------------------------

--
-- Table structure for table `serah_terima`
--

CREATE TABLE `serah_terima` (
  `id` int(10) UNSIGNED NOT NULL,
  `transaksi_id` int(10) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `metode_pengambilan` enum('diambil','diantar') DEFAULT 'diambil',
  `status` enum('menunggu','selesai','dibatalkan') NOT NULL DEFAULT 'menunggu',
  `status_pengiriman` enum('menunggu','dalam_perjalanan','terima') DEFAULT 'menunggu' COMMENT 'Status pengiriman untuk metode diantar',
  `bukti_terima` varchar(255) DEFAULT NULL COMMENT 'Path gambar bukti terima dari customer',
  `keterangan` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `serah_terima`
--

INSERT INTO `serah_terima` (`id`, `transaksi_id`, `tanggal`, `waktu`, `metode_pengambilan`, `status`, `status_pengiriman`, `bukti_terima`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 2, '2026-07-06', '15:55:00', 'diantar', 'selesai', 'terima', NULL, NULL, '2026-07-05 13:55:16', '2026-07-05 13:56:06'),
(2, 3, '2026-07-06', '09:23:00', 'diantar', 'selesai', 'terima', NULL, NULL, '2026-07-05 14:17:26', '2026-07-05 14:19:56'),
(3, 4, '2026-07-06', '09:34:00', 'diantar', 'selesai', 'terima', NULL, NULL, '2026-07-05 14:34:53', '2026-07-05 14:36:44'),
(4, 5, '2026-07-06', '14:48:00', 'diantar', 'selesai', 'terima', NULL, NULL, '2026-07-05 14:47:30', '2026-07-05 14:50:04');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(10) UNSIGNED NOT NULL,
  `kode_transaksi` varchar(20) NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `motor_id` int(10) UNSIGNED NOT NULL,
  `warna_id` int(11) DEFAULT NULL,
  `tipe_pembayaran` enum('cash','leasing') NOT NULL,
  `total_harga` decimal(15,2) NOT NULL,
  `status_transaksi` enum('menunggu_pembayaran','pembayaran_valid','pdi','siap_serah_terima','selesai','dibatalkan') NOT NULL DEFAULT 'menunggu_pembayaran',
  `metode_pembelian` enum('online','offline') NOT NULL DEFAULT 'online',
  `metode_bayar` varchar(50) DEFAULT 'Offline',
  `tanggal_serah_terima` date DEFAULT NULL,
  `ongkir` decimal(15,2) DEFAULT 0.00,
  `bukti_bayar_ongkir` varchar(255) DEFAULT NULL,
  `status_bukti_ongkir` enum('menunggu','valid','ditolak') DEFAULT 'menunggu',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id`, `kode_transaksi`, `user_id`, `motor_id`, `warna_id`, `tipe_pembayaran`, `total_harga`, `status_transaksi`, `metode_pembelian`, `metode_bayar`, `tanggal_serah_terima`, `ongkir`, `bukti_bayar_ongkir`, `status_bukti_ongkir`, `created_at`, `updated_at`) VALUES
(2, 'TRX-20260705-0001', 4, 6, 24, 'cash', 67085000.00, 'selesai', 'online', 'BCA', '2026-07-06', 100000.00, NULL, 'menunggu', '2026-07-05 13:50:37', '2026-07-05 13:56:06'),
(3, 'TRX-20260705-0002', 4, 1, 19, 'leasing', 20350000.00, 'selesai', 'online', 'BCA', '2026-07-06', 100000.00, 'uploads/bukti_ongkir/1783261046_89a6dd120484341cce17.png', 'menunggu', '2026-07-05 14:02:35', '2026-07-05 14:19:56'),
(4, 'TRX-20260705-0003', 4, 2, 31, 'cash', 28600000.00, 'selesai', 'online', 'BCA', '2026-07-06', 100000.00, 'uploads/bukti_ongkir/1783262093_d532affccd830b21e49c.png', 'ditolak', '2026-07-05 14:31:57', '2026-07-05 14:36:44'),
(5, 'TRX-20260705-0004', 4, 4, 14, 'cash', 26600000.00, 'selesai', 'online', 'Mandiri', '2026-07-06', 100000.00, 'uploads/bukti_ongkir/1783262957_71737d846c1eb7d140c8.png', 'valid', '2026-07-05 14:44:13', '2026-07-05 14:50:04'),
(6, 'TRX-20260705-0005', 4, 5, 22, 'cash', 34500000.00, 'siap_serah_terima', 'online', 'BCA', NULL, 0.00, NULL, 'menunggu', '2026-07-05 14:54:44', '2026-07-05 14:56:04');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `nama_penerima` varchar(100) DEFAULT NULL,
  `nik` char(16) NOT NULL,
  `no_telepon` varchar(14) NOT NULL,
  `email` varchar(255) NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `kelurahan` varchar(100) DEFAULT NULL,
  `kecamatan` varchar(100) DEFAULT NULL,
  `kabupaten` varchar(100) DEFAULT NULL,
  `provinsi` varchar(100) DEFAULT NULL,
  `kode_pos` varchar(10) DEFAULT NULL,
  `gambar_ktp` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `level` tinyint(3) UNSIGNED NOT NULL DEFAULT 3 COMMENT '0=Owner, 1=Admin, 2=Gudang, 3=Customer',
  `status_akun` enum('menunggu_verifikasi','aktif','ditolak') DEFAULT 'menunggu_verifikasi',
  `foto_ktp` varchar(255) DEFAULT NULL,
  `aktif` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama_lengkap`, `nama_penerima`, `nik`, `no_telepon`, `email`, `alamat`, `kelurahan`, `kecamatan`, `kabupaten`, `provinsi`, `kode_pos`, `gambar_ktp`, `password`, `level`, `status_akun`, `foto_ktp`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 'Owner MotorHub', NULL, '1234567890123456', '081234567890', 'owner@motorhub.com', 'Jl. Raya Motor No. 1', NULL, NULL, NULL, NULL, NULL, NULL, '$2a$12$0WhC6dWK2PWpMMptep7wIe758gkx/TuetyF7nJLfiwOVJcmixmI9.', 0, 'aktif', NULL, 1, '2026-06-30 03:42:28', '2026-07-05 20:48:29'),
(2, 'Admin', NULL, '1234567890123457', '081234567891', 'admin@motorhub.com', 'Jl. Raya Motor No. 2', NULL, NULL, NULL, NULL, NULL, NULL, '$2a$12$0WhC6dWK2PWpMMptep7wIe758gkx/TuetyF7nJLfiwOVJcmixmI9.', 1, 'aktif', NULL, 1, '2026-06-30 03:42:28', '2026-07-05 20:48:06'),
(3, 'Staff Gudang', NULL, '1234567890123458', '081234567892', 'gudang@motorhub.com', 'Jl. Raya Motor No. 3', NULL, NULL, NULL, NULL, NULL, NULL, '$2a$12$0WhC6dWK2PWpMMptep7wIe758gkx/TuetyF7nJLfiwOVJcmixmI9.', 2, 'aktif', NULL, 1, '2026-06-30 03:42:28', '2026-07-05 20:48:44'),
(4, 'Lintang Diwana', 'Lintang Diwana', '1616161661616611', '08080808080808', 'lintangdiwana212@gmail.com', 'Jalan Kepu Selatan no 56', 'Kemayoran', 'Kemayoran', 'Jakarta Pusat', 'DKI Jakarta', '10620', 'uploads/ktp/1782791125_6a6ced17b54c566b5755.png', '$2y$10$9VVCeWWUIc1p0LenXqh7b.7vnSMHvFm80/esir/6AATcWSDY6ekWO', 3, '', NULL, 1, '2026-06-30 03:45:25', '2026-06-30 03:50:39');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ci_sessions`
--
ALTER TABLE `ci_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ci_sessions_timestamp` (`timestamp`);

--
-- Indexes for table `motor`
--
ALTER TABLE `motor`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `motor_warna`
--
ALTER TABLE `motor_warna`
  ADD PRIMARY KEY (`id`),
  ADD KEY `motor_id` (`motor_id`);

--
-- Indexes for table `pdi`
--
ALTER TABLE `pdi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_transaksi` (`transaksi_id`);

--
-- Indexes for table `pembayaran_cash`
--
ALTER TABLE `pembayaran_cash`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_transaksi` (`transaksi_id`);

--
-- Indexes for table `pembayaran_leasing`
--
ALTER TABLE `pembayaran_leasing`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_transaksi` (`transaksi_id`);

--
-- Indexes for table `serah_terima`
--
ALTER TABLE `serah_terima`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_transaksi` (`transaksi_id`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_kode` (`kode_transaksi`),
  ADD KEY `fk_tr_user` (`user_id`),
  ADD KEY `fk_tr_motor` (`motor_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_nik` (`nik`),
  ADD UNIQUE KEY `uk_email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `motor`
--
ALTER TABLE `motor`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `motor_warna`
--
ALTER TABLE `motor_warna`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `pdi`
--
ALTER TABLE `pdi`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pembayaran_cash`
--
ALTER TABLE `pembayaran_cash`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pembayaran_leasing`
--
ALTER TABLE `pembayaran_leasing`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `serah_terima`
--
ALTER TABLE `serah_terima`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pdi`
--
ALTER TABLE `pdi`
  ADD CONSTRAINT `fk_pdi_tr` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`);

--
-- Constraints for table `pembayaran_cash`
--
ALTER TABLE `pembayaran_cash`
  ADD CONSTRAINT `fk_cash_tr` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`);

--
-- Constraints for table `pembayaran_leasing`
--
ALTER TABLE `pembayaran_leasing`
  ADD CONSTRAINT `fk_leasing_tr` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`);

--
-- Constraints for table `serah_terima`
--
ALTER TABLE `serah_terima`
  ADD CONSTRAINT `fk_st_tr` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`);

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `fk_tr_motor` FOREIGN KEY (`motor_id`) REFERENCES `motor` (`id`),
  ADD CONSTRAINT `fk_tr_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
