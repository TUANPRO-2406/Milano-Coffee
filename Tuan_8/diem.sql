-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th4 19, 2025 lúc 11:45 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `sinhvien`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `diem`
--

CREATE TABLE `diem` (
  `stt` int(11) NOT NULL,
  `masv` int(11) NOT NULL,
  `hoten` varchar(50) NOT NULL,
  `diem` float NOT NULL,
  `anh_sinhvien` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `diem`
--

INSERT INTO `diem` (`stt`, `masv`, `hoten`, `diem`, `anh_sinhvien`) VALUES
(1, 98777, 'Đức Lợn', 10, 'https://anhdep.edu.vn/upload/2024/05/thay-ong-noi-meme-voi-bo-anh-hai-huoc-gay-bao-mang-xa-hoi-9.webp'),
(2, 98744, 'Thắng Đần', 10, 'https://i.pinimg.com/736x/3e/4c/dc/3e4cdc1c4a48c5f5d5f2ddd2b9b47fe5.jpg'),
(4, 98749, 'Tuấn', 8, 'https://i.pinimg.com/736x/eb/86/1d/eb861dcf404b8e774875f5fc05fbf0d6.jpg'),
(5, 98089, 'Vũ Thị Thu Hiền', 10, 'https://i.pinimg.com/474x/61/38/46/61384644a7a9a9c4c0d6a3e5f32c522a.jpg'),
(6, 466, 'thương', 8, 'uploads/1.jpg');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `diem`
--
ALTER TABLE `diem`
  ADD PRIMARY KEY (`stt`),
  ADD UNIQUE KEY `masv` (`masv`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `diem`
--
ALTER TABLE `diem`
  MODIFY `stt` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
