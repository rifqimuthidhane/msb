-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 18, 2025 at 04:06 AM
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
-- Database: `msb_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `accessibilities`
--

CREATE TABLE `accessibilities` (
  `id` int(11) NOT NULL,
  `project_id` int(11) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `duration` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `accessibilities`
--

INSERT INTO `accessibilities` (`id`, `project_id`, `name`, `duration`, `created_at`) VALUES
(1, 1, 'Sarana Pendidikan', '5 Menit', '2025-09-08 05:59:31'),
(2, 1, 'Tol Sawangan', '15 Menit', '2025-09-08 05:59:31'),
(3, 1, 'Stasiun Citayam', '30 Menit', '2025-09-08 05:59:31'),
(4, 1, 'Rumah Sakit', '5 Menit', '2025-09-08 05:59:31'),
(5, 1, 'Pasar Tradisional', '10 Menit', '2025-09-08 05:59:31'),
(6, 1, 'The Park Sawangan', '15 Menit', '2025-09-08 05:59:31'),
(7, 2, 'Rumah Sakit', '10 Menit', '2025-09-10 04:35:36'),
(8, 2, 'Pasar Tradisional', '10 Menit', '2025-09-10 04:35:36'),
(9, 2, 'Tol Desari', '15 Menit', '2025-09-10 04:35:36'),
(10, 2, 'The Park Sawangan', '15 Menit', '2025-09-10 04:35:36'),
(11, 2, 'Stasiun Citayam', '30 Menit', '2025-09-10 04:35:36'),
(12, 2, 'Sarana Pendidikan', '5 Menit', '2025-09-10 04:48:16');

-- --------------------------------------------------------

--
-- Table structure for table `activities`
--

CREATE TABLE `activities` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `table_name` varchar(100) NOT NULL,
  `record_id` int(11) DEFAULT NULL,
  `action` enum('insert','update','delete') NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activities`
--

INSERT INTO `activities` (`id`, `user_id`, `table_name`, `record_id`, `action`, `description`, `created_at`) VALUES
(1, 1, 'companies', 1, 'update', 'Update profil perusahaan', '2025-09-12 07:25:43'),
(2, 1, 'companies', 1, 'update', 'Update profil perusahaan', '2025-09-12 07:28:09'),
(3, 1, 'companies', 1, 'update', 'Update profil perusahaan', '2025-09-12 07:30:35'),
(4, 1, 'companies', 1, 'update', 'Update profil perusahaan', '2025-09-12 07:33:03'),
(5, 1, 'companies', 1, 'update', 'Update profil perusahaan', '2025-09-12 08:00:39'),
(6, 1, 'projects', 3, 'insert', 'Tambah project: test', '2025-09-12 08:13:08'),
(7, 1, 'projects', 3, 'update', 'Update project: test', '2025-09-12 08:48:26'),
(8, 1, 'projects', 3, 'update', 'Update project: test', '2025-09-12 08:49:39'),
(9, 1, 'projects', 3, 'update', 'Update project: test', '2025-09-12 08:49:56'),
(10, 1, 'projects', 3, 'delete', 'Hapus project: test', '2025-09-12 08:52:56'),
(11, 1, 'projects', 2, 'delete', 'Hapus project: Grand Haikal 1', '2025-09-12 08:56:13'),
(12, 1, 'projects', 4, 'insert', 'Tambah project: Grand Haikal 1', '2025-09-12 08:58:26'),
(13, 1, 'projects', 5, 'insert', 'Tambah project: test', '2025-09-12 09:01:13'),
(14, 1, 'projects', 5, 'delete', 'Hapus project: test', '2025-09-12 09:01:38'),
(15, 1, 'projects', 4, 'delete', 'Hapus project: Grand Haikal 1', '2025-09-12 09:03:19'),
(16, 1, 'projects', 6, 'insert', 'Tambah project: Grand Haikal 1', '2025-09-12 09:24:46'),
(17, 1, 'projects', 6, 'delete', 'Hapus project: Grand Haikal 1', '2025-09-13 01:58:56'),
(18, 1, 'projects', 7, 'insert', 'Tambah project: Grand Haikal 1', '2025-09-13 02:01:08'),
(19, 1, 'projects', 7, 'update', 'Update project: Grand Haikal 1', '2025-09-13 02:06:27'),
(20, 1, 'projects', 7, 'update', 'Update project: Grand Haikal 1', '2025-09-13 02:15:31'),
(21, 1, 'projects', 7, 'update', 'Update project: Grand Haikal 1', '2025-09-13 02:15:37'),
(22, 1, 'projects', 7, 'update', 'Update project: Grand Haikal 1', '2025-09-13 02:26:42'),
(23, 1, 'projects', 7, 'update', 'Update project: Grand Haikal 1', '2025-09-13 02:27:27'),
(24, 1, 'projects', 7, 'update', 'Update project: Grand Haikal 1', '2025-09-13 02:27:33'),
(25, 1, 'projects', 7, 'update', 'Update project: Grand Haikal 1', '2025-09-13 02:28:03'),
(26, 1, 'projects', 7, 'update', 'Update project: Grand Haikal 1', '2025-09-13 02:28:11'),
(27, 1, 'projects', 7, 'update', 'Update project: Grand Haikal 1', '2025-09-13 02:29:32'),
(28, 1, 'accessibilities', 7, 'insert', 'Tambah aksesibilitas \'Sarana Pendidikan\' ke project \'Grand Haikal 1\'', '2025-09-13 04:24:58'),
(29, 1, 'accessibilities', 8, 'insert', 'Tambah aksesibilitas \'Stasiun Citayam\' ke project \'Grand Haikal 1\'', '2025-09-13 04:24:58'),
(30, 1, 'accessibilities', 7, 'delete', 'Hapus aksesibilitas \'Sarana Pendidikan\' dari project \'Grand Haikal 1\'', '2025-09-13 05:00:39'),
(31, 1, 'accessibilities', 8, 'update', 'Ubah aksesibilitas \'Stasiun Citaya\' pada project ID 7', '2025-09-13 05:30:04'),
(32, 1, 'accessibilities', 8, 'update', 'Ubah aksesibilitas \'Stasiun Citayam\' pada project ID 7', '2025-09-13 05:30:10'),
(33, 1, 'units', 4, 'insert', 'Tambah unit aaa', '2025-09-13 06:18:43'),
(34, 1, 'projects', 8, 'insert', 'Tambah project: test-2', '2025-09-13 06:27:04'),
(35, 1, 'projects', 8, 'delete', 'Hapus project: test-2', '2025-09-13 06:27:46'),
(36, 1, 'projects', 7, 'delete', 'Hapus project: Grand Haikal 1', '2025-09-13 06:27:51'),
(37, 1, 'projects', 9, 'insert', 'Tambah project: a', '2025-09-13 06:35:20'),
(38, 1, 'projects', 9, 'update', 'Update project: a', '2025-09-13 06:35:43'),
(39, 1, 'projects', 9, 'update', 'Update project: a', '2025-09-13 06:36:00'),
(40, 1, 'projects', 9, 'update', 'Update project: a', '2025-09-13 06:42:26'),
(41, 1, 'projects', 9, 'update', 'Update project: a', '2025-09-13 06:44:00'),
(42, 1, 'projects', 9, 'update', 'Update project: a', '2025-09-13 06:45:54'),
(43, 1, 'projects', 9, 'update', 'Update project: a', '2025-09-13 06:52:54'),
(44, 1, 'projects', 9, 'update', 'Update project: aaa', '2025-09-13 06:55:35'),
(45, 1, 'projects', NULL, 'update', 'Update project: aaa', '2025-09-13 07:06:26'),
(46, 1, 'projects', NULL, 'update', 'Update project: aaa', '2025-09-13 07:06:33'),
(47, 1, 'projects', 9, 'update', 'Update project: aaa', '2025-09-13 07:08:16'),
(48, 1, 'projects', 9, 'update', 'Update project: aaa', '2025-09-13 07:11:28'),
(49, 1, 'projects', 9, 'update', 'Update project: aaa', '2025-09-13 07:11:37'),
(50, 1, 'projects', 9, 'update', 'Update project: aaa', '2025-09-13 07:12:24'),
(51, 1, 'projects', 9, 'update', 'Update project: a', '2025-09-13 07:13:33'),
(52, 1, 'projects', 9, 'update', 'Update project: a', '2025-09-13 07:14:08'),
(53, 1, 'projects', 9, 'update', 'Update project: a', '2025-09-13 07:14:32'),
(54, 1, 'projects', 9, 'delete', 'Hapus project: a', '2025-09-13 07:27:45'),
(55, 1, 'projects', 10, 'insert', 'Tambah project: a', '2025-09-13 07:28:25'),
(56, 1, 'projects', 10, 'update', 'Update project: aaaa', '2025-09-13 07:28:40'),
(57, 1, 'projects', 10, 'update', 'Update project: aaaa aaa', '2025-09-13 07:30:17'),
(58, 1, 'projects', 10, 'update', 'Update project: aaaa aaa', '2025-09-13 07:30:48'),
(59, 1, 'projects', 10, 'update', 'Update project: aaaa aaa', '2025-09-13 07:33:20'),
(60, 1, 'projects', 10, 'delete', 'Hapus project: aaaa aaa', '2025-09-13 07:33:41'),
(61, 1, 'projects', 11, 'insert', 'Tambah project: Grand Haikal 1', '2025-09-13 07:36:11'),
(62, 1, 'accessibilities', 9, 'insert', 'Tambah aksesibilitas \'A\' ke project \'Grand Haikal 1\'', '2025-09-13 07:36:33'),
(63, 1, 'units', 5, 'insert', 'Tambah unit Dai', '2025-09-13 07:40:22'),
(64, 1, 'units', 5, 'delete', 'Hapus unit ID 5', '2025-09-13 07:47:59'),
(65, 1, 'units', 6, 'insert', 'Tambah unit Dai', '2025-09-13 07:58:24'),
(66, 1, 'units', 7, 'insert', 'Tambah unit Dai', '2025-09-13 08:02:49'),
(67, 1, 'units', 8, 'insert', 'Tambah unit Dai', '2025-09-13 08:13:47'),
(68, 1, 'units', 8, 'delete', 'Hapus unit ID 8', '2025-09-13 08:14:04'),
(69, 1, 'units', 7, 'delete', 'Hapus unit ID 7', '2025-09-13 08:14:05'),
(70, 1, 'units', 6, 'delete', 'Hapus unit ID 6', '2025-09-13 08:14:07'),
(71, 1, 'units', 9, 'insert', 'Tambah unit Dai', '2025-09-13 08:14:33'),
(72, 1, 'units', 9, 'update', 'Update unit Dai', '2025-09-13 08:15:31'),
(73, 1, 'galleries', 82, 'insert', 'Tambah gambar project ke project ID 11', '2025-09-13 09:03:50'),
(74, 1, 'galleries', 83, 'insert', 'Tambah gambar project ke project ID 11', '2025-09-13 09:03:57'),
(75, 1, 'galleries', 83, 'delete', 'Hapus gambar ID 83', '2025-09-13 09:22:48'),
(76, 1, 'galleries', 84, 'insert', 'Tambah gambar testimonial', '2025-09-15 05:34:19'),
(77, 1, 'galleries', 84, 'delete', 'Hapus gambar ID 84', '2025-09-15 05:34:45'),
(78, 1, 'users', 2, 'insert', 'Tambah admin baru: Jonathan', '2025-09-15 06:23:23'),
(79, 2, 'projects', 11, 'update', 'Update project: Grand Haikal 1', '2025-09-15 06:55:36'),
(80, 2, 'projects', 1, 'update', 'Update project: Gardenia Residence', '2025-09-15 06:55:44'),
(81, 2, 'projects', 14, 'update', 'Update project: Grand Haikal 1', '2025-09-15 07:03:42'),
(82, 2, 'galleries', 85, 'insert', 'Tambah gambar testimonial', '2025-09-15 07:07:39'),
(83, 2, 'galleries', 86, 'insert', 'Tambah gambar testimonial', '2025-09-15 07:08:02'),
(84, 2, 'galleries', 87, 'insert', 'Tambah gambar brosur', '2025-09-15 07:08:31'),
(85, 2, 'projects', 11, 'update', 'Update project: Grand Haikal 1', '2025-09-15 07:33:53'),
(86, 2, 'companies', 1, 'update', 'Update profil perusahaan', '2025-09-15 08:12:08'),
(87, 2, 'companies', 1, 'update', 'Update profil perusahaan', '2025-09-15 08:17:23'),
(88, 2, 'companies', 1, 'update', 'Update profil perusahaan', '2025-09-15 08:20:57'),
(89, 2, 'companies', 1, 'update', 'Update profil perusahaan', '2025-09-15 08:21:34'),
(90, 2, 'companies', 1, 'update', 'Update profil perusahaan', '2025-09-15 08:41:36'),
(91, 2, 'companies', 1, 'update', 'Update profil perusahaan', '2025-09-15 08:41:48'),
(92, 2, 'projects', 11, 'update', 'Update project: Grand Haikal 1', '2025-09-15 08:42:26'),
(93, 2, 'galleries', 88, 'insert', 'Tambah gambar unit', '2025-09-15 09:01:07'),
(94, 2, 'galleries', 89, 'insert', 'Tambah gambar unit', '2025-09-15 09:01:29'),
(95, 2, 'galleries', 90, 'insert', 'Tambah gambar unit', '2025-09-15 09:13:55'),
(96, 2, 'galleries', 86, 'delete', 'Hapus gambar ID 86', '2025-09-15 09:25:27'),
(97, 2, 'galleries', 85, 'delete', 'Hapus gambar ID 85', '2025-09-15 09:25:29'),
(98, 2, 'galleries', 91, 'insert', 'Tambah gambar testimonial', '2025-09-15 09:25:49'),
(99, 2, 'galleries', 91, 'delete', 'Hapus gambar ID 91', '2025-09-15 09:25:54'),
(100, 2, 'galleries', 87, 'delete', 'Hapus gambar ID 87', '2025-09-15 09:26:05'),
(101, 2, 'units', 9, 'delete', 'Hapus unit ID 9', '2025-09-15 09:29:31'),
(102, 2, 'units', 10, 'insert', 'Tambah unit a', '2025-09-15 09:30:17'),
(103, 2, 'units', 10, 'update', 'Update unit a', '2025-09-15 09:30:43'),
(104, 2, 'units', 10, 'delete', 'Hapus unit ID 10', '2025-09-15 09:30:51'),
(105, 2, 'units', 11, 'insert', 'Tambah unit aaa', '2025-09-15 09:34:33'),
(106, 2, 'units', 11, 'update', 'Update unit aaa', '2025-09-15 09:34:41'),
(107, 2, 'units', 11, 'update', 'Update unit aaa', '2025-09-15 09:34:52'),
(108, 2, 'units', 11, 'update', 'Update unit aaa', '2025-09-15 09:35:15'),
(109, 2, 'units', 11, 'update', 'Update unit aaa', '2025-09-15 09:39:41'),
(110, 2, 'units', 11, 'delete', 'Hapus unit ID 11', '2025-09-15 09:39:47'),
(111, 2, 'siteplan', 1, 'insert', 'Tambah siteplan ke project ID 1', '2025-09-16 01:47:12'),
(112, 2, 'siteplan', 2, 'insert', 'Tambah siteplan ke project ID 1', '2025-09-16 01:47:49'),
(113, 2, 'siteplan', 1, 'delete', 'Hapus siteplan ID 1', '2025-09-16 01:52:04'),
(114, 2, 'siteplan', 2, 'delete', 'Hapus siteplan ID 2', '2025-09-16 01:52:10'),
(115, 2, 'projects', 1, 'delete', 'Hapus project: Gardenia Residence', '2025-09-16 01:52:20'),
(116, 2, 'projects', 15, 'insert', 'Tambah project: Gardenia Residence', '2025-09-16 01:58:57'),
(117, 2, 'siteplan', 3, 'insert', 'Tambah siteplan ke project ID 15', '2025-09-16 01:59:49'),
(118, 2, 'units', 12, 'insert', 'Tambah unit Daisy', '2025-09-16 02:02:34'),
(119, 2, 'units', 12, 'update', 'Update unit Daisy', '2025-09-16 02:05:12'),
(120, 2, 'units', 12, 'update', 'Update unit Daisy', '2025-09-16 02:05:22'),
(121, 2, 'projects', 15, 'update', 'Update project: Gardenia Residence', '2025-09-16 02:05:29'),
(122, 2, 'galleries', 92, 'insert', 'Tambah gambar project', '2025-09-16 02:06:03'),
(123, 2, 'galleries', 93, 'insert', 'Tambah gambar project', '2025-09-16 02:06:17'),
(124, 2, 'galleries', 94, 'insert', 'Tambah gambar project', '2025-09-16 02:06:35'),
(125, 1, 'galleries', 11, 'insert', 'Tambah gambar testimonial', '2025-09-16 08:26:18'),
(126, 1, 'galleries', 12, 'insert', 'Tambah gambar testimonial', '2025-09-16 08:26:46'),
(127, 1, 'galleries', 12, 'delete', 'Hapus gambar ID 12', '2025-09-16 08:28:16'),
(128, 1, 'galleries', 11, 'delete', 'Hapus gambar ID 11', '2025-09-16 08:28:17'),
(129, 1, 'galleries', 13, 'insert', 'Tambah gambar brosur', '2025-09-16 08:31:46'),
(130, 1, 'galleries', 14, 'insert', 'Tambah gambar brosur', '2025-09-16 08:32:06'),
(131, 1, 'galleries', 15, 'insert', 'Tambah gambar brosur', '2025-09-16 08:41:52'),
(132, 1, 'galleries', 15, 'delete', 'Hapus gambar ID 15', '2025-09-16 08:42:05'),
(133, 1, 'galleries', 16, 'insert', 'Tambah gambar testimonial', '2025-09-16 08:46:47'),
(134, 1, 'galleries', 16, 'delete', 'Hapus gambar ID 16', '2025-09-16 08:48:50'),
(135, 1, 'galleries', 17, 'insert', 'Tambah gambar brosur', '2025-09-16 08:48:57'),
(136, 1, 'galleries', 17, 'delete', 'Hapus gambar ID 17', '2025-09-16 08:50:29'),
(137, 1, 'galleries', 18, 'insert', 'Tambah gambar project', '2025-09-16 08:56:44'),
(138, 1, 'galleries', 19, 'insert', 'Tambah gambar project', '2025-09-16 08:56:57'),
(139, 1, 'galleries', 20, 'insert', 'Tambah gambar brosur', '2025-09-16 08:58:35'),
(140, 1, 'galleries', 20, 'delete', 'Hapus gambar ID 20', '2025-09-16 08:58:44'),
(141, 1, 'galleries', 21, 'insert', 'Tambah gambar brosur', '2025-09-16 08:58:56'),
(142, 1, 'galleries', 21, 'delete', 'Hapus gambar ID 21', '2025-09-16 09:01:21'),
(143, 1, 'projects', 1, 'update', 'Update project: Jonathan Residence', '2025-09-17 01:50:00'),
(144, 1, 'galleries', 22, 'insert', 'Tambah gambar project', '2025-09-17 01:51:02'),
(145, 1, 'galleries', 22, 'delete', 'Hapus gambar ID 22', '2025-09-17 01:51:31'),
(146, 1, 'units', 1, 'update', 'Update unit Type Ruliano', '2025-09-17 01:52:04'),
(147, 1, 'units', 1, 'update', 'Update unit Type Ruliano', '2025-09-17 01:52:45'),
(148, 1, 'units', 1, 'update', 'Update unit Type lobang', '2025-09-17 01:55:14'),
(149, 1, 'units', 1, 'update', 'Update unit Type lobang', '2025-09-17 01:57:07'),
(150, 1, 'units', 1, 'update', 'Update unit Type DAISY', '2025-09-17 01:57:48'),
(151, 1, 'units', 3, 'update', 'Update unit Type PRIMEROSE', '2025-09-17 01:58:20'),
(152, 1, 'units', 2, 'update', 'Update unit Type DAISY ELITE', '2025-09-17 01:58:45'),
(153, 1, 'projects', 1, 'update', 'Update project: Gardenia Residence', '2025-09-17 01:59:28'),
(154, 1, 'units', 4, 'update', 'Update unit Type 65/76', '2025-09-17 01:59:53'),
(155, 1, 'galleries', 23, 'insert', 'Tambah gambar project', '2025-09-17 02:01:08'),
(156, 1, 'galleries', 7, 'delete', 'Hapus gambar ID 7', '2025-09-17 02:01:13'),
(157, 1, 'galleries', 8, 'delete', 'Hapus gambar ID 8', '2025-09-17 02:01:15'),
(158, 1, 'galleries', 9, 'delete', 'Hapus gambar ID 9', '2025-09-17 02:01:18'),
(159, 1, 'galleries', 10, 'delete', 'Hapus gambar ID 10', '2025-09-17 02:01:20'),
(160, 1, 'galleries', 24, 'insert', 'Tambah gambar project', '2025-09-17 02:01:32'),
(161, 1, 'galleries', 25, 'insert', 'Tambah gambar project', '2025-09-17 02:01:44'),
(162, 1, 'galleries', 26, 'insert', 'Tambah gambar project', '2025-09-17 02:01:55'),
(163, 1, 'projects', 2, 'update', 'Update project: Grand Haikal I', '2025-09-17 02:03:18'),
(164, 1, 'projects', 2, 'update', 'Update project: Grand Haikal I', '2025-09-17 02:03:36'),
(165, 1, 'users', 3, 'insert', 'Tambah admin baru: Rifqi', '2025-09-18 01:47:45'),
(166, 3, 'galleries', 27, 'insert', 'Tambah gambar testimonial', '2025-09-18 01:52:57'),
(167, 3, 'galleries', 28, 'insert', 'Tambah gambar testimonial', '2025-09-18 01:53:33'),
(168, 3, 'galleries', 29, 'insert', 'Tambah gambar brosur', '2025-09-18 01:55:37'),
(169, 3, 'galleries', 30, 'insert', 'Tambah gambar brosur', '2025-09-18 01:55:46');

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

CREATE TABLE `companies` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `vision` text DEFAULT NULL,
  `mission` text DEFAULT NULL,
  `history` text DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `link_facebook` varchar(255) DEFAULT NULL,
  `link_instagram` varchar(255) DEFAULT NULL,
  `link_tiktok` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `companies`
--

INSERT INTO `companies` (`id`, `name`, `vision`, `mission`, `history`, `address`, `phone`, `email`, `link_facebook`, `link_instagram`, `link_tiktok`, `updated_at`) VALUES
(1, 'PT. Mulqi Sejahtera Bersama', 'Menjadi pengembang properti terpercaya yang menghadirkan hunian berkualitas, nyaman, dan berkesinambungan.', '1. Mengembangkan proyek properti yang mengutamakan kualitas, kenyamanan, dan keamanan penghuni.\r\n2. Memberikan pelayanan terbaik.\r\n3. Menyediakan desain hunian modern dan fungsional.\r\n4. Membangun kepercayaan dan hubungan jangka panjang dengan pelanggan.', 'PT. Mulqi Sejahtera Bersama didirikan dengan tujuan menghadirkan hunian berkualitas yang terjangkau bagi masyarakat Indonesia. Berawal dari satu proyek perumahan sederhana, kini berkembang dengan banyak proyek properti di berbagai daerah.', 'Mulqi Mansion 8 Blok B No.15, Jl. H. Seanam No. B9, RT.4/RW.9, Bedahan Kec. Sawangan, Kota Depok Jawa Barat 16519', '+6289684315134', 'mulqisejahterabersama1@gmail.com', 'https://www.facebook.com/profile.php?id=61559282684387', 'https://www.instagram.com/msbofficial.id?igsh=amUxNmhiY2NzZjQ2&utm_source=qr', 'https://www.tiktok.com/@msbofficial.id', '2025-09-15 08:41:48');

-- --------------------------------------------------------

--
-- Table structure for table `facilities`
--

CREATE TABLE `facilities` (
  `id` int(11) NOT NULL,
  `project_id` int(11) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `facilities`
--

INSERT INTO `facilities` (`id`, `project_id`, `name`, `icon`, `created_at`) VALUES
(1, 1, 'Masjid', 'fas fa-mosque', '2025-09-10 04:06:29'),
(2, 1, 'Taman', 'fas fa-tree', '2025-09-10 04:06:29'),
(3, 1, 'Basket & Futsal', 'fas fa-basketball-ball', '2025-09-10 04:06:29'),
(4, 1, 'Playground', 'fas fa-child', '2025-09-10 04:06:29'),
(5, 1, 'Jogging Track', 'fas fa-person-running', '2025-09-10 04:06:29'),
(6, 1, 'Gedung Serbaguna', 'fas fa-building', '2025-09-10 04:06:29');

-- --------------------------------------------------------

--
-- Table structure for table `galleries`
--

CREATE TABLE `galleries` (
  `id` int(11) NOT NULL,
  `project_id` int(11) DEFAULT NULL,
  `unit_id` int(11) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `category` enum('project','unit','testimonial','brosur') DEFAULT 'project',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `galleries`
--

INSERT INTO `galleries` (`id`, `project_id`, `unit_id`, `image_url`, `caption`, `category`, `created_at`) VALUES
(3, 1, 1, 'uploads\\projects\\gardenia-residence\\banner\\68c8c60bd722c-gardenia.jpeg', 'Show Unit Daisy', 'project', '2025-09-08 05:59:56'),
(4, 1, 2, 'uploads\\projects\\gardenia-residence\\banner\\68c8c62be5d39-gardenia3.png', 'Show Unit Daisy Elite', 'project', '2025-09-08 05:59:56'),
(5, 1, 3, 'uploads\\projects\\gardenia-residence\\banner\\68c8c6199b616-gardenia2.jpeg', 'Show Unit Primerose', 'project', '2025-09-08 05:59:56'),
(6, 1, NULL, 'uploads\\projects\\gardenia-residence\\banner\\1.jpg', 'Project Gardenia Residence', 'project', '2025-09-10 04:17:34'),
(18, 1, NULL, 'uploads/projects/gardenia-residence/banner/68c9264c8b74f-2.jpg', 'Gardenia Primerose', 'project', '2025-09-16 08:56:44'),
(19, 1, NULL, 'uploads/projects/gardenia-residence/banner/68c92659ce9d4-3.jpg', 'Gardenia Primerose', 'project', '2025-09-16 08:56:57'),
(23, 2, NULL, 'uploads/projects/grand-haikal-1/banner/68ca16641b023-cover.jpeg', 'GRAND HAIKAL 1 1', 'project', '2025-09-17 02:01:08'),
(24, 2, NULL, 'uploads/projects/grand-haikal-1/banner/68ca167c044e3-gh1.jpeg', 'GRAND HAIKAL 1 2', 'project', '2025-09-17 02:01:32'),
(25, 2, NULL, 'uploads/projects/grand-haikal-1/banner/68ca1687f3e51-gh2.jpeg', 'GRAND HAIKAL 1 3', 'project', '2025-09-17 02:01:43'),
(26, 2, NULL, 'uploads/projects/grand-haikal-1/banner/68ca169314828-gh3.jpeg', 'GRAND HAIKAL 1 4', 'project', '2025-09-17 02:01:55'),
(27, NULL, NULL, 'uploads/akad/68cb65f9d0960-akad1.jpeg', 'Akad Gardenia - 2 Juni 2025', 'testimonial', '2025-09-18 01:52:57'),
(28, NULL, NULL, 'uploads/akad/68cb661d2fa72-akad2.jpeg', 'Akad Gardenia - 15 Mei 2025', 'testimonial', '2025-09-18 01:53:33'),
(29, NULL, NULL, 'uploads/brosur/68cb6699d8aaa-brosur1.jpeg', 'Brosur Gardenia Residence', 'brosur', '2025-09-18 01:55:37'),
(30, NULL, NULL, 'uploads/brosur/68cb66a282b6f-brosur2.jpeg', 'Brosur Gardenia Residence', 'brosur', '2025-09-18 01:55:46');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price_start` decimal(15,2) DEFAULT NULL,
  `installment_info` varchar(255) DEFAULT NULL,
  `dp_info` varchar(100) DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `status` enum('available','sold') DEFAULT 'available',
  `stock` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `slug` varchar(255) DEFAULT NULL,
  `map_embed` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `name`, `location`, `description`, `price_start`, `installment_info`, `dp_info`, `cover_image`, `status`, `stock`, `created_at`, `slug`, `map_embed`) VALUES
(1, 'Gardenia Residence', 'Jl. Raya Pengasinan, Bojongsari Depok', 'Gardenia Residence adalah perumahan modern minimalis di Bojongsari – Depok, menghadirkan hunian nyaman, berkualitas, dan strategis dengan harga terjangkau. Cocok untuk keluarga maupun investasi masa depan.', 600000000.00, 'Cicilan IDR 4.000.000', 'DP 0%', 'uploads\\projects\\gardenia-residence\\cover\\cover_68c8c4615c7bb.png', 'available', 9, '2025-09-08 05:58:49', 'gardenia-residence', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1982.4020183033779!2d106.74791655611051!3d-6.419220132990597!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69e9001842f99f%3A0x1de49e3b03506b86!2sGardenia%20residence!5e0!3m2!1sid!2sid!4v1757466891554!5m2!1sid!2sid'),
(2, 'Grand Haikal I', 'Jl. Raya Pengasinan, Sawangan', 'Grand Haikal 1 merupakan hunian yang terletak di Sawangan, Depok. Hunian ini mengusung konsep scandinavian sehingga membuatnya menjadi hunian minimalis dan modern. Grand Haikal 1 merupakan pilihan tepat bagi Anda yang ingin memiliki hunian di tengah Ibu Kota namun tenang. Grand Haikal 1 dilengkapi dengan berbagai macam fasilitas yang memudahkan penghuninya untuk dapat menjangkau area strategis di ibu kota maupun kota satelit. Hunian ini juga dijual dengan harga yang rendah sehingga dapat dijangkau oleh berbagai kalangan.', 700000000.00, 'Cicilan IDR 5.000.000', 'DP 0%', 'uploads/projects/grand-haikal-1/cover/cover_68ca16e6a3861.jpeg', 'sold', 0, '2025-09-08 05:58:49', 'grand-haikal-1', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3964.776988043933!2d106.74862740966584!3d-6.422693462781286!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69e9dc6c361453%3A0x13d132590431637f!2sGrand%20Haikal%201!5e0!3m2!1sid!2sid!4v1757474109960!5m2!1sid!2sid');

-- --------------------------------------------------------

--
-- Table structure for table `siteplan`
--

CREATE TABLE `siteplan` (
  `id` int(11) NOT NULL,
  `project_id` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `caption` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `siteplan`
--

INSERT INTO `siteplan` (`id`, `project_id`, `image`, `caption`) VALUES
(1, 1, 'uploads\\projects\\gardenia-residence\\siteplan\\siteplan_68c8c4952e606-WhatsApp Image 2025-09-15 at 16.35.57.jpeg', 'siteplan gardenia residence');

-- --------------------------------------------------------

--
-- Table structure for table `units`
--

CREATE TABLE `units` (
  `id` int(11) NOT NULL,
  `project_id` int(11) DEFAULT NULL,
  `type_name` varchar(100) DEFAULT NULL,
  `land_area` decimal(10,2) DEFAULT NULL,
  `building_area` decimal(10,2) DEFAULT NULL,
  `bedroom` int(11) DEFAULT NULL,
  `bathroom` int(11) DEFAULT NULL,
  `floor` int(11) DEFAULT NULL,
  `carport` int(11) DEFAULT NULL,
  `price` decimal(15,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `brochure` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `units`
--

INSERT INTO `units` (`id`, `project_id`, `type_name`, `land_area`, `building_area`, `bedroom`, `bathroom`, `floor`, `carport`, `price`, `image`, `brochure`, `created_at`) VALUES
(1, 1, 'Type DAISY', 56.00, 56.00, 2, 2, 2, 1, 600000000.00, 'uploads/projects/gardenia-residence/units/type-daisy/cover.jpeg', 'uploads/projects/gardenia-residence/units/type-daisy/denah.png', '2025-09-08 05:59:44'),
(2, 1, 'Type DAISY ELITE', 40.00, 43.00, 2, 2, 2, 1, 650000000.00, 'uploads/projects/gardenia-residence/units/type-daisy-elite/cover.jpeg', 'uploads/projects/gardenia-residence/units/type-daisy-elite/denah.png', '2025-09-08 05:59:44'),
(3, 1, 'Type PRIMEROSE', 60.00, 66.00, 3, 2, 2, 1, 700000000.00, 'uploads/projects/gardenia-residence/units/type-primerose/cover.jpeg', 'uploads/projects/gardenia-residence/units/type-primerose/denah.png', '2025-09-08 05:59:44'),
(4, 2, 'Type 65/76', 65.00, 76.00, 3, 2, 2, 1, 700000000.00, 'uploads/projects/grand-haikal-1/units/type-6576/cover.jpeg', 'uploads/projects/grand-haikal-1/units/type-6576/denah.png', '2025-09-10 04:39:27');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin') DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$10$3SzpTrynKhw64xacuPi66ehFebeBb0IWNHBQEIpdr1br10Wyhldju', 'admin', '2025-09-11 02:24:15', NULL),
(2, 'Jonathan', '$2y$10$Feyw34sE0rtsD20RES4fBOrcbrVhKhZiKm5VKRJh4MQdG6LJhMKz6', 'admin', '2025-09-15 06:23:23', NULL),
(3, 'Rifqi', '$2y$10$niAk.8uvtQq33cQHrtbMIuXQ8xErEWQDJIh/8hC23uQBeGDvl.KlO', 'admin', '2025-09-18 01:47:45', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accessibilities`
--
ALTER TABLE `accessibilities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_id` (`project_id`);

--
-- Indexes for table `activities`
--
ALTER TABLE `activities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `facilities`
--
ALTER TABLE `facilities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_id` (`project_id`);

--
-- Indexes for table `galleries`
--
ALTER TABLE `galleries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_id` (`project_id`),
  ADD KEY `unit_id` (`unit_id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `siteplan`
--
ALTER TABLE `siteplan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `units`
--
ALTER TABLE `units`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_id` (`project_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accessibilities`
--
ALTER TABLE `accessibilities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `activities`
--
ALTER TABLE `activities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=170;

--
-- AUTO_INCREMENT for table `companies`
--
ALTER TABLE `companies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `facilities`
--
ALTER TABLE `facilities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `galleries`
--
ALTER TABLE `galleries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `siteplan`
--
ALTER TABLE `siteplan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `units`
--
ALTER TABLE `units`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `accessibilities`
--
ALTER TABLE `accessibilities`
  ADD CONSTRAINT `accessibilities_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `activities`
--
ALTER TABLE `activities`
  ADD CONSTRAINT `activities_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `facilities`
--
ALTER TABLE `facilities`
  ADD CONSTRAINT `facilities_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `galleries`
--
ALTER TABLE `galleries`
  ADD CONSTRAINT `galleries_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `galleries_ibfk_2` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `units`
--
ALTER TABLE `units`
  ADD CONSTRAINT `units_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
