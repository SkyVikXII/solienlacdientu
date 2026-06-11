-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 02, 2026 at 05:57 AM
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
-- Database: `solienlacdientu`
--

-- --------------------------------------------------------

--
-- Table structure for table `day_hoc`
--

CREATE TABLE `day_hoc` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mamon` varchar(50) NOT NULL,
  `malop` varchar(50) NOT NULL,
  `nam_hoc` int(4) NOT NULL,
  `hoc_ky` tinyint(1) NOT NULL COMMENT '1, 2, 3 (for semester)',
  `ngay_bat_dau` date NOT NULL,
  `ngay_ket_thuc` date NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `day_hoc`
--

INSERT INTO `day_hoc` (`id`, `mamon`, `malop`, `nam_hoc`, `hoc_ky`, `ngay_bat_dau`, `ngay_ket_thuc`, `created_at`, `updated_at`) VALUES
(1, 'M002', 'L10A1', 2025, 1, '2025-09-01', '2025-12-31', '2025-12-11 06:30:00', '2025-12-12 02:45:00'),
(2, 'M001', 'L10A1', 2025, 1, '2025-09-01', '2025-12-31', '2025-12-12 02:45:00', '2025-12-12 02:45:00'),
(3, 'M003', 'L10A1', 2025, 1, '2025-09-01', '2025-12-31', '2025-12-12 02:45:00', '2025-12-12 02:45:00'),
(4, 'M004', 'L10A2', 2025, 1, '2025-09-01', '2025-12-31', '2025-12-12 02:45:00', '2025-12-12 02:45:00'),
(5, 'M001', 'L11A1', 2025, 1, '2025-01-01', '2025-12-31', '2025-12-22 16:06:15', '2025-12-22 16:06:15'),
(6, 'M005', 'L10A1', 2025, 1, '2025-01-01', '2025-06-30', '2025-12-27 10:30:26', '2026-01-02 04:55:16');

-- --------------------------------------------------------

--
-- Table structure for table `diem`
--

CREATE TABLE `diem` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mahs` varchar(50) NOT NULL,
  `day_hoc_id` bigint(20) UNSIGNED NOT NULL,
  `diem_chi_tiet` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'JSON format for detailed scores' CHECK (json_valid(`diem_chi_tiet`)),
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `diem`
--

INSERT INTO `diem` (`id`, `mahs`, `day_hoc_id`, `diem_chi_tiet`, `created_at`, `updated_at`) VALUES
(1, 'HS001', 1, '[{\"id\":\"6x4i5zo\",\"diem\":6.5},{\"id\":\"7a804c4\",\"diem\":6.5},{\"id\":\"0sweg6t\",\"diem\":8},{\"id\":\"2w4imp2\",\"diem\":9},{\"id\":\"dv6r60m\",\"diem\":7.5},{\"id\":\"0kvezz4\",\"diem\":8.5}]', '2025-12-12 02:45:00', '2025-12-27 10:39:41'),
(2, 'HS001', 2, '[{\"id\":\"np176il\",\"diem\":9},{\"id\":\"0taev6a\",\"diem\":8.5},{\"id\":\"8zh5y6z\",\"diem\":8},{\"id\":\"4804te2\",\"diem\":9.5}]', '2025-12-12 02:45:00', '2025-12-18 17:42:05'),
(3, 'HS002', 1, '[{\"id\":\"6x4i5zo\",\"diem\":7},{\"id\":\"7a804c4\",\"diem\":8},{\"id\":\"0sweg6t\",\"diem\":7.5},{\"id\":\"2w4imp2\",\"diem\":8.5},{\"id\":\"dv6r60m\",\"diem\":8},{\"id\":\"0kvezz4\",\"diem\":7.5}]', '2025-12-12 02:45:00', '2025-12-27 10:39:41'),
(4, 'HS001', 4, '[{\"id\":\"u0nf649\",\"diem\":1},{\"id\":\"0bkppwi\",\"diem\":2}]', '2025-12-19 04:01:24', '2025-12-19 04:01:24'),
(5, 'HS003', 4, '[{\"id\":\"u0nf649\",\"diem\":2},{\"id\":\"0bkppwi\",\"diem\":3}]', '2025-12-19 04:01:24', '2025-12-19 04:01:24'),
(6, 'HS001', 3, '[{\"id\":\"o4mi1y3\",\"diem\":1},{\"id\":\"q4obmo2\",\"diem\":1},{\"id\":\"7hmj5ev\",\"diem\":3},{\"id\":\"8zxy21l\",\"diem\":4}]', '2025-12-19 04:12:47', '2025-12-19 04:12:47'),
(7, 'HS002', 3, '[{\"id\":\"o4mi1y3\",\"diem\":4},{\"id\":\"q4obmo2\",\"diem\":4},{\"id\":\"7hmj5ev\",\"diem\":5},{\"id\":\"8zxy21l\",\"diem\":6}]', '2025-12-19 04:12:47', '2025-12-19 04:12:47'),
(8, 'HS004', 3, '[{\"id\":\"o4mi1y3\",\"diem\":2},{\"id\":\"q4obmo2\",\"diem\":3},{\"id\":\"7hmj5ev\",\"diem\":4},{\"id\":\"8zxy21l\",\"diem\":6}]', '2025-12-19 04:12:47', '2025-12-19 04:12:47'),
(9, 'HS004', 1, '[{\"id\":\"6x4i5zo\",\"diem\":1}]', '2025-12-27 10:38:24', '2025-12-27 10:39:41');

-- --------------------------------------------------------

--
-- Table structure for table `giao_vien`
--

CREATE TABLE `giao_vien` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `magv` varchar(50) NOT NULL,
  `ho` varchar(100) NOT NULL,
  `ten` varchar(100) NOT NULL,
  `ho_ten` varchar(255) GENERATED ALWAYS AS (concat(`ho`,' ',`ten`)) STORED,
  `ngay_sinh` date DEFAULT NULL,
  `gioi_tinh` enum('nam','nu','khac') DEFAULT NULL,
  `diachi` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `sdt` varchar(20) DEFAULT NULL,
  `makhoa` varchar(20) DEFAULT NULL COMMENT 'THÊM MỚI - Liên kết với khoa',
  `trang_thai` enum('dang_day','nghi_viec') DEFAULT 'dang_day',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `giao_vien`
--

INSERT INTO `giao_vien` (`id`, `magv`, `ho`, `ten`, `ngay_sinh`, `gioi_tinh`, `diachi`, `email`, `sdt`, `makhoa`, `trang_thai`, `created_at`, `updated_at`) VALUES
(1, 'GV001', 'Nguyen', 'Van A', '1980-01-15', 'nam', '123 Đường ABC, Quận 1, TP.HCM', 'nguyenvana@school.edu.vn', '0901234567', 'K123', 'dang_day', '2025-12-11 06:30:00', '2025-12-25 09:17:00'),
(2, 'GV002', 'Tran', 'Thi B', '1985-05-20', 'nu', '456 Đường XYZ, Quận 2, TP.HCM', 'tranthib@school.edu.vn', '0909876543', 'K001', 'dang_day', '2025-12-11 06:30:00', '2025-12-25 09:17:00'),
(3, 'GV003', 'Le', 'Van C', '1978-08-12', 'nam', '789 Đường DEF, Quận 3, TP.HCM', 'levanc@school.edu.vn', '0912345678', 'K002', 'dang_day', '2025-12-12 02:45:00', '2025-12-25 09:17:00'),
(5, 'GV004', 'Le', 'Van C', '1978-08-12', 'nam', '789 Đường DEF, Quận 3, TP.HCM', 'levanc1@school.edu.vn', '0912345678', 'K002', 'dang_day', '2025-12-12 02:45:00', '2025-12-25 09:17:00');

-- --------------------------------------------------------

--
-- Table structure for table `hoc_sinh`
--

CREATE TABLE `hoc_sinh` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mahs` varchar(50) NOT NULL,
  `ho` varchar(100) NOT NULL,
  `ten` varchar(100) NOT NULL,
  `ho_ten` varchar(255) GENERATED ALWAYS AS (concat(`ho`,' ',`ten`)) STORED,
  `ngay_sinh` date DEFAULT NULL,
  `gioi_tinh` enum('nam','nu','khac') DEFAULT NULL,
  `diachi` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `ma_truong` varchar(20) DEFAULT NULL COMMENT 'THÊM MỚI - Liên kết với trường',
  `trang_thai` enum('dang_hoc','bao_luu','thoi_hoc','tot_nghiep') DEFAULT 'dang_hoc',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hoc_sinh`
--

INSERT INTO `hoc_sinh` (`id`, `mahs`, `ho`, `ten`, `ngay_sinh`, `gioi_tinh`, `diachi`, `email`, `ma_truong`, `trang_thai`, `created_at`, `updated_at`) VALUES
(1, 'HS001', 'Le', 'Van C', '2008-03-10', 'nam', '789 Đường DEF, Quận 3, TP.HCM', 'levanc@student.edu.vn', 'T001', 'dang_hoc', '2025-12-11 06:30:00', '2025-12-30 16:57:00'),
(2, 'HS002', 'Pham', 'Thi D', '2008-06-25', 'nu', '321 Đường GHI, Quận 4, TP.HCM', 'phamthid@student.edu.vn', 'T001', 'dang_hoc', '2025-12-11 06:30:00', '2025-12-30 16:57:00'),
(3, 'HS003', 'Tran', 'Van E', '2007-11-15', 'nam', '654 Đường JKL, Quận 5, TP.HCM', 'tranvane@student.edu.vn', 'T001', 'dang_hoc', '2025-12-12 02:45:00', '2025-12-30 16:57:00'),
(4, 'HS004', 'Tran Thi', 'Van Z', '2007-11-15', 'nam', '654 Đường JKL, Quận 5, TP.HCM', 'tranvan004@student.edu.vn', 'T001', 'dang_hoc', '2025-12-12 02:45:00', '2025-12-30 16:57:00');

-- --------------------------------------------------------

--
-- Table structure for table `khoa`
--

CREATE TABLE `khoa` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `makhoa` varchar(20) NOT NULL,
  `ten_khoa` varchar(255) NOT NULL,
  `magv` varchar(50) DEFAULT NULL,
  `matruong` varchar(20) NOT NULL COMMENT 'THÊM MỚI - Liên kết với trường',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `khoa`
--

INSERT INTO `khoa` (`id`, `makhoa`, `ten_khoa`, `magv`, `matruong`, `created_at`, `updated_at`) VALUES
(1, 'K123', 'Khoa Công nghệ Thông tin', 'GV001', 'T001', '2025-12-25 09:20:41', '2025-12-25 09:20:41'),
(2, 'K001', 'Khoa Kinh tế', 'GV002', 'T001', '2025-12-25 09:20:41', '2025-12-25 09:20:41'),
(3, 'K002', 'Khoa Ngoại ngữ', 'GV003', 'T001', '2025-12-25 09:20:41', '2025-12-25 09:20:41');

-- --------------------------------------------------------

--
-- Table structure for table `lop`
--

CREATE TABLE `lop` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `malop` varchar(50) NOT NULL,
  `ten_lop` varchar(255) NOT NULL,
  `magv` varchar(50) DEFAULT NULL,
  `ma_truong` varchar(20) DEFAULT NULL COMMENT 'THÊM MỚI - Liên kết với trường',
  `ngay_bat_dau` date DEFAULT NULL,
  `ngay_ket_thuc` date DEFAULT NULL,
  `trang_thai` enum('chua_bat_dau','dang_hoc','da_ket_thuc') DEFAULT 'chua_bat_dau',
  `makhoa` varchar(20) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lop`
--

INSERT INTO `lop` (`id`, `malop`, `ten_lop`, `magv`, `ma_truong`, `ngay_bat_dau`, `ngay_ket_thuc`, `trang_thai`, `makhoa`, `created_at`, `updated_at`) VALUES
(1, 'L10A1', '10A1', 'GV001', 'T001', '2025-09-01', '2026-05-31', 'dang_hoc', 'K123', '2025-12-11 06:30:00', '2025-12-19 01:05:22'),
(2, 'L10A2', '10A2', 'GV002', 'T001', '2025-09-01', '2026-05-31', 'dang_hoc', 'K001', '2025-12-11 06:30:00', '2025-12-19 01:05:29'),
(3, 'L11A1', '11A1', 'GV003', 'T001', '2025-09-01', '2026-05-31', 'dang_hoc', 'K002', '2025-12-12 02:45:00', '2026-01-02 04:52:10');

-- --------------------------------------------------------

--
-- Table structure for table `lop_hoc`
--

CREATE TABLE `lop_hoc` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mahs` varchar(50) NOT NULL,
  `malop` varchar(50) NOT NULL,
  `trang_thai` enum('chua_bat_dau','dang_hoc','da_ket_thuc') DEFAULT 'chua_bat_dau',
  `ngay_bat_dau` date DEFAULT NULL,
  `ngay_ket_thuc` date DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lop_hoc`
--

INSERT INTO `lop_hoc` (`id`, `mahs`, `malop`, `trang_thai`, `ngay_bat_dau`, `ngay_ket_thuc`, `created_at`, `updated_at`) VALUES
(1, 'HS001', 'L10A1', 'dang_hoc', '2025-09-01', '2026-05-31', '2025-12-11 06:30:00', '2025-12-11 06:30:00'),
(2, 'HS002', 'L10A1', 'dang_hoc', '2025-09-01', '2026-05-31', '2025-12-11 06:30:00', '2025-12-11 06:30:00'),
(3, 'HS001', 'L10A2', 'da_ket_thuc', '2024-09-01', '2025-05-31', '2025-12-11 06:30:00', '2025-12-11 06:30:00'),
(4, 'HS003', 'L10A2', 'dang_hoc', '2025-09-01', '2026-05-31', '2025-12-12 02:45:00', '2025-12-12 02:45:00'),
(6, 'HS004', 'L10A1', 'dang_hoc', '2025-12-01', '2025-12-31', '2025-12-19 04:05:29', '2025-12-19 04:05:29');

-- --------------------------------------------------------

--
-- Table structure for table `mon_hoc`
--

CREATE TABLE `mon_hoc` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mamon` varchar(50) NOT NULL,
  `ten_mon` varchar(255) NOT NULL,
  `so_tin_chi` int(11) DEFAULT 0,
  `matruong` varchar(20) DEFAULT NULL COMMENT 'THÊM MỚI - Liên kết với trường',
  `diem_cau_truc` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'JSON format for score structure' CHECK (json_valid(`diem_cau_truc`)),
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mon_hoc`
--

INSERT INTO `mon_hoc` (`id`, `mamon`, `ten_mon`, `so_tin_chi`, `matruong`, `diem_cau_truc`, `created_at`, `updated_at`) VALUES
(1, 'M001', 'Toán', 3, 'T001', '[{\"id\":\"np176il\",\"name\":\"tx1\",\"loai\":\"tx\",\"heso\":1},{\"id\":\"0taev6a\",\"name\":\"tx2\",\"loai\":\"tx\",\"heso\":1},{\"id\":\"8zh5y6z\",\"name\":\"dk\",\"loai\":\"dk\",\"heso\":2},{\"id\":\"4804te2\",\"name\":\"thi\",\"loai\":\"thi\",\"heso\":3}]', '2025-12-11 06:30:00', '2025-12-18 09:19:20'),
(2, 'M002', 'Văn', 3, 'T001', '[{\"id\":\"6x4i5zo\",\"name\":\"tx1\",\"loai\":\"tx\",\"heso\":1},{\"id\":\"7a804c4\",\"name\":\"tx2\",\"loai\":\"tx\",\"heso\":1},{\"id\":\"0sweg6t\",\"name\":\"dk1\",\"loai\":\"dk\",\"heso\":2},{\"id\":\"2w4imp2\",\"name\":\"dk2\",\"loai\":\"dk\",\"heso\":2},{\"id\":\"dv6r60m\",\"name\":\"dk3\",\"loai\":\"dk\",\"heso\":2},{\"id\":\"0kvezz4\",\"name\":\"thi\",\"loai\":\"thi\",\"heso\":3}]', '2025-12-11 04:01:00', '2025-12-18 09:19:24'),
(3, 'M003', 'Tiếng Anh', 2, 'T001', '[{\"id\":\"o4mi1y3\",\"name\":\"nghe\",\"loai\":\"tx\",\"heso\":1},{\"id\":\"q4obmo2\",\"name\":\"noi\",\"loai\":\"tx\",\"heso\":1},{\"id\":\"7hmj5ev\",\"name\":\"doc\",\"loai\":\"tx\",\"heso\":1},{\"id\":\"8zxy21l\",\"name\":\"viet\",\"loai\":\"tx\",\"heso\":1},{\"id\":\"5owdqfz\",\"name\":\"thi\",\"loai\":\"thi\",\"heso\":4}]', '2025-12-11 06:30:00', '2025-12-18 09:19:30'),
(4, 'M004', 'Lý', 3, 'T001', '[{\"id\":\"u0nf649\",\"name\":\"dk\",\"loai\":\"dk\",\"heso\":1},{\"id\":\"0bkppwi\",\"name\":\"thi\",\"loai\":\"thi\",\"heso\":3}]', '2025-12-11 09:44:52', '2025-12-18 09:19:35'),
(5, 'M005', 'Hóa', 2, 'T001', '[{\"id\":\"5564nq2\",\"name\":\"tx1\",\"loai\":\"tx\",\"heso\":1},{\"id\":\"tf3xiup\",\"name\":\"tx2\",\"loai\":\"tx\",\"heso\":1},{\"id\":\"zsp9qoa\",\"name\":\"thi\",\"loai\":\"thi\",\"heso\":2}]', '2025-12-12 02:45:00', '2026-01-02 04:52:25');

-- --------------------------------------------------------

--
-- Table structure for table `nguoi_dung`
--

CREATE TABLE `nguoi_dung` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ten_dang_nhap` varchar(50) NOT NULL,
  `mat_khau_hash` varchar(255) NOT NULL,
  `vai_tro` enum('user','hocsinh','phuhuynh','giaovien','bgh','admin') NOT NULL,
  `loai_chu_so_huu` enum('hoc_sinh','phu_huynh','giao_vien','truong','none') DEFAULT 'none',
  `chu_so_huu_id` bigint(20) UNSIGNED DEFAULT NULL,
  `trang_thai` enum('active','locked','inactive') DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nguoi_dung`
--

INSERT INTO `nguoi_dung` (`id`, `ten_dang_nhap`, `mat_khau_hash`, `vai_tro`, `loai_chu_so_huu`, `chu_so_huu_id`, `trang_thai`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$10$R.QG3N5oiNQTRIbDUHouKOkBgs2hniV6j8DjdhtPnOgXdFe4ML3Qa', 'admin', 'none', NULL, 'active', '2025-12-10 12:25:25', '2025-12-10 19:25:49'),
(2, 'bgh1', '$2y$10$R.QG3N5oiNQTRIbDUHouKOkBgs2hniV6j8DjdhtPnOgXdFe4ML3Qa', 'bgh', 'truong', 1, 'active', '2025-12-10 12:25:25', '2025-12-30 15:56:39'),
(3, 'HS001', '$2y$10$R.QG3N5oiNQTRIbDUHouKOkBgs2hniV6j8DjdhtPnOgXdFe4ML3Qa', 'hocsinh', 'hoc_sinh', 1, 'active', '2025-12-11 06:30:00', '2025-12-12 13:37:47'),
(4, 'GV001', '$2y$10$R.QG3N5oiNQTRIbDUHouKOkBgs2hniV6j8DjdhtPnOgXdFe4ML3Qa', 'giaovien', 'giao_vien', 1, 'active', '2025-12-11 06:30:00', '2025-12-12 13:38:01'),
(5, 'PH001', '$2y$10$mno456def789ghi123jkl', 'phuhuynh', 'phu_huynh', 1, 'active', '2025-12-11 06:30:00', '2025-12-11 06:30:00'),
(6, 'HS002', '$2y$10$def789ghi123jkl456abc', 'hocsinh', 'hoc_sinh', 2, 'active', '2025-12-12 02:45:00', '2025-12-12 02:45:00'),
(7, 'HS003', '$2y$10$ghi123jkl456abc789def', 'hocsinh', 'hoc_sinh', 3, 'active', '2025-12-12 02:45:00', '2025-12-12 02:45:00'),
(8, 'GV002', '$2y$10$R.QG3N5oiNQTRIbDUHouKOkBgs2hniV6j8DjdhtPnOgXdFe4ML3Qa', 'giaovien', 'giao_vien', 2, 'active', '2025-12-11 06:30:00', '2025-12-12 13:38:01'),
(9, 'GV003', '$2y$10$R.QG3N5oiNQTRIbDUHouKOkBgs2hniV6j8DjdhtPnOgXdFe4ML3Qa', 'giaovien', 'giao_vien', 3, 'active', '2025-12-11 06:30:00', '2025-12-12 13:38:01'),
(10, 'GV004', '$2y$10$R.QG3N5oiNQTRIbDUHouKOkBgs2hniV6j8DjdhtPnOgXdFe4ML3Qa', 'giaovien', 'giao_vien', 5, 'active', '2025-12-11 06:30:00', '2025-12-27 17:55:56');

-- --------------------------------------------------------

--
-- Table structure for table `phan_cong`
--

CREATE TABLE `phan_cong` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `magv` varchar(50) NOT NULL,
  `day_hoc_id` bigint(20) UNSIGNED NOT NULL,
  `trang_thai` enum('nghi','hoanthanh','dangtienhanh') DEFAULT 'dangtienhanh',
  `ngay_bat_dau` date DEFAULT NULL,
  `ngay_ket_thuc` date DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `phan_cong`
--

INSERT INTO `phan_cong` (`id`, `magv`, `day_hoc_id`, `trang_thai`, `ngay_bat_dau`, `ngay_ket_thuc`, `created_at`, `updated_at`) VALUES
(1, 'GV001', 1, 'dangtienhanh', '2025-09-01', '2025-12-31', '2025-12-11 06:30:00', '2025-12-27 10:30:35'),
(2, 'GV001', 2, 'dangtienhanh', '2025-09-01', '2025-12-31', '2025-12-12 02:45:00', '2025-12-27 10:30:35'),
(3, 'GV002', 3, 'dangtienhanh', '2025-09-01', '2025-12-31', '2025-12-12 02:45:00', '2025-12-27 10:30:35'),
(4, 'GV001', 4, 'dangtienhanh', '2025-09-01', '2025-12-31', '2025-12-12 02:45:00', '2025-12-12 02:45:00'),
(5, 'GV001', 5, 'dangtienhanh', NULL, NULL, '2025-12-27 10:29:44', '2025-12-27 10:29:44'),
(6, 'GV003', 6, 'dangtienhanh', NULL, NULL, '2025-12-27 10:30:35', '2026-01-02 04:55:16');

-- --------------------------------------------------------

--
-- Table structure for table `phu_huynh`
--

CREATE TABLE `phu_huynh` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `maphuhuynh` varchar(50) NOT NULL,
  `ho` varchar(100) NOT NULL,
  `ten` varchar(100) NOT NULL,
  `ho_ten` varchar(255) GENERATED ALWAYS AS (concat(`ho`,' ',`ten`)) STORED,
  `ngay_sinh` date DEFAULT NULL,
  `gioi_tinh` enum('nam','nu','khac') DEFAULT NULL,
  `sdt` varchar(20) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `mahs` varchar(50) NOT NULL,
  `quan_he` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `phu_huynh`
--

INSERT INTO `phu_huynh` (`id`, `maphuhuynh`, `ho`, `ten`, `ngay_sinh`, `gioi_tinh`, `sdt`, `email`, `mahs`, `quan_he`, `created_at`, `updated_at`) VALUES
(1, 'PH001', 'Le', 'Van Cha', '1975-08-12', 'nam', '0912345678', 'levancha@email.com', 'HS001', 'cha', '2025-12-11 06:30:00', '2025-12-12 02:45:00'),
(2, 'PH002', 'Pham', 'Thi Me', '1978-11-25', 'nu', '0987654321', 'phamthime@email.com', 'HS002', 'me', '2025-12-11 06:30:00', '2025-12-12 02:45:00'),
(3, 'PH003', 'Tran', 'Van Bo', '1973-03-18', 'nam', '0923456789', 'tranvanbo@email.com', 'HS003', 'cha', '2025-12-12 02:45:00', '2025-12-12 02:45:00');

-- --------------------------------------------------------

--
-- Table structure for table `truong`
--

CREATE TABLE `truong` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ma` varchar(20) NOT NULL,
  `ten` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `truong`
--

INSERT INTO `truong` (`id`, `ma`, `ten`, `created_at`, `updated_at`) VALUES
(1, 'T001', 'Trường THPT Chuyên Lê Hồng Phong', '2025-12-25 09:20:41', '2025-12-25 09:20:41'),
(2, 'T002', 'Trường THPT Nguyễn Thượng Hiền', '2025-12-25 09:20:41', '2025-12-25 09:20:41');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `day_hoc`
--
ALTER TABLE `day_hoc`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_day_hoc` (`mamon`,`malop`,`nam_hoc`,`hoc_ky`),
  ADD KEY `fk_day_hoc_lop` (`malop`),
  ADD KEY `fk_day_hoc_mon_hoc` (`mamon`);

--
-- Indexes for table `diem`
--
ALTER TABLE `diem`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_diem` (`mahs`,`day_hoc_id`),
  ADD KEY `fk_diem_hoc_sinh` (`mahs`),
  ADD KEY `fk_diem_day_hoc` (`day_hoc_id`);

--
-- Indexes for table `giao_vien`
--
ALTER TABLE `giao_vien`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `magv` (`magv`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_giao_vien_trang_thai` (`trang_thai`),
  ADD KEY `fk_giao_vien_khoa` (`makhoa`);

--
-- Indexes for table `hoc_sinh`
--
ALTER TABLE `hoc_sinh`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mahs` (`mahs`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_hoc_sinh_trang_thai` (`trang_thai`),
  ADD KEY `fk_hoc_sinh_truong` (`ma_truong`);

--
-- Indexes for table `khoa`
--
ALTER TABLE `khoa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `makhoa` (`makhoa`),
  ADD KEY `fk_khoa_giao_vien` (`magv`),
  ADD KEY `fk_khoa_truong` (`matruong`);

--
-- Indexes for table `lop`
--
ALTER TABLE `lop`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `malop` (`malop`),
  ADD KEY `fk_lop_giao_vien` (`magv`),
  ADD KEY `fk_lop_khoa` (`makhoa`),
  ADD KEY `fk_lop_truong` (`ma_truong`),
  ADD KEY `idx_lop_trang_thai` (`trang_thai`);

--
-- Indexes for table `lop_hoc`
--
ALTER TABLE `lop_hoc`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_hoc_sinh_lop_active` (`mahs`,`malop`,`trang_thai`),
  ADD KEY `fk_lop_hoc_hoc_sinh` (`mahs`),
  ADD KEY `fk_lop_hoc_lop` (`malop`),
  ADD KEY `idx_lop_hoc_trang_thai` (`trang_thai`);

--
-- Indexes for table `mon_hoc`
--
ALTER TABLE `mon_hoc`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mamon` (`mamon`),
  ADD KEY `fk_mon_hoc_truong` (`matruong`);

--
-- Indexes for table `nguoi_dung`
--
ALTER TABLE `nguoi_dung`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ten_dang_nhap` (`ten_dang_nhap`),
  ADD KEY `idx_nguoi_dung_vai_tro` (`vai_tro`),
  ADD KEY `idx_nguoi_dung_chu_so_huu` (`loai_chu_so_huu`,`chu_so_huu_id`);

--
-- Indexes for table `phan_cong`
--
ALTER TABLE `phan_cong`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_phan_cong` (`magv`,`day_hoc_id`),
  ADD KEY `fk_phan_cong_giao_vien` (`magv`),
  ADD KEY `fk_phan_cong_day_hoc` (`day_hoc_id`),
  ADD KEY `idx_phan_cong_trang_thai` (`trang_thai`);

--
-- Indexes for table `phu_huynh`
--
ALTER TABLE `phu_huynh`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `maphuhuynh` (`maphuhuynh`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_phu_huynh_hoc_sinh` (`mahs`);

--
-- Indexes for table `truong`
--
ALTER TABLE `truong`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ma` (`ma`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `day_hoc`
--
ALTER TABLE `day_hoc`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `diem`
--
ALTER TABLE `diem`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `giao_vien`
--
ALTER TABLE `giao_vien`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `hoc_sinh`
--
ALTER TABLE `hoc_sinh`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `khoa`
--
ALTER TABLE `khoa`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `lop`
--
ALTER TABLE `lop`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `lop_hoc`
--
ALTER TABLE `lop_hoc`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `mon_hoc`
--
ALTER TABLE `mon_hoc`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `nguoi_dung`
--
ALTER TABLE `nguoi_dung`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `phan_cong`
--
ALTER TABLE `phan_cong`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `phu_huynh`
--
ALTER TABLE `phu_huynh`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `truong`
--
ALTER TABLE `truong`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `day_hoc`
--
ALTER TABLE `day_hoc`
  ADD CONSTRAINT `fk_day_hoc_lop` FOREIGN KEY (`malop`) REFERENCES `lop` (`malop`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_day_hoc_mon_hoc` FOREIGN KEY (`mamon`) REFERENCES `mon_hoc` (`mamon`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `diem`
--
ALTER TABLE `diem`
  ADD CONSTRAINT `fk_diem_day_hoc` FOREIGN KEY (`day_hoc_id`) REFERENCES `day_hoc` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_diem_hoc_sinh` FOREIGN KEY (`mahs`) REFERENCES `hoc_sinh` (`mahs`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `giao_vien`
--
ALTER TABLE `giao_vien`
  ADD CONSTRAINT `fk_giao_vien_khoa` FOREIGN KEY (`makhoa`) REFERENCES `khoa` (`makhoa`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `hoc_sinh`
--
ALTER TABLE `hoc_sinh`
  ADD CONSTRAINT `fk_hoc_sinh_truong` FOREIGN KEY (`ma_truong`) REFERENCES `truong` (`ma`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `khoa`
--
ALTER TABLE `khoa`
  ADD CONSTRAINT `fk_khoa_giao_vien` FOREIGN KEY (`magv`) REFERENCES `giao_vien` (`magv`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_khoa_truong` FOREIGN KEY (`matruong`) REFERENCES `truong` (`ma`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `lop`
--
ALTER TABLE `lop`
  ADD CONSTRAINT `fk_lop_giao_vien` FOREIGN KEY (`magv`) REFERENCES `giao_vien` (`magv`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_lop_khoa` FOREIGN KEY (`makhoa`) REFERENCES `khoa` (`makhoa`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_lop_truong` FOREIGN KEY (`ma_truong`) REFERENCES `truong` (`ma`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `lop_hoc`
--
ALTER TABLE `lop_hoc`
  ADD CONSTRAINT `fk_lop_hoc_hoc_sinh` FOREIGN KEY (`mahs`) REFERENCES `hoc_sinh` (`mahs`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_lop_hoc_lop` FOREIGN KEY (`malop`) REFERENCES `lop` (`malop`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `mon_hoc`
--
ALTER TABLE `mon_hoc`
  ADD CONSTRAINT `fk_mon_hoc_truong` FOREIGN KEY (`matruong`) REFERENCES `truong` (`ma`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `phan_cong`
--
ALTER TABLE `phan_cong`
  ADD CONSTRAINT `fk_phan_cong_day_hoc` FOREIGN KEY (`day_hoc_id`) REFERENCES `day_hoc` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_phan_cong_giao_vien` FOREIGN KEY (`magv`) REFERENCES `giao_vien` (`magv`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `phu_huynh`
--
ALTER TABLE `phu_huynh`
  ADD CONSTRAINT `fk_phu_huynh_hoc_sinh` FOREIGN KEY (`mahs`) REFERENCES `hoc_sinh` (`mahs`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
