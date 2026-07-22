-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Apr 27, 2026 at 05:46 PM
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
-- Database: `complaint_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id` int(11) NOT NULL,
  `issue` varchar(100) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `section` varchar(100) DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `complaint_date` date DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`id`, `issue`, `details`, `name`, `section`, `contact`, `complaint_date`, `status`) VALUES
(1, 'Charging Problem', 'Chaging socket not working in 37-704', 'Ajay Yadav', 'D2521', '9876543210', '2026-04-22', 'Pending'),
(2, 'Wi-fi Problem', 'LPU wireless not working properly ...', 'Aadrsh Chaurasiya', 'D2521', '9876543210', '2026-04-22', 'solved');

-- --------------------------------------------------------

--
-- Table structure for table `emergency_reports`
--

CREATE TABLE `emergency_reports` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `item` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `department` varchar(100) DEFAULT NULL,
  `report_date` date DEFAULT NULL,
  `report_time` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `emergency_reports`
--

INSERT INTO `emergency_reports` (`id`, `name`, `phone`, `item`, `description`, `image`, `status`, `created_at`, `department`, `report_date`, `report_time`) VALUES
(1, 'Ajay Yadav', '9876543210', 'Wallet', 'I lost my wallet during academic session from 38-504', '1776961018_download (1).jfif', 'pending', '2026-04-23 16:16:58', 'MCA', '2026-04-23', '21:45:00');

-- --------------------------------------------------------

--
-- Table structure for table `found_items`
--

CREATE TABLE `found_items` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `item` varchar(100) DEFAULT NULL,
  `section` varchar(100) DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `found_date` date DEFAULT NULL,
  `status` varchar(50) DEFAULT 'unclaimed'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `found_items`
--

INSERT INTO `found_items` (`id`, `name`, `item`, `section`, `contact`, `description`, `found_date`, `status`) VALUES
(1, 'Ajay Yadav', 'Phone', 'D2521', '9876543210', 'I receive my phone from security office...\r\n', '2026-04-22', 'returned');

-- --------------------------------------------------------

--
-- Table structure for table `lost_items`
--

CREATE TABLE `lost_items` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `item` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `section` varchar(100) DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `lost_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lost_items`
--

INSERT INTO `lost_items` (`id`, `name`, `item`, `description`, `status`, `section`, `contact`, `lost_date`) VALUES
(1, 'Ajay Yadav', 'Phone', 'I lost my phone from 38-704', 'Pending', 'D2521', '9876543210', '2026-04-22'),
(2, 'Aadrsh Chaurasiya', 'Watch', 'I lost my watch during the academic session in 36-405', 'found', 'D2521', '9876543210', '2026-04-22');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `otp` varchar(10) DEFAULT NULL,
  `otp_expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`, `otp`, `otp_expiry`) VALUES
(2, 'Ajay Yadav', 'ajay@gmail.com', '$2y$10$MoSQ5XodDIG1Iscbw3num.FxnPupBSpX8q3AUa5YJnQ9bYpRzbuwK', 'admin', '2026-04-22 13:57:19', NULL, NULL),
(3, 'Aniket Sharma', 'wwhitedevil000@gmail.com', '$2y$10$ny5e9B8PZokVGvG7dwdx9OW/RC/J62.348QTFZKNvHxXjMM2sJaeW', 'admin', '2026-04-27 09:18:41', '589950', '2026-04-27 14:53:41'),
(4, 'Rishabh', 'rishabh1772005@gmail.com', '$2y$10$OjgUTOp2UFx.x0xdSZ1cH.1KaG25XQfOoKxegaK1H7GmqtU5.LroG', 'admin', '2026-04-27 09:21:03', '627842', '2026-04-27 14:56:03');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `emergency_reports`
--
ALTER TABLE `emergency_reports`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `emergency_reports`
--
ALTER TABLE `emergency_reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `found_items`
--
ALTER TABLE `found_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `lost_items`
--
ALTER TABLE `lost_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
