-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 13, 2025 at 07:50 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rit_lostfound`
--

-- --------------------------------------------------------

--
-- Table structure for table `claims`
--

CREATE TABLE `claims` (
  `id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `reg_no` varchar(20) NOT NULL,
  `department` varchar(100) NOT NULL,
  `section` varchar(10) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text DEFAULT NULL,
  `claimed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `claims`
--

INSERT INTO `claims` (`id`, `item_id`, `name`, `reg_no`, `department`, `section`, `email`, `message`, `claimed_at`) VALUES
(1, 1, 'nirmal', '2117240080100', 'csbs', 'b', 'prajithpearson10e17@gmail.com', 'its mine', '2025-05-12 16:25:04'),
(2, 2, 'uieqhfc', 'dfhwuis', 'oiesvfv', 'edafuoisdz', 'prajith.240100@csbs.ritchennai.edu.in', 'oiiwhjsdfwrf7', '2025-05-13 04:54:30');

-- --------------------------------------------------------

--
-- Table structure for table `found_items`
--

CREATE TABLE `found_items` (
  `id` int(11) NOT NULL,
  `item_type` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `date_found` date DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `found_items`
--

INSERT INTO `found_items` (`id`, `item_type`, `description`, `location`, `date_found`, `email`, `image_path`, `submitted_at`) VALUES
(1, 'Mobile', 'black samsung', 'library', '2025-05-11', 'prajithpearson@gmail.com', NULL, '2025-05-12 16:17:18'),
(2, 'Headphones', 'bose\r\n', 'c block', '2025-05-09', 'prajithpearson@gmail.com', 'images/1747078612_WIN_20250421_12_44_22_Pro.jpg', '2025-05-12 19:36:52');

-- --------------------------------------------------------

--
-- Table structure for table `lost_items`
--

CREATE TABLE `lost_items` (
  `id` int(11) NOT NULL,
  `item_type` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `date_lost` date DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lost_items`
--

INSERT INTO `lost_items` (`id`, `item_type`, `description`, `location`, `date_lost`, `email`, `submitted_at`) VALUES
(1, 'Mobile', 'samsung mobile', 'library', '2025-05-05', 'prajith.240100@csbs.ritchennai.edu.in', '2025-05-12 16:55:42'),
(2, 'Mobile', 'samsung mobile', 'library', '2025-05-05', 'prajith.240100@csbs.ritchennai.edu.in', '2025-05-12 17:03:55'),
(3, 'Headphones', 'sony', 'canteen', '2025-05-06', 'prajithpearson10e17@gmail.com', '2025-05-12 17:08:16'),
(4, 'ID Card', '1st year', 'c block', '2025-05-05', 'prajithpearson10e17@gmail.com', '2025-05-12 17:20:09'),
(5, 'Ornaments', 'watch', 'c block', '2025-05-05', 'prajith.240100@csbs.ritchennai.edu.in', '2025-05-12 17:27:12'),
(6, 'Ornaments', 'brace', 'library', '2025-05-06', 'walt.240100@csbs.ritchennai.edu.in', '2025-05-12 17:28:00'),
(7, 'Headphones', 'watch', 'c block', '2025-05-01', 'prajith.240100@csbs.ritchennai.edu.in', '2025-05-12 17:28:51'),
(8, 'Headphones', 'sony', 'library', '2025-05-03', 'prajith.240100@csbs.ritchennai.edu.in', '2025-05-12 17:30:13'),
(9, 'Headphones', 'realme', 'library', '2025-05-07', 'sakti.240100@csbs.ritchennai.edu.in', '2025-05-12 17:31:48'),
(10, 'Headphones', 'sam', 'library', '2025-05-09', 'prajith.240100@csbs.ritchennai.edu.in', '2025-05-12 17:32:10');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`) VALUES
(1, 'prajith.240100@csbs.ritchennai.edu.in', '$2y$10$sN3/yT0alix77FJ/RCyuxOnaufluj5umgyoDDemUFI2SPjwBoTz/G'),
(2, 'nirmal.240090@csbs.ritchennai.edu.in', '$2y$10$z4Npq7ZQP7ca/BRdHDwvjuMwQp3sRs7yRgV7d1XIkn8uLDDQzAFh6');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `claims`
--
ALTER TABLE `claims`
  ADD PRIMARY KEY (`id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `found_items`
--
ALTER TABLE `found_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lost_items`
--
ALTER TABLE `lost_items`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `claims`
--
ALTER TABLE `claims`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `found_items`
--
ALTER TABLE `found_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `lost_items`
--
ALTER TABLE `lost_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `claims`
--
ALTER TABLE `claims`
  ADD CONSTRAINT `claims_ibfk_1` FOREIGN KEY (`item_id`) REFERENCES `found_items` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
