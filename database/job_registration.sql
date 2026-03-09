-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 09, 2026 at 02:40 AM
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
-- Database: `crud`
--

-- --------------------------------------------------------

--
-- Table structure for table `job_registration`
--

CREATE TABLE `job_registration` (
  `ID` int(11) NOT NULL,
  `CName` varchar(255) NOT NULL,
  `Apply_for` varchar(255) NOT NULL,
  `Degree` varchar(255) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `Contact` varchar(255) NOT NULL,
  `Image` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `job_registration`
--

INSERT INTO `job_registration` (`ID`, `CName`, `Apply_for`, `Degree`, `Email`, `Contact`, `Image`) VALUES
(22, 'Usman', 'Developer', 'BSC', 'usman@gmail.com', '03001234566', 'woman.jpg'),
(30, 'Mashood', 'Student', 'FSC', 'mashooad@gmail.com', '0321555555', 'Internship-1.png'),
(32, 'affan', 'student', 'BSSE', 'afffan@gmail.com', '03002147581', 'alex-suprun-ZHvM3XIOHoE-unsplash.jpg'),
(33, 'affan', 'web develper', 'bsse', 'affan@gmail.com', '03214698', 'mainpic.jfif'),
(34, 'ali', 'job', 'bscs', 'affan@gmail.com', '031245679', 'WhatsApp Image 2026-02-05 at 10.58.56 AM.jpeg'),
(35, 'M Affan', 'student', 'BSSE', 'maffandogar@gmail.com', '03002147000', 'car.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `job_registration`
--
ALTER TABLE `job_registration`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `job_registration`
--
ALTER TABLE `job_registration`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
