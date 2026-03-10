-- phpMyAdmin SQL Dump
-- version 4.5.1
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Mar 09, 2026 at 10:54 PM
-- Server version: 10.1.19-MariaDB
-- PHP Version: 5.6.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `webassignment`
--

-- --------------------------------------------------------

--
-- Table structure for table `userdetails`
--

CREATE TABLE `userdetails` (
  `fullname` varchar(100) NOT NULL,
  `email` varchar(50) NOT NULL,
  `gender` text NOT NULL,
  `foods` varchar(150) NOT NULL,
  `quote` varchar(1000) NOT NULL,
  `education` varchar(50) NOT NULL,
  `time` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `userdetails`
--

INSERT INTO `userdetails` (`fullname`, `email`, `gender`, `foods`, `quote`, `education`, `time`) VALUES
(' ', '', '', '', '', '', ''),
('DERICK MBEZI BEATUS kato', 'DERICK@BEATUS.kl', 'male', 'Steak', 'ioooo', 'PhD', 'Morning'),
('mmmmm ali', 'kiebo@kilimanjaro.com', 'male', 'Chicken, Rice', 'iiooooo', 'PhD', 'Morning'),
('JOHN PAPIUS', 'papius@gmail.com', 'MALE', 'Pizza, Chicken, Rice', 'My dinner', 'CERTIFICATE', 'MORNING'),
('katoma kato', 'uooyttt@hhjjj.com', 'male', '', 'kaas aaabbbb aaavavavv avavavavavava aavavababaanana', 'Advanced Diploma', 'Midday');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `userdetails`
--
ALTER TABLE `userdetails`
  ADD PRIMARY KEY (`email`);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
