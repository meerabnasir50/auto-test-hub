-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 27, 2024 at 07:04 PM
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
-- Table structure for table `tbl_challenges`
--

CREATE TABLE `tbl_challenges` (
  `challenge_id` int(11) NOT NULL,
  `challenge_title` varchar(255) NOT NULL,
  `challenge_question` text NOT NULL,
  `challenge_instructions` text NOT NULL,
  `challenge_status` enum('A','B') NOT NULL DEFAULT 'A',
  `challenge_createdDate` datetime NOT NULL DEFAULT current_timestamp(),
  `challenge_updatedDate` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_challenges`
--

INSERT INTO `tbl_challenges` (`challenge_id`, `challenge_title`, `challenge_question`, `challenge_instructions`, `challenge_status`, `challenge_createdDate`, `challenge_updatedDate`) VALUES
(1, 'if-else Challenge', '<p>this is my dummy data challange</p>', '<p><strong>Follow these instructions:</strong></p><ul><li>instruction 1</li><li>instruction 2</li><li>instruction 3</li><li>do this and show me the results</li></ul>', 'A', '2024-03-20 22:39:38', NULL),
(2, 'New Test Update', '<p>this is just an exmple&nbsp;</p>', '<ul><li>ignore this&nbsp;</li><li>i\'ll add new challenges&nbsp;</li><li>ok&nbsp;</li><li>fine</li></ul><p>this is my new code instruction</p>', 'A', '2024-03-19 01:37:20', '2024-03-27 10:56:09'),
(5, 'Loops Update', '<p>This is new challenge related to loops.</p>', '<p>These are the main instructions you have to follow when you are solving the given challenge:</p><ol><li>Instruction 1</li><li>Instruction 2</li><li>New Task</li></ol>', 'A', '2024-03-27 10:46:12', '2024-03-27 10:46:35');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_challenges`
--
ALTER TABLE `tbl_challenges`
  ADD PRIMARY KEY (`challenge_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_challenges`
--
ALTER TABLE `tbl_challenges`
  MODIFY `challenge_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
