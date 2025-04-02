-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 02, 2025 at 05:06 PM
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
-- Database: `viareview.com`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'Business Services'),
(2, 'Events & Entertainment'),
(3, 'Health & Medical'),
(4, 'Home Services'),
(5, 'Legal Services & Government'),
(6, 'Public & Local Services'),
(7, 'Restaurants & Bars'),
(8, 'Travel & Vacation'),
(9, 'Vehicles & Transportation');

-- --------------------------------------------------------

--
-- Table structure for table `forget_pass`
--

CREATE TABLE `forget_pass` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `reset_token` varchar(255) NOT NULL,
  `token_expiry` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `forget_pass`
--

INSERT INTO `forget_pass` (`id`, `email`, `reset_token`, `token_expiry`) VALUES
(1, 'artiguptaflyfair@gmail.com\r\n', '', '2025-04-01 14:03:27'),
(3, 'artiguptaflyfair@gmail.com', '782c2c501f188756a66d3a70b26c2d03a01154d65785bdb99b87cf14e35954a3cf96a9562bbbbdf301a5b8e4d7279e0c08fb', '2025-04-01 16:05:30');

-- --------------------------------------------------------

--
-- Table structure for table `register`
--

CREATE TABLE `register` (
  `id` int(11) NOT NULL,
  `website` varchar(255) DEFAULT NULL,
  `companyname` varchar(255) DEFAULT NULL,
  `firstname` varchar(100) DEFAULT NULL,
  `lastname` varchar(100) DEFAULT NULL,
  `jobtitle` varchar(150) DEFAULT NULL,
  `workemail` varchar(255) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `subcategory_id` int(11) DEFAULT NULL,
  `number` varchar(20) DEFAULT NULL,
  `annualrevenue` decimal(15,2) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `register`
--

INSERT INTO `register` (`id`, `website`, `companyname`, `firstname`, `lastname`, `jobtitle`, `workemail`, `country`, `category_id`, `subcategory_id`, `number`, `annualrevenue`, `password`) VALUES
(1, 'asthaanimaation.com', 'astha animation', 'jitendra', 'yadav', 'php developer', 'jitendra@gmail.com', 'US', 1, 1, '123456', 10000.00, '$2y$10$2IYAhsheQiAS7En/4fjKze2GhyBKQrC5mIO3kFDUk3M1FEqPbNiwq'),
(2, 'asthaanimaation.com', 'hitech solution', 'aarti', 'gupta', 'laravel developer', 'arti@gmail.com', 'US', 6, 12, '32314654', 2000.00, '$2y$10$7I/0vgJ/d/aUaau9hxoggeWZQyiQZdZkkAcW2YhgIPkw3UVy.z0DW'),
(3, 'asthaanimaation.com', 'flyfairtravels', 'radhika', 'gupta', 'hr', 'radhika@gmail.com', 'CA', 8, 15, '', 0.00, '$2y$10$K3UWlGrk.aYlwR.kdUnlf.mYznDAzGgdNkav/x.Qg/z4w1BEKRf0G'),
(4, '', '', '', '', '', '', '', 0, 0, '', 2000.00, '$2y$10$jpdd2.L0rJs.z7.c4H.xMOdo08C5XvaEZV.gc9oIrVQ1UCzktcx2K'),
(5, 'mini.com', 'mini skb', 'arti', 'gupta', 'seo marketing', 'roohi@gmail.om', 'CA', 9, 18, '1234567890', 10000.00, '$2y$10$WFF5i./ovi5/WFCOpAwA2uLur3aITsrSPJdL/MlXza4oLLWtZUO4u');

-- --------------------------------------------------------

--
-- Table structure for table `subcategories`
--

CREATE TABLE `subcategories` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subcategories`
--

INSERT INTO `subcategories` (`id`, `category_id`, `name`) VALUES
(1, 1, 'flight booking 1'),
(2, 1, 'flight booking 2'),
(3, 2, 'fligth Event 1'),
(4, 2, 'fligth Event 2'),
(5, 3, 'flight Health 1'),
(6, 3, 'flight Health 2'),
(7, 4, 'Flight Home1'),
(8, 4, 'flight home 2'),
(9, 5, 'Flight Legal 1'),
(10, 5, 'Flight Legal 2'),
(11, 6, 'Flight public 1'),
(12, 6, 'Flight public 2'),
(13, 7, 'FlightRestaurant 1'),
(14, 7, 'FlightRestaurant 2'),
(15, 8, 'Flight Vacation 1'),
(16, 8, 'Flight Vacation 2'),
(17, 9, 'Flight Vehicles 1'),
(18, 9, 'Flight Vehicles 2');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `cpassword` varchar(255) NOT NULL,
  `reset_token` varchar(255) DEFAULT NULL,
  `token_expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `email`, `password`, `cpassword`, `reset_token`, `token_expiry`) VALUES
(89, 'arti@gmail.com', '$2y$10$wyuEDiOa.GfdwwrZWltJCe3stFG/cg03UNEb/2iarCg4C6kZPL76O', '$2y$10$RTAQuzvHG.2lIAG29SZepOmrRqc0pkLfq3VCEK/e8nZPpn8FEqUvi', NULL, NULL),
(90, 'kini@gmail.com', '$2y$10$CvtYX.ckT7lIRCNuniKMTO.Vu6bv9BGYA4bAtTwlF53z1Wl0DWhqK', '$2y$10$r.U3inl7gEzTBiqonfGufe5OLtgx1mqYRg7hj9gkcaHTeZPnk9i0a', NULL, NULL),
(91, 'simran@gmail.com', '$2y$10$zofvqFZU0c7tQe2jQzNjguA0QTMxthPMeK7CBmg39PeCmEF5sPE3e', '$2y$10$4XJqtmbkipIsuNGCLM9U7O2Soh/NlS0IRShLCFfChPR0FBHfSnMfe', NULL, NULL),
(92, 'deepak@gmail.com', '$2y$10$YiaLSOQIGavGyPYJ436PMeewgEUc2SYvz77UnGV1MuOFajArZe6/u', '$2y$10$yJRl/mnBP7UFfvafgfkfPenYZ/6Td699R2/MaZzHfT/6yzjMOaTqi', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `forget_pass`
--
ALTER TABLE `forget_pass`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `register`
--
ALTER TABLE `register`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `workemail` (`workemail`);

--
-- Indexes for table `subcategories`
--
ALTER TABLE `subcategories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `forget_pass`
--
ALTER TABLE `forget_pass`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `register`
--
ALTER TABLE `register`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `subcategories`
--
ALTER TABLE `subcategories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=93;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `subcategories`
--
ALTER TABLE `subcategories`
  ADD CONSTRAINT `subcategories_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
