-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 01, 2024 at 11:23 AM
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
-- Table structure for table `tbl_challenges_passed`
--

CREATE TABLE `tbl_challenges_passed` (
  `challenge_passed_id` int(11) NOT NULL,
  `challenge_passed_challengeID` int(11) NOT NULL,
  `challenge_passed_userID` int(11) NOT NULL,
  `challenge_passed_createdDate` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_challenges_passed`
--

INSERT INTO `tbl_challenges_passed` (`challenge_passed_id`, `challenge_passed_challengeID`, `challenge_passed_userID`, `challenge_passed_createdDate`) VALUES
(1, 6, 2, '2024-05-01 12:45:06'),
(2, 6, 4, '2024-05-01 02:06:08'),
(3, 8, 4, '2024-05-01 02:07:31'),
(4, 9, 2, '2024-05-01 02:09:36'),
(5, 11, 2, '2024-05-01 02:12:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_challenges_passed`
--
ALTER TABLE `tbl_challenges_passed`
  ADD PRIMARY KEY (`challenge_passed_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_challenges_passed`
--
ALTER TABLE `tbl_challenges_passed`
  MODIFY `challenge_passed_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
