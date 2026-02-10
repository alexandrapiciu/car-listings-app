-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: May 26, 2024 at 10:48 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `diana`
--

-- --------------------------------------------------------

--
-- Table structure for table `masini`
--

CREATE TABLE `masini` (
  `id` int(11) NOT NULL,
  `brand` varchar(30) NOT NULL,
  `year` int(11) NOT NULL,
  `cutie` varchar(30) NOT NULL,
  `tip_masina` varchar(30) NOT NULL,
  `poza` varchar(360) DEFAULT NULL,
  `pret` int(11) NOT NULL,
  `contact` int(11) NOT NULL,
  `cp` int(6) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `masini`
--

INSERT INTO `masini` (`id`, `brand`, `year`, `cutie`, `tip_masina`, `poza`, `pret`, `contact`, `cp`) VALUES
(1, 'volkswagen bora', 2010, 'manuala', 'sedan', 'images/bora2010.jpg', 8000, 753568964, 90),
(2, 'audi a3', 2018, 'hidramata', 'break', 'images/a32018.jpg', 21000, 716281725, 130),
(3, 'volkswagen bora', 2006, 'manuala', 'break', 'images/bora2013.jpeg', 2100, 742479753, 99),
(4, 'audi q7', 2019, 'hidramata', 'SUV', 'images/audiq7.jpg', 34000, 764792763, 220),
(5, 'ford focus', 2013, 'manuala', 'sedan', 'images/ford-focus2013.jpg', 8000, 864679357, 87),
(6, 'ford focus', 2020, 'hidramata', 'sedan', 'images/ford-focus.jpg', 18000, 785457437, 112),
(7, 'seat ibiza', 2006, 'manuala', 'break', 'images/seat-ibiza.jpg', 15000, 765675357, 79),
(9, 'audi a3', 2023, 'hidramata', 'sedan', 'images/audia3.jpg', 30000, 787878888, 160),
(10, 'mercedes s class', 2021, 'hidramata', 'sedan', '', 60000, 753579654, 280);

-- --------------------------------------------------------

--
-- Table structure for table `test`
--

CREATE TABLE `test` (
  `id` int(11) NOT NULL,
  `nume` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `test`
--

INSERT INTO `test` (`id`, `nume`) VALUES
(1, 'diana');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `masini`
--
ALTER TABLE `masini`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `test`
--
ALTER TABLE `test`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `masini`
--
ALTER TABLE `masini`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `test`
--
ALTER TABLE `test`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
