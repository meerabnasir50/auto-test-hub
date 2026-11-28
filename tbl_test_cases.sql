-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 27, 2024 at 07:05 PM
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
-- Database: `autotesthub_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_test_cases`
--

CREATE TABLE `tbl_test_cases` (
  `test_case_id` int(11) NOT NULL,
  `test_case_challengeID` int(11) NOT NULL,
  `test_case_input` varchar(255) NOT NULL,
  `test_case_output` varchar(255) NOT NULL,
  `test_case_result` enum('T','F') NOT NULL,
  `test_case_status` enum('A','B') NOT NULL DEFAULT 'A',
  `test_case_createdDate` datetime NOT NULL DEFAULT current_timestamp(),
  `test_case_updatedDate` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_test_cases`
--

INSERT INTO `tbl_test_cases` (`test_case_id`, `test_case_challengeID`, `test_case_input`, `test_case_output`, `test_case_result`, `test_case_status`, `test_case_createdDate`, `test_case_updatedDate`) VALUES
(5, 2, 'abc', 'a', 'T', 'A', '2024-03-27 02:01:05', NULL),
(8, 5, '9,5', '45', 'T', 'A', '2024-03-27 10:50:35', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_test_cases`
--
ALTER TABLE `tbl_test_cases`
  ADD PRIMARY KEY (`test_case_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_test_cases`
--
ALTER TABLE `tbl_test_cases`
  MODIFY `test_case_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
