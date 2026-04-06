-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 06, 2026 at 11:49 AM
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
-- Database: `test`
--

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `name`, `image`) VALUES
(3, 'Хууль зүйн сургууль', '1758704807_426d0bce-df20-4f46-9631-286aaec503dd.jpg'),
(4, 'Үндэсний инженер технологийн сургууль', '1758704869_62a2170a-70cd-441d-9f1c-644c7cfa0da6.jpg'),
(5, 'Хүмүүнлэгийн сургууль', '1758704893_1031db4f-6c3b-4625-8f85-ea15c49fd9dc.jpg'),
(6, 'Лицей сургууль', '1758704907_807019fa-5bb7-4e19-ace3-61b93e1761e9.jpg'),
(7, 'Дархан салбар сургууль', '1758704923_6a3365d0-5820-46d9-97ae-47e4e255b778.jpg'),
(8, 'Анагаах ухааны сургууль', '1758704946_c8d1b1a7-a9da-478f-bd76-ba66ab1906e3.jpg'),
(9, 'Политехник коллеж', '1758704973_7ef155c6-66da-4603-bb91-a9de0cd18e7c.jpg'),
(10, 'Шинжлэх ухааны сургууль', '1758704997_9c965aa1-ee4d-4823-9b14-16fe4ec0e5ee.jpg'),
(11, 'Аюулгүй байдал хууль сахиулахын сургууль', '1758705026_6dfc6bd9-b32c-488a-8150-20c34d5daf2b.jpg'),
(12, 'Чингис соосэ сургууль', '1758705044_ecab71a7-c496-430d-b90e-d7a7f49c9841.jpg'),
(13, 'Санхүү эдийн засагын сургууль', '1758705062_b5107d54-fe0f-4bed-a225-3b4f447eed0a.jpg'),
(15, 'Мэдээлэл Технологийн төв', '1775185238_logo_izu.png');

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` int(11) NOT NULL,
  `department_id` int(11) DEFAULT NULL,
  `owner_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `engineer_id` int(11) DEFAULT NULL,
  `status` enum('Идэвхтэй','Эвдэрсэн','Засвард орсон') DEFAULT 'Идэвхтэй',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `admin_id` int(11) NOT NULL,
  `request_status` enum('none','pending','approved','rejected') DEFAULT 'none',
  `image` varchar(255) DEFAULT NULL,
  `request_comment` text DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`id`, `department_id`, `owner_id`, `name`, `category`, `location`, `engineer_id`, `status`, `created_at`, `admin_id`, `request_status`, `image`, `request_comment`, `user_id`, `quantity`) VALUES
(3, 4, NULL, 'йыбй', 'Ухаалаг дэлгэц', '304 тоот', 2, 'Эвдэрсэн', '2025-09-20 07:09:10', 0, 'approved', NULL, 'ewdersen', NULL, 1),
(5, 3, 3, 'Zaswarchin1', 'Компьютер', 'lab4', 2, 'Эвдэрсэн', '2025-09-24 01:46:35', 0, 'none', NULL, NULL, NULL, 1),
(6, 4, 3, 'd', 'Компьютер', 'lab4', 2, 'Эвдэрсэн', '2025-09-24 01:48:55', 0, 'none', NULL, NULL, NULL, 1),
(7, 4, 3, 'dsa', 'Проектор', 'dfg', 2, 'Идэвхтэй', '2025-09-24 08:57:24', 0, 'none', NULL, NULL, NULL, 1),
(8, 3, 3, 'Г.Дашням', 'Сандал', '202 тоот', 2, 'Идэвхтэй', '2026-04-03 02:36:44', 0, 'none', NULL, NULL, NULL, 28),
(9, 4, 3, 'Э.Энхтулга', 'Компьютер', '101тоот', 2, 'Идэвхтэй', '2026-04-03 02:59:19', 0, 'none', NULL, NULL, NULL, 49),
(10, 15, 4, 'Э.Энхтулга', 'Компьютер', '101тоот', 2, 'Идэвхтэй', '2026-04-03 03:02:30', 0, 'none', NULL, NULL, NULL, 49),
(11, 15, 5, 'Э.Анужин', 'Компьютер', '202 тоот', 2, 'Идэвхтэй', '2026-04-03 03:03:15', 0, 'none', NULL, NULL, NULL, 60),
(12, 15, 4, 'Э.Энхтулга', 'Сандал', '101тоот', 2, 'Идэвхтэй', '2026-04-03 03:03:33', 0, 'none', NULL, NULL, NULL, 50),
(13, 15, 4, 'Э.Энхтулга', 'Ширээ', '101тоот', 2, 'Идэвхтэй', '2026-04-03 03:03:51', 0, 'none', NULL, NULL, NULL, 50),
(14, 15, 5, 'Э.Анужин', 'Сандал', '202 тоот', 2, 'Идэвхтэй', '2026-04-03 03:04:11', 0, 'none', NULL, NULL, NULL, 60),
(15, 15, 5, 'Э.Анужин', 'Ширээ', '202 тоот', 2, 'Идэвхтэй', '2026-04-03 03:04:31', 0, 'none', NULL, NULL, NULL, 60),
(16, 15, 3, 'Г.Дашням', 'Ширээ', '201', 2, 'Идэвхтэй', '2026-04-03 04:39:48', 0, 'none', NULL, NULL, NULL, 2);

-- --------------------------------------------------------

--
-- Table structure for table `repair_requests`
--

CREATE TABLE `repair_requests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `department_id` int(11) NOT NULL,
  `room_no` varchar(50) NOT NULL,
  `requester_name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `issue` text NOT NULL,
  `status` varchar(50) DEFAULT 'ШИНЭ',
  `created_at` datetime DEFAULT current_timestamp(),
  `comment` varchar(255) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `repair_requests`
--

INSERT INTO `repair_requests` (`id`, `user_id`, `department_id`, `room_no`, `requester_name`, `phone`, `issue`, `status`, `created_at`, `comment`) VALUES
(1, 3, 3, '103', 'bat', '99498602', 'fsdfas', 'ДУУССАН', '2025-09-20 16:06:51', 'g'),
(2, 3, 3, '103', 'bat', '99498602', 'dshhjk', 'ДУУССАН', '2025-09-24 09:43:45', 'ZASsan'),
(3, 3, 5, '108', 'Gantulga ', '888888888', 'proektor zasah', 'ШИНЭ', '2025-10-01 18:31:43', ''),
(4, 3, 9, '102', 'Bolortuya', '85206465', 'computer gatsaw\r\n', 'ШИНЭ', '2025-10-01 18:33:30', ''),
(5, 3, 11, '102 502', 'Monhsaihan', '856464856', 'Internet tasarsan', 'ШИНЭ', '2025-10-01 18:33:57', ''),
(6, 3, 3, '305', 'baterdeene', '897646', 'internet', 'ШИНЭ', '2025-10-01 19:14:28', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `role` enum('admin','engineer','user') DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `password`) VALUES
(1, 'Admin', 'admin@dashka.com', 'admin', '$2y$10$NTdWzD7JJSYTetF/AXl3h.WU4nJhZofmsnwkG4lG2s5oYxkWrtbXe'),
(2, 'Engineer1', 'engineer1@dashka.com', 'engineer', 'eng123'),
(3, 'User1', 'user1@dashka.com', 'user', 'user123'),
(4, 'Э.Энхтулга', 'enkhtulga@gmail.com', 'user', '123'),
(5, 'Э.Анужин', 'anujin@gmail.com', 'user', '123');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`),
  ADD KEY `engineer_id` (`engineer_id`),
  ADD KEY `fk_owner` (`owner_id`);

--
-- Indexes for table `repair_requests`
--
ALTER TABLE `repair_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `department_id` (`department_id`);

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
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `repair_requests`
--
ALTER TABLE `repair_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `inventory`
--
ALTER TABLE `inventory`
  ADD CONSTRAINT `fk_owner` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `inventory_ibfk_1` FOREIGN KEY (`engineer_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `repair_requests`
--
ALTER TABLE `repair_requests`
  ADD CONSTRAINT `repair_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `repair_requests_ibfk_2` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
