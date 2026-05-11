-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 11, 2026 at 12:07 PM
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
-- Database: `gpmsa`
--

-- --------------------------------------------------------

--
-- Table structure for table `individual_passes`
--

CREATE TABLE `individual_passes` (
  `pass_id` int(11) NOT NULL,
  `visitor_name` varchar(100) NOT NULL,
  `id_number` varchar(20) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `purpose` text DEFAULT NULL,
  `gate_no` int(11) DEFAULT NULL,
  `time_in` timestamp NOT NULL DEFAULT current_timestamp(),
  `time_out` datetime DEFAULT NULL,
  `status` enum('Pending','Approved','Exited') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `individual_passes`
--

INSERT INTO `individual_passes` (`pass_id`, `visitor_name`, `id_number`, `phone`, `purpose`, `gate_no`, `time_in`, `time_out`, `status`) VALUES
(1, 'denno', '345678', NULL, 'kuona vc', 1, '2026-05-07 09:01:50', '2026-05-07 11:23:54', 'Exited'),
(2, 'joseph ochieng', '4445773636', '0743890376', 'tum customer care', 1, '2026-05-07 09:22:35', '2026-05-07 11:23:51', 'Exited'),
(3, 'joseph ochieng', '4445773636', '0789435937', 'tum customer care', 1, '2026-05-07 09:23:11', NULL, 'Pending'),
(4, 'Nolin Nduku', '1234567', '0712345678', 'see a classmate', 1, '2026-05-07 09:51:47', '2026-05-07 11:59:15', 'Exited'),
(5, 'Achien', '123456', '0789435937', 'see a friend', 0, '2026-05-07 09:57:15', NULL, 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `luggage_passes`
--

CREATE TABLE `luggage_passes` (
  `luggage_id` int(11) NOT NULL,
  `item_description` text NOT NULL,
  `serial_number` varchar(50) DEFAULT NULL,
  `owner_name` varchar(100) DEFAULT NULL,
  `status` enum('Pending','Cleared') DEFAULT 'Pending',
  `gate_no` int(11) DEFAULT NULL,
  `recorded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reset_requests`
--

CREATE TABLE `reset_requests` (
  `request_id` int(11) NOT NULL,
  `user_email` varchar(100) DEFAULT NULL,
  `request_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('Pending','Completed') DEFAULT 'Pending',
  `handled_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reset_requests`
--

INSERT INTO `reset_requests` (`request_id`, `user_email`, `request_date`, `status`, `handled_by`) VALUES
(1, 'muga@gmail.com', '2026-05-07 11:23:06', 'Completed', 16),
(2, 'muga@gmail.com', '2026-05-07 11:39:44', 'Completed', 16),
(3, 'dennis@gmail.com', '2026-05-07 11:49:25', 'Pending', NULL),
(4, 'alex@gmail.com', '2026-05-08 16:53:27', 'Completed', 16);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','security','staff') DEFAULT 'security',
  `security_question` varchar(255) DEFAULT NULL,
  `security_answer` varchar(255) DEFAULT NULL,
  `signup_date` date DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password`, `role`, `security_question`, `security_answer`, `signup_date`) VALUES
(9, 'denno', 'denno@gmail.com', '$2y$10$e8a4rkM7etKbzuy60mzggOhshbF4ZG/eIy8MDeYXoUnRqSXhZD9nC', 'admin', NULL, NULL, '2026-05-07'),
(10, 'marley', 'marley@gmail.com', '$2y$10$KFDDe9Td50SOwpJPvSLqNeMcUtvUwxvKwQGHkxEBOEb/e6J.D7qoi', 'security', NULL, NULL, '2026-05-07'),
(11, 'Litt', 'Litt@gmail.com', '$2y$10$u35DE58erfVzGv0xyLw/S..eu6ibXl9uKm9IQ8LcXcdWjDu1nElqO', 'staff', NULL, NULL, '2026-05-07'),
(12, 'vers', 'vers@gmail.com', '$2y$10$fPBjuOqtkQCPsvO/J6VsD.0hoIvvTZIPwvLydRD9pO6lfc2RU39ca', 'security', NULL, NULL, '2026-05-07'),
(14, 'Ivy ', 'ivy@gmail.com', '$2y$10$KpQCvNNrjC1CU1gsc5UEE.KInhkOUpeSqQbdTuyZPNTOPX9OLphiy', 'staff', 'What was your first school?', '$2y$10$KXr/sfTCxE6c0ypG07EIVeK5cS79wA.u3S64Y7WauxRiFWDD9j7Lm', '2026-05-07'),
(16, 'dennis', 'dennis@gmail.com', '$2y$10$0mUVwA0AFlxMLRz.TYWem.FimIgOsKvLqJTu37/sMlsvATk5CZmK2', 'admin', 'What was your first school?', '$2y$10$Ya6tLWXb3tHxpwl2.4iCsea1rmuDJzxD5dUiYdYN.BTloHZUcH4ki', '2026-05-07'),
(17, 'lewi', 'lewi@gmail.com', '$2y$10$oBPKfD9ACicoyR6WaZxNR.SGxoKwe5vsMA9RsHCtZDRDoe8jRdbVe', 'staff', 'What was your first school?', '$2y$10$pqCvK.i.Z4u8RpDZLsBMs.NjVyNFK1McPAP8WsBKwWsB80/K8mDC6', '2026-05-07');

-- --------------------------------------------------------

--
-- Table structure for table `vehicle_passes`
--

CREATE TABLE `vehicle_passes` (
  `vehicle_id` int(11) NOT NULL,
  `reg_number` varchar(20) NOT NULL,
  `driver_name` varchar(100) DEFAULT NULL,
  `vehicle_type` varchar(50) DEFAULT NULL,
  `time_in` timestamp NOT NULL DEFAULT current_timestamp(),
  `time_out` datetime DEFAULT NULL,
  `status` enum('Entered','Exited') DEFAULT 'Entered',
  `gate_no` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vehicle_passes`
--

INSERT INTO `vehicle_passes` (`vehicle_id`, `reg_number`, `driver_name`, `vehicle_type`, `time_in`, `time_out`, `status`, `gate_no`) VALUES
(1, 'KDD 123R', 'Molline', NULL, '2026-05-07 09:58:37', NULL, 'Entered', 'Gate 2');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `individual_passes`
--
ALTER TABLE `individual_passes`
  ADD PRIMARY KEY (`pass_id`);

--
-- Indexes for table `luggage_passes`
--
ALTER TABLE `luggage_passes`
  ADD PRIMARY KEY (`luggage_id`);

--
-- Indexes for table `reset_requests`
--
ALTER TABLE `reset_requests`
  ADD PRIMARY KEY (`request_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `vehicle_passes`
--
ALTER TABLE `vehicle_passes`
  ADD PRIMARY KEY (`vehicle_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `individual_passes`
--
ALTER TABLE `individual_passes`
  MODIFY `pass_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `luggage_passes`
--
ALTER TABLE `luggage_passes`
  MODIFY `luggage_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reset_requests`
--
ALTER TABLE `reset_requests`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `vehicle_passes`
--
ALTER TABLE `vehicle_passes`
  MODIFY `vehicle_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
