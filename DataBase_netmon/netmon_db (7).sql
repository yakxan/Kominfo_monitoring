-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 05, 2026 at 11:59 AM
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
-- Database: `netmon_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 07:13:38'),
(2, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 07:34:12'),
(3, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 11:30:22'),
(4, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 11:35:08'),
(5, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 11:48:07'),
(6, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 11:50:14'),
(7, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 12:02:39'),
(8, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 12:50:49'),
(9, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 12:53:25'),
(10, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 13:11:18'),
(11, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 13:25:25'),
(12, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 13:45:30'),
(13, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 13:48:39'),
(14, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 14:13:57'),
(15, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 14:41:23'),
(16, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 15:04:39'),
(17, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 15:05:33'),
(18, NULL, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 15:07:11'),
(19, NULL, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 15:40:01'),
(20, NULL, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 16:01:08'),
(21, NULL, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 16:01:39'),
(22, NULL, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 16:11:56'),
(23, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 16:29:38'),
(24, NULL, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 16:32:03'),
(25, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 16:34:31'),
(26, 26, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 16:35:16'),
(27, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 16:38:19'),
(28, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 16:49:29'),
(29, 27, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 16:52:21'),
(30, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 16:52:50'),
(31, 28, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 16:53:40'),
(32, 26, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 17:10:59'),
(33, 27, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 17:12:29'),
(34, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 17:13:02'),
(35, 27, 'login', 'User logged in successfully', '::1', NULL, '2026-06-06 17:22:08'),
(36, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-08 02:18:21'),
(37, 26, 'login', 'User logged in successfully', '::1', NULL, '2026-06-08 02:19:55'),
(38, 28, 'login', 'User logged in successfully', '::1', NULL, '2026-06-08 02:20:14'),
(39, 27, 'login', 'User logged in successfully', '::1', NULL, '2026-06-08 02:20:33'),
(40, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-08 02:23:36'),
(41, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-09 07:46:16'),
(42, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-09 10:25:42'),
(43, 26, 'login', 'User logged in successfully', '::1', NULL, '2026-06-09 16:22:39'),
(44, 27, 'login', 'User logged in successfully', '::1', NULL, '2026-06-09 16:23:41'),
(45, 28, 'login', 'User logged in successfully', '::1', NULL, '2026-06-09 16:24:03'),
(46, 28, 'login', 'User logged in successfully', '::1', NULL, '2026-06-10 01:54:33'),
(47, 26, 'login', 'User logged in successfully', '::1', NULL, '2026-06-10 01:54:42'),
(48, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-10 01:55:22'),
(49, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-10 02:02:01'),
(50, 26, 'login', 'User logged in successfully', '::1', NULL, '2026-06-10 05:13:59'),
(51, 26, 'login', 'User logged in successfully', '::1', NULL, '2026-06-10 05:35:20'),
(52, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-10 05:50:20'),
(53, 26, 'login', 'User logged in successfully', '::1', NULL, '2026-06-10 05:50:54'),
(54, 27, 'login', 'User logged in successfully', '::1', NULL, '2026-06-10 15:41:23'),
(55, 28, 'login', 'User logged in successfully', '::1', NULL, '2026-06-10 15:42:03'),
(56, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-11 02:03:06'),
(57, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-15 03:27:48'),
(58, 26, 'login', 'User logged in successfully', '::1', NULL, '2026-06-15 03:37:57'),
(59, 27, 'login', 'User logged in successfully', '::1', NULL, '2026-06-15 03:38:56'),
(60, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-15 03:39:42'),
(61, 26, 'login', 'User logged in successfully', '::1', NULL, '2026-06-15 04:02:35'),
(62, 26, 'login', 'User logged in successfully', '::1', NULL, '2026-06-19 14:28:12'),
(63, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-19 14:28:57'),
(64, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-19 16:30:21'),
(65, 26, 'login', 'User logged in successfully', '::1', NULL, '2026-06-19 16:49:34'),
(66, 28, 'login', 'User logged in successfully', '::1', NULL, '2026-06-19 16:49:48'),
(67, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-19 16:52:38'),
(68, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-24 03:52:45'),
(69, 1, 'login', 'User logged in successfully', '::1', NULL, '2026-06-27 05:14:17');

-- --------------------------------------------------------

--
-- Table structure for table `bandwidth_history`
--

CREATE TABLE `bandwidth_history` (
  `id` int(11) NOT NULL,
  `timestamp` datetime DEFAULT current_timestamp(),
  `upload_speed` decimal(10,2) DEFAULT NULL,
  `download_speed` decimal(10,2) DEFAULT NULL,
  `total_bandwidth` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bandwidth_history`
--

INSERT INTO `bandwidth_history` (`id`, `timestamp`, `upload_speed`, `download_speed`, `total_bandwidth`) VALUES
(1, '2026-06-12 22:09:11', NULL, NULL, 45.50),
(2, '2026-06-12 21:09:11', NULL, NULL, 42.30),
(3, '2026-06-12 20:09:11', NULL, NULL, 38.70),
(4, '2026-06-12 19:09:11', NULL, NULL, 41.20),
(5, '2026-06-12 18:09:11', NULL, NULL, 39.80),
(6, '2026-06-12 17:09:11', NULL, NULL, 36.40),
(7, '2026-06-12 16:09:11', NULL, NULL, 40.10),
(8, '2026-06-12 15:09:11', NULL, NULL, 43.50),
(9, '2026-06-12 14:09:11', NULL, NULL, 47.20),
(10, '2026-06-12 13:09:11', NULL, NULL, 44.60);

-- --------------------------------------------------------

--
-- Table structure for table `connected_devices`
--

CREATE TABLE `connected_devices` (
  `id` int(11) NOT NULL,
  `device_name` varchar(100) DEFAULT NULL,
  `mac_address` varchar(17) DEFAULT NULL,
  `ip_address` varchar(15) DEFAULT NULL,
  `connection_time` datetime DEFAULT NULL,
  `last_active` datetime DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `device_type` varchar(50) DEFAULT NULL,
  `bandwidth_usage` decimal(10,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `connected_devices`
--

INSERT INTO `connected_devices` (`id`, `device_name`, `mac_address`, `ip_address`, `connection_time`, `last_active`, `status`, `device_type`, `bandwidth_usage`, `created_at`, `updated_at`) VALUES
(711, 'Router Kominfo 1', NULL, '103.94.11.34', NULL, '2026-06-30 13:24:07', 'active', 'router', 5.00, '2026-06-30 05:24:07', '2026-06-30 05:24:07'),
(712, 'Router Kominfo 2', NULL, '103.94.11.35', NULL, '2026-06-30 13:24:07', 'active', 'router', 30.00, '2026-06-30 05:24:07', '2026-06-30 05:24:07'),
(713, 'Router Kominfo 3', NULL, '103.94.11.36', NULL, '2026-06-30 13:24:07', 'active', 'router', 1.00, '2026-06-30 05:24:07', '2026-06-30 05:24:07'),
(714, 'Router Kominfo 4', NULL, '103.94.11.37', NULL, '2026-06-30 13:24:07', 'active', 'router', 3.00, '2026-06-30 05:24:07', '2026-06-30 05:24:07'),
(715, 'Router Kominfo 5', NULL, '103.94.11.38', NULL, '2026-06-30 13:24:07', 'active', 'router', 2.00, '2026-06-30 05:24:07', '2026-06-30 05:24:07');

-- --------------------------------------------------------

--
-- Table structure for table `iot_devices`
--

CREATE TABLE `iot_devices` (
  `id` int(11) NOT NULL,
  `device_name` varchar(100) NOT NULL,
  `device_type` varchar(50) DEFAULT NULL,
  `status` enum('ON','OFFLINE') DEFAULT 'OFFLINE',
  `location` varchar(100) DEFAULT NULL,
  `last_command` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `log_energi`
--

CREATE TABLE `log_energi` (
  `id_energi` int(11) NOT NULL,
  `id_perangkat` int(11) DEFAULT NULL,
  `tanggal` date NOT NULL,
  `durasi_menyala_menit` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `log_energi`
--

INSERT INTO `log_energi` (`id_energi`, `id_perangkat`, `tanggal`, `durasi_menyala_menit`) VALUES
(16, 17, '2026-06-15', 12),
(18, 17, '2026-06-19', 0),
(19, 18, '2026-06-19', 102),
(20, 18, '2026-06-20', 185),
(22, 18, '2026-06-24', 0),
(23, 17, '2026-06-24', 0),
(25, 20, '2026-06-24', 3),
(27, 20, '2026-06-27', 0),
(28, 18, '2026-06-30', 1),
(29, 20, '2026-06-30', 1),
(30, 17, '2026-06-30', 0);

-- --------------------------------------------------------

--
-- Table structure for table `network_devices`
--

CREATE TABLE `network_devices` (
  `id` int(11) NOT NULL,
  `device_name` varchar(100) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `location_name` varchar(100) DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `status` enum('UP','DOWN','WARNING') DEFAULT 'UP',
  `bandwidth` varchar(50) DEFAULT '0 Mbps',
  `last_ping_ms` int(11) DEFAULT NULL,
  `last_check` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `network_devices`
--

INSERT INTO `network_devices` (`id`, `device_name`, `ip_address`, `location_name`, `latitude`, `longitude`, `status`, `bandwidth`, `last_ping_ms`, `last_check`, `created_at`, `updated_at`) VALUES
(1, 'Gateway Utama Kendari', '192.168.1.1', 'Kantor Pusat Kendari', -3.97280000, 122.51520000, 'UP', '100 Mbps', NULL, NULL, '2026-06-04 05:20:46', '2026-06-04 05:20:46'),
(2, 'Router Kendari', '10.20.30.15', 'Kendari', -3.97450000, 122.52000000, 'WARNING', '50 Mbps', NULL, NULL, '2026-06-04 05:20:46', '2026-06-04 05:20:46');

-- --------------------------------------------------------

--
-- Table structure for table `network_logs`
--

CREATE TABLE `network_logs` (
  `id` int(11) NOT NULL,
  `device_id` int(11) DEFAULT NULL,
  `event_type` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pengaturan`
--

CREATE TABLE `pengaturan` (
  `id` int(11) NOT NULL,
  `zona_waktu` varchar(50) DEFAULT NULL,
  `format_tanggal` varchar(20) DEFAULT NULL,
  `format_waktu` varchar(20) DEFAULT NULL,
  `bahasa` varchar(50) DEFAULT NULL,
  `hari_pertama` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengaturan`
--

INSERT INTO `pengaturan` (`id`, `zona_waktu`, `format_tanggal`, `format_waktu`, `bahasa`, `hari_pertama`) VALUES
(1, 'Asia/Makassar', 'd/m/Y', '12 Jam (AM/PM)', 'Bahasa Indonesia', 'Minggu'),
(2, 'Asia/Makassar', 'd/m/Y', '12 Jam (AM/PM)', 'Bahasa Indonesia', 'Minggu'),
(3, 'Asia/Makassar', 'd/m/Y', '12 Jam (AM/PM)', 'Bahasa Indonesia', 'Minggu');

-- --------------------------------------------------------

--
-- Table structure for table `perangkat_iot`
--

CREATE TABLE `perangkat_iot` (
  `id_perangkat` int(11) NOT NULL,
  `nama_perangkat` varchar(100) NOT NULL,
  `jenis_perangkat` enum('Laptop','PC') NOT NULL,
  `ip_address` varchar(15) NOT NULL,
  `mac_address` varchar(17) DEFAULT NULL,
  `status_power` enum('ON','OFFLINE') DEFAULT 'OFFLINE',
  `terakhir_dilihat` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `perangkat_iot`
--

INSERT INTO `perangkat_iot` (`id_perangkat`, `nama_perangkat`, `jenis_perangkat`, `ip_address`, `mac_address`, `status_power`, `terakhir_dilihat`) VALUES
(17, 'leptop_saya2', 'Laptop', '172.20.10.183', NULL, 'OFFLINE', '2026-06-30 05:26:29'),
(18, 'leptop_saya3', 'Laptop', '10.91.81.18', NULL, 'ON', '2026-06-30 05:26:29'),
(20, 'leptop_kominfo', 'Laptop', '192.168.8.51', NULL, 'ON', '2026-06-30 05:26:30');

-- --------------------------------------------------------

--
-- Table structure for table `system_logs`
--

CREATE TABLE `system_logs` (
  `id` int(11) NOT NULL,
  `log_type` varchar(20) NOT NULL COMMENT 'info, warning, error, success',
  `event_category` varchar(100) NOT NULL,
  `event_message` text NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `additional_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`additional_data`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_logs`
--

INSERT INTO `system_logs` (`id`, `log_type`, `event_category`, `event_message`, `user_id`, `ip_address`, `user_agent`, `additional_data`, `created_at`) VALUES
(1, 'info', 'user_activity', 'User admin melakukan: Tambah Hotspot - Menambahkan hotspot: Hotspot 7 (-3.9988068475805254, 122.5080624020697)', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', NULL, '2026-06-28 07:00:55'),
(2, 'success', 'login', 'User admin login ke sistem', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '{\"username\":\"admin\"}', '2026-06-30 05:19:19'),
(3, 'info', 'device_status', 'Perangkat leptop_saya3 berubah menjadi ON', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '{\"device_id\":\"18\",\"ip\":\"10.91.81.18\"}', '2026-06-30 05:19:22'),
(4, 'info', 'device_status', 'Perangkat leptop_kominfo berubah menjadi ON', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '{\"device_id\":\"20\",\"ip\":\"192.168.8.51\"}', '2026-06-30 05:19:22'),
(5, 'info', 'device_status', 'Perangkat leptop_saya3 berubah menjadi OFFLINE', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '{\"device_id\":\"18\",\"ip\":\"10.91.81.18\"}', '2026-06-30 05:19:39'),
(6, 'info', 'device_status', 'Perangkat leptop_kominfo berubah menjadi OFFLINE', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '{\"device_id\":\"20\",\"ip\":\"192.168.8.51\"}', '2026-06-30 05:19:40'),
(7, 'info', 'device_status', 'Perangkat leptop_saya3 berubah menjadi ON', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '{\"device_id\":\"18\",\"ip\":\"10.91.81.18\"}', '2026-06-30 05:19:51'),
(8, 'info', 'device_status', 'Perangkat leptop_kominfo berubah menjadi ON', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '{\"device_id\":\"20\",\"ip\":\"192.168.8.51\"}', '2026-06-30 05:19:51'),
(9, 'info', 'device_status', 'Perangkat leptop_kominfo berubah menjadi OFFLINE', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '{\"device_id\":\"20\",\"ip\":\"192.168.8.51\"}', '2026-06-30 05:24:00'),
(10, 'info', 'device_status', 'Perangkat leptop_saya2 berubah menjadi ON', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '{\"device_id\":\"17\",\"ip\":\"172.20.10.183\"}', '2026-06-30 05:24:01'),
(11, 'info', 'device_status', 'Perangkat leptop_saya3 berubah menjadi OFFLINE', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '{\"device_id\":\"18\",\"ip\":\"10.91.81.18\"}', '2026-06-30 05:24:02'),
(12, 'info', 'device_status', 'Perangkat leptop_saya2 berubah menjadi OFFLINE', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '{\"device_id\":\"17\",\"ip\":\"172.20.10.183\"}', '2026-06-30 05:24:29'),
(13, 'info', 'device_status', 'Perangkat leptop_saya3 berubah menjadi ON', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '{\"device_id\":\"18\",\"ip\":\"10.91.81.18\"}', '2026-06-30 05:24:29'),
(14, 'info', 'device_status', 'Perangkat leptop_kominfo berubah menjadi ON', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '{\"device_id\":\"20\",\"ip\":\"192.168.8.51\"}', '2026-06-30 05:24:29'),
(15, 'info', 'device_status', 'Perangkat leptop_kominfo berubah menjadi OFFLINE', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '{\"device_id\":\"20\",\"ip\":\"192.168.8.51\"}', '2026-06-30 05:25:00'),
(16, 'info', 'device_status', 'Perangkat leptop_saya3 berubah menjadi OFFLINE', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '{\"device_id\":\"18\",\"ip\":\"10.91.81.18\"}', '2026-06-30 05:25:30'),
(17, 'info', 'device_status', 'Perangkat leptop_kominfo berubah menjadi ON', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '{\"device_id\":\"20\",\"ip\":\"192.168.8.51\"}', '2026-06-30 05:25:30'),
(18, 'info', 'device_status', 'Perangkat leptop_saya3 berubah menjadi ON', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '{\"device_id\":\"18\",\"ip\":\"10.91.81.18\"}', '2026-06-30 05:25:59');

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`id`, `setting_key`, `setting_value`, `description`, `updated_at`) VALUES
(1, 'ping_timeout', '2000', 'Ping timeout threshold in ms', '2026-06-04 05:20:46'),
(2, 'scan_interval', '5', 'Network scan interval in minutes', '2026-06-04 05:20:46'),
(3, 'site_name', 'NetMon Monitoring System', NULL, '2026-06-04 07:40:24'),
(4, 'site_url', 'http://localhost/projek_python/', NULL, '2026-06-04 07:40:24'),
(5, 'timezone', 'Asia/Makassar', NULL, '2026-06-04 07:40:24'),
(6, 'alert_threshold', '85', NULL, '2026-06-04 07:40:24'),
(7, 'session_timeout', '60', NULL, '2026-06-04 07:40:24'),
(8, 'email_notification', 'admin@netmon.id', NULL, '2026-06-06 07:11:27'),
(9, 'send_email_alert', '1', NULL, '2026-06-06 07:11:27'),
(10, 'enforce_https', '1', NULL, '2026-06-06 07:11:27'),
(11, 'two_factor', '1', NULL, '2026-06-06 07:11:27'),
(12, 'ping_interval', '30', NULL, '2026-06-06 07:11:27'),
(13, 'timeout_threshold', '1000', NULL, '2026-06-06 07:11:27'),
(14, 'retry_count', '3', NULL, '2026-06-06 07:11:27'),
(15, 'smtp_server', 'smtp.gmail.com', NULL, '2026-06-06 07:11:27'),
(16, 'smtp_port', '587', NULL, '2026-06-06 07:11:27'),
(17, 'smtp_username', 'admin@netmon.id', NULL, '2026-06-06 07:11:27'),
(18, 'auto_backup', 'weekly', NULL, '2026-06-06 07:11:27'),
(19, 'backup_location', 'C:/xampp/htdocs/projek_python/backup/', NULL, '2026-06-06 07:11:27');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('super_admin','admin','operator','guest') DEFAULT 'guest',
  `avatar` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `email_verified` tinyint(4) DEFAULT 0,
  `otp_code` varchar(10) DEFAULT NULL,
  `otp_expires` datetime DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `role`, `avatar`, `status`, `email_verified`, `otp_code`, `otp_expires`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@netmon.id', '$2a$12$FkpOemY4vWXejjABWEYk.e.ir726b7m/6kE9TG46h76lbaPt5kMoC', 'Administrator NetMon', 'super_admin', NULL, 'active', 1, NULL, NULL, '2026-06-30 13:19:19', '2026-06-04 05:20:46', '2026-06-30 05:19:19'),
(26, 'nandar', 'nandar123@gmail.com', '$2y$10$egXpYDnEDpE8t1SQhfREYezVC7ZCNBUfJm1MhJOwLiW8F7EPrKrw6', 'nandar_mantap', 'guest', NULL, 'active', 0, NULL, NULL, '2026-06-20 00:49:34', '2026-06-06 16:34:56', '2026-06-19 16:49:34'),
(27, 'ali', 'ali123@gmail.com', '$2y$10$3oREQbhk1QxuXvnfZXooNeY2eSPt9Z7B/BmnWR7nl5xS7Ob0qDGMu', 'ali zulfikar', 'operator', NULL, 'active', 0, NULL, NULL, '2026-06-15 11:38:56', '2026-06-06 16:52:10', '2026-06-15 03:38:56'),
(28, 'diva', 'diva123@gmail.com', '$2y$10$Df7a0ZyJyvdrL2t8bDxyYeXUjGiuerha9xUvqSPWsLOEnTehV5uIG', 'diva lutfiah', 'admin', NULL, 'active', 0, NULL, NULL, '2026-06-20 00:49:48', '2026-06-06 16:53:31', '2026-06-19 16:49:48');

-- --------------------------------------------------------

--
-- Table structure for table `wifi_monitoring`
--

CREATE TABLE `wifi_monitoring` (
  `id` int(11) NOT NULL,
  `total_users` int(11) DEFAULT 0,
  `active_users` int(11) DEFAULT 0,
  `bandwidth_usage` decimal(10,2) DEFAULT 0.00,
  `total_devices` int(11) DEFAULT 0,
  `signal_strength` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wifi_monitoring`
--

INSERT INTO `wifi_monitoring` (`id`, `total_users`, `active_users`, `bandwidth_usage`, `total_devices`, `signal_strength`, `created_at`) VALUES
(1, 41, 19, 47.00, 5, 83, '2026-06-26 06:14:07'),
(2, 24, 18, 37.00, 7, 73, '2026-06-26 07:14:07'),
(3, 34, 29, 22.00, 4, 75, '2026-06-26 08:14:07'),
(4, 47, 27, 53.00, 3, 86, '2026-06-26 09:14:07'),
(5, 45, 12, 67.00, 6, 65, '2026-06-26 10:14:07'),
(6, 36, 12, 41.00, 5, 88, '2026-06-26 11:14:07'),
(7, 38, 27, 36.00, 7, 89, '2026-06-26 12:14:07'),
(8, 37, 16, 41.00, 5, 69, '2026-06-26 13:14:07'),
(9, 25, 25, 53.00, 7, 70, '2026-06-26 14:14:07'),
(10, 26, 16, 33.00, 6, 89, '2026-06-26 15:14:07'),
(11, 46, 16, 65.00, 5, 69, '2026-06-26 16:14:07'),
(12, 50, 11, 30.00, 4, 87, '2026-06-26 17:14:07'),
(13, 43, 17, 61.00, 5, 93, '2026-06-26 18:14:07'),
(14, 34, 14, 37.00, 3, 68, '2026-06-26 19:14:07'),
(15, 21, 26, 53.00, 6, 83, '2026-06-26 20:14:07'),
(16, 38, 28, 66.00, 7, 86, '2026-06-26 21:14:07'),
(17, 33, 19, 26.00, 3, 64, '2026-06-26 22:14:07'),
(18, 23, 12, 20.00, 7, 81, '2026-06-26 23:14:07'),
(19, 20, 28, 71.00, 4, 63, '2026-06-27 00:14:07'),
(20, 26, 21, 68.00, 3, 71, '2026-06-27 01:14:07'),
(21, 24, 17, 76.00, 5, 62, '2026-06-27 02:14:07'),
(22, 32, 26, 58.00, 4, 83, '2026-06-27 03:14:07'),
(23, 35, 10, 61.00, 4, 76, '2026-06-27 04:14:07'),
(24, 39, 23, 59.00, 6, 91, '2026-06-27 05:14:07'),
(25, 46, 12, 28.00, 6, 94, '2026-06-27 06:14:07'),
(26, 25, 15, 50.00, 5, 100, '2026-06-27 06:14:43'),
(27, 25, 15, 50.00, 5, 100, '2026-06-27 06:14:51'),
(28, 25, 15, 50.00, 5, 100, '2026-06-27 06:14:56'),
(29, 25, 15, 50.00, 5, 100, '2026-06-27 06:15:04'),
(30, 25, 15, 50.00, 5, 100, '2026-06-27 06:15:33'),
(31, 25, 15, 50.00, 5, 100, '2026-06-27 06:16:03'),
(32, 25, 15, 50.00, 5, 100, '2026-06-27 06:16:33'),
(33, 25, 15, 50.00, 5, 100, '2026-06-27 06:16:41'),
(34, 25, 15, 50.00, 5, 100, '2026-06-27 06:17:00'),
(35, 25, 15, 50.00, 5, 100, '2026-06-27 06:17:17'),
(36, 25, 15, 50.00, 5, 100, '2026-06-27 06:17:47'),
(37, 25, 15, 50.00, 5, 100, '2026-06-27 06:18:19'),
(38, 25, 15, 50.00, 5, 100, '2026-06-27 06:18:48'),
(39, 25, 15, 50.00, 5, 100, '2026-06-27 06:19:19'),
(40, 25, 15, 50.00, 5, 100, '2026-06-27 06:19:51'),
(41, 25, 15, 50.00, 5, 100, '2026-06-27 06:20:16'),
(42, 20, 12, 40.00, 4, 80, '2026-06-27 06:20:59'),
(43, 25, 15, 50.00, 5, 100, '2026-06-27 06:21:52'),
(44, 25, 15, 50.00, 5, 100, '2026-06-27 06:34:26'),
(45, 25, 15, 50.00, 5, 100, '2026-06-27 06:35:49'),
(46, 25, 15, 50.00, 5, 100, '2026-06-27 06:35:53'),
(47, 25, 15, 50.00, 5, 100, '2026-06-27 06:35:59'),
(48, 25, 15, 50.00, 5, 100, '2026-06-27 06:36:45'),
(49, 25, 15, 50.00, 5, 100, '2026-06-27 06:37:48'),
(50, 25, 15, 50.00, 5, 100, '2026-06-27 06:38:48'),
(51, 25, 15, 50.00, 5, 100, '2026-06-27 06:39:46'),
(52, 25, 15, 50.00, 5, 100, '2026-06-27 06:40:04'),
(53, 25, 15, 50.00, 5, 100, '2026-06-27 06:41:04'),
(54, 25, 15, 50.00, 5, 100, '2026-06-27 06:42:04'),
(55, 25, 15, 50.00, 5, 100, '2026-06-27 06:43:06'),
(56, 25, 15, 50.00, 5, 100, '2026-06-27 06:44:05'),
(57, 25, 15, 50.00, 5, 100, '2026-06-27 06:45:04'),
(58, 25, 15, 50.00, 5, 100, '2026-06-27 06:46:07'),
(59, 25, 15, 50.00, 5, 100, '2026-06-27 06:47:56'),
(60, 25, 15, 50.00, 5, 100, '2026-06-27 06:48:51'),
(61, 25, 15, 50.00, 5, 100, '2026-06-27 06:49:51'),
(62, 25, 15, 50.00, 5, 100, '2026-06-27 06:50:51'),
(63, 25, 15, 50.00, 5, 100, '2026-06-27 06:51:51'),
(64, 25, 15, 50.00, 5, 100, '2026-06-27 06:52:51'),
(65, 25, 15, 50.00, 5, 100, '2026-06-27 06:53:51'),
(66, 25, 15, 50.00, 5, 100, '2026-06-27 06:54:51'),
(67, 25, 15, 50.00, 5, 100, '2026-06-27 06:55:51'),
(68, 25, 15, 50.00, 5, 100, '2026-06-27 06:56:05'),
(69, 25, 15, 50.00, 5, 100, '2026-06-27 06:57:05'),
(70, 25, 15, 50.00, 5, 100, '2026-06-27 06:58:54'),
(71, 20, 12, 40.00, 4, 80, '2026-06-27 06:59:57'),
(72, 25, 15, 50.00, 5, 100, '2026-06-27 07:00:51'),
(73, 25, 15, 50.00, 5, 100, '2026-06-27 07:01:51'),
(74, 25, 15, 50.00, 5, 100, '2026-06-27 07:02:57'),
(75, 25, 15, 50.00, 5, 100, '2026-06-27 07:03:51'),
(76, 25, 15, 50.00, 5, 100, '2026-06-27 13:17:27'),
(77, 25, 15, 50.00, 5, 100, '2026-06-27 13:17:57'),
(78, 25, 15, 50.00, 5, 100, '2026-06-27 13:18:12'),
(79, 25, 15, 50.00, 5, 100, '2026-06-27 13:18:31'),
(80, 25, 15, 50.00, 5, 100, '2026-06-27 13:18:37'),
(81, 20, 12, 40.00, 4, 80, '2026-06-27 13:19:56'),
(82, 25, 15, 50.00, 5, 100, '2026-06-27 13:20:34'),
(83, 25, 15, 50.00, 5, 100, '2026-06-27 13:21:38'),
(84, 25, 15, 50.00, 5, 100, '2026-06-27 13:22:35'),
(85, 25, 15, 50.00, 5, 100, '2026-06-27 13:23:35'),
(86, 25, 15, 50.00, 5, 100, '2026-06-27 13:24:36'),
(87, 25, 15, 50.00, 5, 100, '2026-06-27 13:29:13'),
(88, 25, 15, 50.00, 5, 100, '2026-06-28 05:56:12'),
(89, 25, 15, 50.00, 5, 100, '2026-06-28 05:56:39'),
(90, 25, 15, 50.00, 5, 100, '2026-06-28 05:57:39'),
(91, 25, 15, 50.00, 5, 100, '2026-06-28 05:58:39'),
(92, 25, 15, 50.00, 5, 100, '2026-06-28 06:04:39'),
(93, 25, 15, 50.00, 5, 100, '2026-06-28 06:05:39'),
(94, 25, 15, 50.00, 5, 100, '2026-06-28 06:06:39'),
(95, 25, 15, 50.00, 5, 100, '2026-06-28 06:07:39'),
(96, 25, 15, 50.00, 5, 100, '2026-06-28 06:08:45'),
(97, 25, 15, 50.00, 5, 100, '2026-06-28 06:09:45'),
(98, 25, 15, 50.00, 5, 100, '2026-06-28 06:28:03'),
(99, 25, 15, 50.00, 5, 100, '2026-06-28 06:28:05'),
(100, 25, 15, 50.00, 5, 100, '2026-06-28 06:28:13'),
(101, 25, 15, 50.00, 5, 100, '2026-06-28 06:42:39'),
(102, 25, 15, 50.00, 5, 100, '2026-06-28 06:50:56'),
(103, 25, 15, 50.00, 5, 100, '2026-06-28 07:00:12'),
(104, 25, 15, 50.00, 5, 100, '2026-06-28 07:01:41'),
(105, 25, 15, 50.00, 5, 100, '2026-06-28 07:02:41'),
(106, 25, 15, 50.00, 5, 100, '2026-06-28 07:03:41'),
(107, 25, 15, 50.00, 5, 100, '2026-06-28 07:04:41'),
(108, 25, 15, 50.00, 5, 100, '2026-06-28 07:05:41'),
(109, 25, 15, 50.00, 5, 100, '2026-06-28 07:06:41'),
(110, 25, 15, 50.00, 5, 100, '2026-06-28 07:07:41'),
(111, 25, 15, 50.00, 5, 100, '2026-06-28 07:08:41'),
(112, 25, 15, 50.00, 5, 100, '2026-06-28 07:09:41'),
(113, 25, 15, 50.00, 5, 100, '2026-06-28 07:10:41'),
(114, 25, 15, 50.00, 5, 100, '2026-06-28 07:11:41'),
(115, 25, 15, 50.00, 5, 100, '2026-06-28 07:12:41'),
(116, 25, 15, 50.00, 5, 100, '2026-06-28 07:13:41'),
(117, 25, 15, 50.00, 5, 100, '2026-06-28 07:14:41'),
(118, 25, 15, 50.00, 5, 100, '2026-06-28 07:15:41'),
(119, 25, 15, 50.00, 5, 100, '2026-06-28 07:16:41'),
(120, 25, 15, 50.00, 5, 100, '2026-06-28 07:17:41'),
(121, 25, 15, 50.00, 5, 100, '2026-06-28 07:18:41'),
(122, 25, 15, 50.00, 5, 100, '2026-06-28 07:19:41'),
(123, 25, 15, 50.00, 5, 100, '2026-06-28 07:20:41'),
(124, 25, 15, 50.00, 5, 100, '2026-06-28 07:21:41'),
(125, 25, 15, 50.00, 5, 100, '2026-06-28 07:22:41'),
(126, 25, 15, 50.00, 5, 100, '2026-06-28 07:23:41'),
(127, 25, 15, 50.00, 5, 100, '2026-06-28 07:24:41'),
(128, 25, 15, 50.00, 5, 100, '2026-06-28 07:25:41'),
(129, 25, 15, 50.00, 5, 100, '2026-06-28 07:26:41'),
(130, 25, 15, 50.00, 5, 100, '2026-06-28 07:27:42'),
(131, 25, 15, 50.00, 5, 100, '2026-06-28 07:28:42'),
(132, 25, 15, 50.00, 5, 100, '2026-06-28 07:29:42'),
(133, 25, 15, 50.00, 5, 100, '2026-06-28 07:30:45'),
(134, 25, 15, 50.00, 5, 100, '2026-06-28 07:31:45'),
(135, 25, 15, 50.00, 5, 100, '2026-06-28 07:32:45'),
(136, 25, 15, 50.00, 5, 100, '2026-06-28 07:33:45'),
(137, 25, 15, 50.00, 5, 100, '2026-06-28 14:45:40'),
(138, 25, 15, 50.00, 5, 100, '2026-06-28 14:46:17'),
(139, 25, 15, 50.00, 5, 100, '2026-06-30 05:19:25'),
(140, 25, 15, 50.00, 5, 100, '2026-06-30 05:24:07');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `bandwidth_history`
--
ALTER TABLE `bandwidth_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `connected_devices`
--
ALTER TABLE `connected_devices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mac_address` (`mac_address`);

--
-- Indexes for table `iot_devices`
--
ALTER TABLE `iot_devices`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `log_energi`
--
ALTER TABLE `log_energi`
  ADD PRIMARY KEY (`id_energi`),
  ADD KEY `id_perangkat` (`id_perangkat`);

--
-- Indexes for table `network_devices`
--
ALTER TABLE `network_devices`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `network_logs`
--
ALTER TABLE `network_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `device_id` (`device_id`);

--
-- Indexes for table `pengaturan`
--
ALTER TABLE `pengaturan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `perangkat_iot`
--
ALTER TABLE `perangkat_iot`
  ADD PRIMARY KEY (`id_perangkat`);

--
-- Indexes for table `system_logs`
--
ALTER TABLE `system_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_log_type` (`log_type`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `wifi_monitoring`
--
ALTER TABLE `wifi_monitoring`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `bandwidth_history`
--
ALTER TABLE `bandwidth_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `connected_devices`
--
ALTER TABLE `connected_devices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=716;

--
-- AUTO_INCREMENT for table `iot_devices`
--
ALTER TABLE `iot_devices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `log_energi`
--
ALTER TABLE `log_energi`
  MODIFY `id_energi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `network_devices`
--
ALTER TABLE `network_devices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `network_logs`
--
ALTER TABLE `network_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pengaturan`
--
ALTER TABLE `pengaturan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `perangkat_iot`
--
ALTER TABLE `perangkat_iot`
  MODIFY `id_perangkat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `system_logs`
--
ALTER TABLE `system_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `wifi_monitoring`
--
ALTER TABLE `wifi_monitoring`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=141;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `log_energi`
--
ALTER TABLE `log_energi`
  ADD CONSTRAINT `log_energi_ibfk_1` FOREIGN KEY (`id_perangkat`) REFERENCES `perangkat_iot` (`id_perangkat`) ON DELETE CASCADE;

--
-- Constraints for table `network_logs`
--
ALTER TABLE `network_logs`
  ADD CONSTRAINT `network_logs_ibfk_1` FOREIGN KEY (`device_id`) REFERENCES `network_devices` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
