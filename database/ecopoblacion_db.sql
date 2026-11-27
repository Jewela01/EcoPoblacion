-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 27, 2026 at 10:47 AM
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
-- Database: `ecopoblacion_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `log_id` bigint(20) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `activity` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`log_id`, `user_id`, `activity`, `created_at`) VALUES
(2, 3, 'Logged in', '2026-11-16 06:41:04'),
(3, 3, 'Logged out', '2026-11-16 06:41:07'),
(4, 1, 'Logged in', '2026-11-16 06:41:25'),
(5, 1, 'Logged out', '2026-11-16 06:41:29'),
(6, 2, 'Logged in', '2026-11-16 06:41:32'),
(7, 2, 'Logged out', '2026-11-16 06:41:35'),
(8, 2, 'Logged in', '2026-11-16 06:43:38'),
(9, 2, 'Logged out', '2026-11-16 06:43:41'),
(10, 2, 'Logged in', '2026-11-25 05:33:26'),
(11, 2, 'Logged in', '2026-11-25 05:33:27'),
(12, 2, 'Logged out', '2026-11-25 05:38:37'),
(13, 1, 'Logged in', '2026-11-25 05:38:41'),
(14, 1, 'Logged out', '2026-11-25 05:44:45'),
(15, 3, 'Logged in', '2026-11-25 05:45:12'),
(16, 3, 'Logged out', '2026-11-25 05:46:46'),
(17, 3, 'Logged in', '2026-11-25 05:46:52'),
(18, 3, 'Logged out', '2026-11-25 05:49:28'),
(19, 3, 'Logged in', '2026-11-25 05:52:52'),
(20, 3, 'Logged out', '2026-11-25 06:05:05'),
(21, 2, 'Logged in', '2026-11-25 06:05:17'),
(22, 2, 'Logged out', '2026-11-25 06:30:46'),
(23, 2, 'Logged in', '2026-11-25 06:31:06'),
(24, 2, 'Logged out', '2026-11-25 06:34:47'),
(25, 2, 'Logged in', '2026-11-25 06:36:16'),
(26, 2, 'Logged out', '2026-11-25 06:46:26'),
(27, 1, 'Logged in', '2026-11-25 06:46:35'),
(28, 1, 'Logged out', '2026-11-25 07:16:41'),
(29, 1, 'Logged in', '2026-11-25 07:16:47'),
(30, 1, 'Logged out', '2026-11-25 07:16:50'),
(31, 2, 'Logged in', '2026-11-25 07:28:19'),
(32, 2, 'Logged out', '2026-11-25 07:30:39'),
(33, 1, 'Logged in', '2026-11-26 11:57:31'),
(34, 1, 'Logged out', '2026-11-26 11:57:50'),
(35, 1, 'Logged in', '2026-11-27 09:35:53'),
(36, 1, 'Logged out', '2026-11-27 09:36:08'),
(37, 1, 'Logged in', '2026-11-27 09:42:09'),
(38, 1, 'Logged out', '2026-11-27 09:42:26');

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `announcement_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('draft','published') NOT NULL DEFAULT 'draft',
  `published_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`announcement_id`, `title`, `content`, `image`, `status`, `published_at`, `created_by`, `created_at`) VALUES
(3, 'Updated Weekly Garbage Collection Schedule', 'Residents are advised to follow the updated weekly garbage collection schedule for Zones 1 to 8. Please segregate biodegradable, recyclable, residual, and special waste properly. Place your garbage in the designated collection area before the assigned collection time. Thank you for helping maintain a clean and healthy community.', NULL, 'published', '2026-11-25 13:46:19', 1, '2026-11-25 05:46:19');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `report_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `report_type` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `location` varchar(255) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `status` enum('pending','in_progress','resolved','rejected') NOT NULL DEFAULT 'pending',
  `admin_remarks` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`report_id`, `user_id`, `report_type`, `description`, `location`, `photo`, `status`, `admin_remarks`, `created_at`, `updated_at`) VALUES
(1, 1, 'Uncollected Garbage', 'Forgot to collect', 'Zone 1', 'uploads/reports/0c159ad0fc76c074ca0e949b84ccc92f.jpg', 'in_progress', 'Your report is currently being reviewed.', '2026-11-16 04:02:31', '2026-11-16 04:19:22');

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE `schedules` (
  `schedule_id` int(11) NOT NULL,
  `area` varchar(150) NOT NULL,
  `waste_type` varchar(100) NOT NULL,
  `collection_days` varchar(150) DEFAULT NULL,
  `collection_time` time DEFAULT NULL,
  `collection_end_time` time DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schedules`
--

INSERT INTO `schedules` (`schedule_id`, `area`, `waste_type`, `collection_days`, `collection_time`, `collection_end_time`, `notes`, `created_by`, `created_at`) VALUES
(19, 'Zone 1', 'Biodegradable', 'Monday, Thursday', '07:00:00', '08:00:00', 'Separate food scraps and other biodegradable waste.', 1, '2026-11-25 07:27:37'),
(20, 'Zone 1', 'Recyclable', 'Tuesday, Friday', '08:00:00', '09:00:00', 'Keep recyclable materials clean and dry.', 1, '2026-11-25 07:27:37'),
(21, 'Zone 1', 'Special Waste', 'Saturday', '09:00:00', '10:00:00', 'Keep special waste separate for proper handling.', 1, '2026-11-25 07:27:37'),
(22, 'Zone 2', 'Biodegradable', 'Monday, Wednesday', '08:00:00', '09:00:00', 'Separate food scraps and other biodegradable waste.', 1, '2026-11-25 07:27:37'),
(23, 'Zone 2', 'Recyclable', 'Thursday, Saturday', '09:00:00', '10:00:00', 'Keep recyclable materials clean and dry.', 1, '2026-11-25 07:27:37'),
(24, 'Zone 2', 'Special Waste', 'Tuesday', '10:00:00', '11:00:00', 'Keep special waste separate for proper handling.', 1, '2026-11-25 07:27:37'),
(25, 'Zone 3', 'Biodegradable', 'Tuesday, Friday', '07:00:00', '08:00:00', 'Separate food scraps and other biodegradable waste.', 1, '2026-11-25 07:27:37'),
(26, 'Zone 3', 'Recyclable', 'Monday, Thursday', '10:00:00', '11:00:00', 'Keep recyclable materials clean and dry.', 1, '2026-11-25 07:27:37'),
(27, 'Zone 3', 'Special Waste', 'Wednesday', '11:00:00', '12:00:00', 'Keep special waste separate for proper handling.', 1, '2026-11-25 07:27:37'),
(28, 'Zone 4', 'Biodegradable', 'Wednesday, Saturday', '08:00:00', '09:00:00', 'Separate food scraps and other biodegradable waste.', 1, '2026-11-25 07:27:37'),
(29, 'Zone 4', 'Recyclable', 'Tuesday, Friday', '11:00:00', '12:00:00', 'Keep recyclable materials clean and dry.', 1, '2026-11-25 07:27:37'),
(30, 'Zone 4', 'Special Waste', 'Monday', '12:00:00', '13:00:00', 'Keep special waste separate for proper handling.', 1, '2026-11-25 07:27:37'),
(31, 'Zone 5', 'Biodegradable', 'Monday, Friday', '09:00:00', '10:00:00', 'Separate food scraps and other biodegradable waste.', 1, '2026-11-25 07:27:37'),
(32, 'Zone 5', 'Recyclable', 'Wednesday, Saturday', '12:00:00', '13:00:00', 'Keep recyclable materials clean and dry.', 1, '2026-11-25 07:27:37'),
(33, 'Zone 5', 'Special Waste', 'Thursday', '13:00:00', '14:00:00', 'Keep special waste separate for proper handling.', 1, '2026-11-25 07:27:37'),
(34, 'Zone 6', 'Biodegradable', 'Tuesday, Thursday', '10:00:00', '11:00:00', 'Separate food scraps and other biodegradable waste.', 1, '2026-11-25 07:27:37'),
(35, 'Zone 6', 'Recyclable', 'Monday, Saturday', '13:00:00', '14:00:00', 'Keep recyclable materials clean and dry.', 1, '2026-11-25 07:27:37'),
(36, 'Zone 6', 'Special Waste', 'Friday', '14:00:00', '15:00:00', 'Keep special waste separate for proper handling.', 1, '2026-11-25 07:27:37'),
(37, 'Zone 7', 'Biodegradable', 'Wednesday, Friday', '11:00:00', '12:00:00', 'Separate food scraps and other biodegradable waste.', 1, '2026-11-25 07:27:37'),
(38, 'Zone 7', 'Recyclable', 'Tuesday, Thursday', '14:00:00', '15:00:00', 'Keep recyclable materials clean and dry.', 1, '2026-11-25 07:27:37'),
(39, 'Zone 7', 'Special Waste', 'Saturday', '15:00:00', '16:00:00', 'Keep special waste separate for proper handling.', 1, '2026-11-25 07:27:37'),
(40, 'Zone 8', 'Biodegradable', 'Thursday, Saturday', '12:00:00', '13:00:00', 'Separate food scraps and other biodegradable waste.', 1, '2026-11-25 07:27:37'),
(41, 'Zone 8', 'Recyclable', 'Monday, Wednesday', '15:00:00', '16:00:00', 'Keep recyclable materials clean and dry.', 1, '2026-11-25 07:27:37'),
(42, 'Zone 8', 'Special Waste', 'Friday', '16:00:00', '17:00:00', 'Keep special waste separate for proper handling.', 1, '2026-11-25 07:27:37');

-- --------------------------------------------------------

--
-- Table structure for table `truck_locations`
--

CREATE TABLE `truck_locations` (
  `location_id` bigint(20) NOT NULL,
  `driver_id` int(11) NOT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `recorded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `truck_locations`
--

INSERT INTO `truck_locations` (`location_id`, `driver_id`, `latitude`, `longitude`, `recorded_at`) VALUES
(1, 3, 13.4438630, 120.7277600, '2026-11-16 05:44:42'),
(2, 3, 13.4438269, 120.7274756, '2026-11-16 05:45:25'),
(3, 3, 13.4438482, 120.7274754, '2026-11-16 05:55:55');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('resident','admin','driver') NOT NULL DEFAULT 'resident',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email`, `phone`, `password`, `role`, `created_at`) VALUES
(1, 'Jewela Admin', 'admin01@gmail.com', '09876543212', '$2y$10$nEjA0yJthjsDv9OJWFO/xekzq55iQuH.ua265HuH7afmMPdM44cLy', 'admin', '2026-11-16 03:45:31'),
(2, 'Luke Balfim', 'lukeb@gmail.com', '09876547654', '$2y$10$6fgr9i39RfGn2z8j6fZAnuAe2Hd31ajkG/l9leUVWhlWbBXuUAnX2', 'resident', '2026-11-16 04:24:08'),
(3, 'Juan Dela Cruz', 'juan.driver@example.com', '09987654321', '$2y$10$8MQIOBWWNqbFnRcMp8JG1elRqUUJxWnUrjc58mhpKIvFqwUParXly', 'driver', '2026-11-16 05:17:33');

-- --------------------------------------------------------

--
-- Table structure for table `waste_categories`
--

CREATE TABLE `waste_categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `disposal_guide` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `waste_categories`
--

INSERT INTO `waste_categories` (`category_id`, `category_name`, `description`, `disposal_guide`) VALUES
(1, 'Biodegradable', 'Waste that can naturally decompose.', 'Separate food scraps and other compostable materials.'),
(2, 'Recyclable', 'Materials that can be processed and reused.', 'Keep recyclable materials clean and separate.'),
(4, 'Special Waste', 'Waste that requires special handling.', 'Keep separate and follow the guidance of local authorities.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`announcement_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`report_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`schedule_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `truck_locations`
--
ALTER TABLE `truck_locations`
  ADD PRIMARY KEY (`location_id`),
  ADD KEY `idx_driver_recorded` (`driver_id`,`recorded_at`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `waste_categories`
--
ALTER TABLE `waste_categories`
  ADD PRIMARY KEY (`category_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `log_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `announcement_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `report_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `schedule_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `truck_locations`
--
ALTER TABLE `truck_locations`
  MODIFY `location_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `waste_categories`
--
ALTER TABLE `waste_categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `announcements`
--
ALTER TABLE `announcements`
  ADD CONSTRAINT `announcements_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `reports_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `schedules_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `truck_locations`
--
ALTER TABLE `truck_locations`
  ADD CONSTRAINT `truck_locations_ibfk_1` FOREIGN KEY (`driver_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
