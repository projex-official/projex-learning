-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 26, 2026 at 02:09 PM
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
-- Database: `travel_practice`
--

-- --------------------------------------------------------

--
-- Table structure for table `destinations`
--

CREATE TABLE `destinations` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `region` varchar(100) NOT NULL,
  `best_months` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `destinations`
--

INSERT INTO `destinations` (`id`, `name`, `region`, `best_months`) VALUES
(1, 'Hunza', 'Gilgit-Baltistan', 'April to October'),
(2, 'Skardu', 'Gilgit-Baltistan', 'May to September'),
(3, 'Swat', 'Khyber Pakhtunkhwa', 'March to October'),
(4, 'Naran', 'Khyber Pakhtunkhwa', 'May to September'),
(5, 'Murree', 'Punjab', 'December to February, June to August');

-- --------------------------------------------------------

--
-- Table structure for table `hotels`
--

CREATE TABLE `hotels` (
  `id` int(11) NOT NULL,
  `destination_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `price_per_night` decimal(10,2) NOT NULL,
  `rating` decimal(2,1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hotels`
--

INSERT INTO `hotels` (`id`, `destination_id`, `name`, `price_per_night`, `rating`) VALUES
(1, 1, 'Eagle Nest Hotel', 12000.00, 4.8),
(2, 1, 'Hunza Serena Inn', 18000.00, 4.9),
(3, 1, 'Old Hunza Inn', 4500.00, 4.3),
(4, 2, 'Shangrila Resort', 22000.00, 4.7),
(5, 2, 'Skardu Guest House', 4000.00, 4.1),
(6, 2, 'Mountain Lodge Skardu', 8500.00, 4.5),
(7, 3, 'Swat Continental Hotel', 7500.00, 4.4),
(8, 3, 'Malam Jabba Resort', 15000.00, 4.6),
(9, 3, 'Kalam Riverside Inn', 4800.00, 4.2),
(10, 4, 'Naran Valley Hotel', 6500.00, 4.3),
(11, 4, 'Saif-ul-Muluk View Resort', 9000.00, 4.6),
(12, 5, 'Mall Road Budget Stay', 3500.00, 3.9);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `destinations`
--
ALTER TABLE `destinations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hotels`
--
ALTER TABLE `hotels`
  ADD PRIMARY KEY (`id`),
  ADD KEY `destination_id` (`destination_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `destinations`
--
ALTER TABLE `destinations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `hotels`
--
ALTER TABLE `hotels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `hotels`
--
ALTER TABLE `hotels`
  ADD CONSTRAINT `hotels_ibfk_1` FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
