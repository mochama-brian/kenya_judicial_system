-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 10, 2026 at 03:57 PM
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
-- Database: `kenya_judicial_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cases`
--

CREATE TABLE `cases` (
  `id` int(11) NOT NULL,
  `case_number` varchar(60) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('Filed','Under Review','In Court','Judgment','Closed') DEFAULT 'Filed',
  `filed_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cases`
--

INSERT INTO `cases` (`id`, `case_number`, `title`, `description`, `status`, `filed_by`, `created_at`) VALUES
(1, 'KJS-001-2026', 'Republic vs Sample', 'Initial test case filing', 'Filed', 1, '2026-02-10 12:17:29'),
(2, 'KJS-002-2025', 'Republic vs Kamau', 'Fraud investigation case', 'Under Review', 2, '2025-11-14 12:17:29'),
(3, 'KJS-003-2025', 'Mutiso vs County Gov', 'Land ownership dispute', 'In Court', 3, '2025-11-23 12:17:29'),
(4, 'KJS-004-2025', 'State vs Ochieng', 'Traffic offense appeal', 'Closed', 2, '2025-12-02 12:17:29'),
(5, 'KJS-005-2025', 'Njeri vs Bank Ltd', 'Loan recovery litigation', 'Judgment', 4, '2025-12-14 12:17:29'),
(6, 'KJS-006-2025', 'Republic vs Hassan', 'Criminal appeal filing', 'In Court', 5, '2025-12-25 12:17:29'),
(7, 'KJS-007-2025', 'County vs Builders Ltd', 'Public procurement dispute', 'Under Review', 3, '2026-01-07 12:17:29'),
(8, 'KJS-008-2025', 'Wambui vs Insurance PLC', 'Accident compensation claim', 'Filed', 2, '2026-01-21 12:17:29');

-- --------------------------------------------------------

--
-- Table structure for table `documents`
--

CREATE TABLE `documents` (
  `id` int(11) NOT NULL,
  `case_id` int(11) NOT NULL,
  `file_name` varchar(255) DEFAULT NULL,
  `stored_name` varchar(255) DEFAULT NULL,
  `uploaded_by` int(11) DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `documents`
--

INSERT INTO `documents` (`id`, `case_id`, `file_name`, `stored_name`, `uploaded_by`, `uploaded_at`) VALUES
(1, 2, 'charge_sheet.pdf', 'doc_1002.pdf', 2, '2025-11-15 12:17:29'),
(2, 3, 'land_title_scan.pdf', 'doc_1003.pdf', 3, '2025-11-24 12:17:29'),
(3, 4, 'appeal_judgment.pdf', 'doc_1004.pdf', 2, '2025-12-03 12:17:29'),
(4, 5, 'bank_statements.pdf', 'doc_1005.pdf', 4, '2025-12-17 12:17:29'),
(5, 6, 'witness_statement.pdf', 'doc_1006.pdf', 5, '2025-12-27 12:17:29'),
(6, 7, 'procurement_contract.pdf', 'doc_1007.pdf', 3, '2026-01-08 12:17:29'),
(7, 8, 'medical_report.pdf', 'doc_1008.pdf', 2, '2026-01-22 12:17:29');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `message`, `is_read`, `created_at`) VALUES
(1, 2, 'New case assigned for preliminary review.', 1, '2025-11-14 12:17:29'),
(2, 3, 'Court hearing scheduled for KJS-003-2025.', 1, '2025-11-25 12:17:29'),
(3, 4, 'Judgment uploaded for KJS-005-2025.', 1, '2025-12-18 12:17:29'),
(4, 5, 'Upload additional witness documents.', 0, '2025-12-28 12:17:29'),
(5, 2, 'Case status updated to Filed.', 0, '2026-01-22 12:17:29');

-- --------------------------------------------------------

--
-- Table structure for table `report_logs`
--

CREATE TABLE `report_logs` (
  `id` int(11) NOT NULL,
  `generated_by` int(11) DEFAULT NULL,
  `report_type` varchar(100) DEFAULT NULL,
  `generated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `report_logs`
--

INSERT INTO `report_logs` (`id`, `generated_by`, `report_type`, `generated_at`) VALUES
(1, 1, 'Monthly Case Summary – December', '2025-11-17 12:17:29'),
(2, 1, 'Pending Cases Report – January', '2025-12-17 12:17:29'),
(3, 1, 'Judgments Issued – February', '2026-01-13 12:17:29'),
(4, 1, 'User Activity Audit – March', '2026-02-03 12:17:29');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `role` enum('admin','staff') NOT NULL DEFAULT 'staff',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `phone`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'Brian Mochama', '0741934436', 'admin', '123', 'admin', '2026-02-10 12:17:29'),
(2, 'Court Clerk', '0700000000', 'clerk1', '123', 'staff', '2026-02-10 12:17:29'),
(3, 'Alice Wanjiru', '0712345678', 'awanjiru', '123', 'staff', '2025-11-07 12:17:29'),
(4, 'Samuel Otieno', '0722334455', 'sotieno', '123', 'staff', '2025-11-20 12:17:29'),
(5, 'Faith Njeri', '0709887766', 'fnjeri', '123', 'staff', '2025-11-28 12:17:29'),
(6, 'Peter Mwangi', '0711998877', 'pmwangi', '123', 'staff', '2025-12-11 12:17:29');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cases`
--
ALTER TABLE `cases`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `case_number` (`case_number`),
  ADD KEY `filed_by` (`filed_by`);

--
-- Indexes for table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `case_id` (`case_id`),
  ADD KEY `uploaded_by` (`uploaded_by`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `report_logs`
--
ALTER TABLE `report_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `generated_by` (`generated_by`);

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
-- AUTO_INCREMENT for table `cases`
--
ALTER TABLE `cases`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `report_logs`
--
ALTER TABLE `report_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cases`
--
ALTER TABLE `cases`
  ADD CONSTRAINT `cases_ibfk_1` FOREIGN KEY (`filed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `documents`
--
ALTER TABLE `documents`
  ADD CONSTRAINT `documents_ibfk_1` FOREIGN KEY (`case_id`) REFERENCES `cases` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `documents_ibfk_2` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `report_logs`
--
ALTER TABLE `report_logs`
  ADD CONSTRAINT `report_logs_ibfk_1` FOREIGN KEY (`generated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
