-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 11, 2025 at 09:03 PM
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
-- Database: `mondy_cinema_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `Admin_id` int(11) NOT NULL,
  `Admin_email` varchar(30) NOT NULL,
  `Admin_password` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`Admin_id`, `Admin_email`, `Admin_password`) VALUES
(1234, 'mondycinema2025@gmail.com', 'Mondy@123');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `m_id` int(11) NOT NULL,
  `Name` varchar(40) NOT NULL,
  `Email` varchar(70) NOT NULL,
  `pNumber` varchar(10) NOT NULL,
  `Message` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`m_id`, `Name`, `Email`, `pNumber`, `Message`) VALUES
(1, 'Abdul Rashid', 'abdhu2001@gamil.com', '0765669093', 'Hi software engineer'),
(2, 'yara', 'Risam@gmail.com', '0765669093', 'hi yara');

-- --------------------------------------------------------

--
-- Table structure for table `movie`
--

CREATE TABLE `movie` (
  `movie_id` int(11) NOT NULL,
  `movieName` varchar(50) NOT NULL,
  `language` varchar(20) NOT NULL,
  `duration` time NOT NULL,
  `moviePoster` varchar(100) NOT NULL,
  `slidePoster` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `trailor` varchar(300) NOT NULL,
  `movieStatus` varchar(25) NOT NULL,
  `releaseDate` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `movie`
--

INSERT INTO `movie` (`movie_id`, `movieName`, `language`, `duration`, `moviePoster`, `slidePoster`, `description`, `trailor`, `movieStatus`, `releaseDate`) VALUES
(3, 'leo2', 'Tamil', '01:30:00', '1756493095_html.jpg', '1756493095_3.jpg', '                                                                                                                                                                                    heyn man how are you dude                                                                                                                                                ', 'https://www.bing.com/videos/riverview/relatedvideo?q=leo+trailer&mid=8A86821415FDB9C7263A8A86821415FDB9C7263A&FORM=VIRE', 'Now Showing', '2025-09-17'),
(10, 'Lokah', 'Tamil', '14:30:00', '1757537679_lokah-box-office-collection.jpg', '1757537679_1955582-lokah-movie-poster.jpg', 'Lokah Chapter 1: Chandra | Official Trailer | Kalyani | Naslen | Dominic Arun | Nimish Ravi', 'https://youtu.be/qs0LK7WQbC8', 'Now Showing', '2025-09-09');

-- --------------------------------------------------------

--
-- Table structure for table `movie_booking`
--

CREATE TABLE `movie_booking` (
  `bookingId` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `show_id` int(11) NOT NULL,
  `bookedDate` datetime NOT NULL DEFAULT current_timestamp(),
  `seatNo` varchar(150) NOT NULL,
  `paidAmount` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `movie_booking`
--

INSERT INTO `movie_booking` (`bookingId`, `user_id`, `show_id`, `bookedDate`, `seatNo`, `paidAmount`) VALUES
(8, 1, 5, '2025-09-09 22:08:23', '[\"1\",\"2\",\"3\",\"4\",\"5\"]', 0),
(9, 1, 3, '2025-09-09 22:26:18', '[\"1\",\"2\",\"3\",\"4\"]', 0),
(10, 1, 3, '2025-09-09 22:34:41', '[\"5\",\"6\",\"7\",\"8\",\"9\",\"10\"]', 0),
(11, 1, 5, '2025-09-09 22:35:33', '[\"50\"]', 0),
(12, 1, 5, '2025-09-09 23:55:41', '[\"99\",\"100\"]', 0),
(13, 1, 5, '2025-09-09 23:56:26', '[\"99\",\"100\"]', 0),
(14, 1, 3, '2025-09-10 00:34:49', '[\"118\",\"119\",\"120\"]', 15),
(15, 1, 3, '2025-09-10 00:42:19', '[\"67\",\"68\",\"69\"]', 24),
(16, 1, 3, '2025-09-10 20:06:24', '[\"52\",\"53\"]', 16),
(17, 9, 4, '2025-09-11 02:17:46', '[\"1\"]', 10),
(18, 9, 7, '2025-09-11 02:26:42', '[\"82\",\"83\"]', 16),
(19, 9, 7, '2025-09-11 15:54:37', '[\"21\",\"22\",\"23\",\"24\"]', 40);

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `payment_id` int(11) NOT NULL,
  `bookingId` int(11) NOT NULL,
  `payment_date` datetime NOT NULL DEFAULT current_timestamp(),
  `amountPaid` int(11) NOT NULL,
  `method` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `screening`
--

CREATE TABLE `screening` (
  `show_id` int(11) NOT NULL,
  `screenDate` date NOT NULL,
  `screenTime` time NOT NULL,
  `movie_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `screening`
--

INSERT INTO `screening` (`show_id`, `screenDate`, `screenTime`, `movie_id`) VALUES
(3, '2025-09-13', '00:14:00', 3),
(5, '2025-09-11', '21:28:00', 3),
(6, '2025-09-12', '16:00:00', 10),
(7, '2025-09-12', '19:00:00', 10);

-- --------------------------------------------------------

--
-- Table structure for table `ticket`
--

CREATE TABLE `ticket` (
  `ticket_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `seatNumber` int(100) NOT NULL,
  `user_id` int(11) NOT NULL,
  `show_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `user_email` varchar(40) NOT NULL,
  `password` varchar(30) NOT NULL,
  `Full Name` varchar(40) DEFAULT NULL,
  `DOB` date DEFAULT NULL,
  `p_number` varchar(10) DEFAULT NULL,
  `profile` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `user_email`, `password`, `Full Name`, `DOB`, `p_number`, `profile`) VALUES
(1, 'abdhulrashidh2002@gmail.com', 'rashid2002', NULL, NULL, NULL, NULL),
(2, 'yara@gmail.com', 'yara1234', NULL, NULL, NULL, NULL),
(3, 'mohammadurisam2002@gmail.com', 'risam@123', NULL, NULL, NULL, NULL),
(4, '2002@gamil.com', 'ijhg453', NULL, NULL, NULL, NULL),
(5, 'farsana@gmail.com', 'farsana123', NULL, NULL, NULL, NULL),
(6, 'Rilfan', 'rilfan@123', 'Abdullah Rilfan', '2025-09-03', '0777707156', 'WIN_20241127_20_55_56_Pro.jpg'),
(7, '1234@gmail.com', 'R1234r', 'Abdullah Rilfan', '2025-09-26', '0778988197', NULL),
(8, 'ahamed@gmail.com', 'ahamed12', 'Ahamed', '2025-09-02', '0765669093', NULL),
(9, 'rashid@gmail.com', 'r@123', 'Rashid Risam', '2002-11-13', '0765669093', '1757536781_1.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`Admin_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`m_id`);

--
-- Indexes for table `movie`
--
ALTER TABLE `movie`
  ADD PRIMARY KEY (`movie_id`);

--
-- Indexes for table `movie_booking`
--
ALTER TABLE `movie_booking`
  ADD PRIMARY KEY (`bookingId`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `show_id` (`show_id`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `bookingId` (`bookingId`);

--
-- Indexes for table `screening`
--
ALTER TABLE `screening`
  ADD PRIMARY KEY (`show_id`),
  ADD KEY `fk_movie_screening` (`movie_id`);

--
-- Indexes for table `ticket`
--
ALTER TABLE `ticket`
  ADD PRIMARY KEY (`ticket_id`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `show_id` (`show_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `m_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `movie`
--
ALTER TABLE `movie`
  MODIFY `movie_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `movie_booking`
--
ALTER TABLE `movie_booking`
  MODIFY `bookingId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `screening`
--
ALTER TABLE `screening`
  MODIFY `show_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `ticket`
--
ALTER TABLE `ticket`
  MODIFY `ticket_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `payment_ibfk_1` FOREIGN KEY (`bookingId`) REFERENCES `movie_booking` (`bookingId`);

--
-- Constraints for table `screening`
--
ALTER TABLE `screening`
  ADD CONSTRAINT `fk_movie_screening` FOREIGN KEY (`movie_id`) REFERENCES `movie` (`movie_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
