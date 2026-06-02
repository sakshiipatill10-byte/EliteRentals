-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 05, 2025 at 05:00 AM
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
-- Database: `room`
--

-- --------------------------------------------------------

--
-- Table structure for table `landlords`
--

CREATE TABLE `landlords` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `number` varchar(15) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `unique_id` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `landlords`
--

INSERT INTO `landlords` (`id`, `full_name`, `number`, `email`, `password`, `unique_id`, `created_at`) VALUES
(1, 'khalid', '8080062692', 'Khalid@gmail.com', '$2y$10$evERI0eocS2jMngOQ/TUWugN4fiUdLhjnbOGastKDXD0Qo9AukQ4e', 'ID5758', '2025-04-04 13:24:49');

-- --------------------------------------------------------

--
-- Table structure for table `rental_bookings`
--

CREATE TABLE `rental_bookings` (
  `booking_id` int(11) NOT NULL,
  `user_id` varchar(11) NOT NULL,
  `apartment_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `emergency_contact` varchar(20) NOT NULL,
  `preferred_move_in_date` date NOT NULL,
  `rent_duration` int(11) NOT NULL,
  `payment_method` enum('Credit Card','Debit Card','Net Banking','UPI') NOT NULL,
  `amount` int(11) NOT NULL,
  `payment_details` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rental_bookings`
--

INSERT INTO `rental_bookings` (`booking_id`, `user_id`, `apartment_id`, `name`, `email`, `phone`, `address`, `emergency_contact`, `preferred_move_in_date`, `rent_duration`, `payment_method`, `amount`, `payment_details`, `created_at`) VALUES
(1, '0', 0, 'khalid', 'Khalid@gmail.com', '08080062692', 'akjhdf', '08080062692', '2025-04-23', 24, 'UPI', 0, '{\"upi_id\":\"aesrdt@ybl\"}', '2025-04-04 20:00:34'),
(2, '0', 0, 'khalid', 'Khalid@gmail.com', '08080062692', 'akjhdf', '54561321654', '2025-04-25', 12, 'UPI', 0, '{\"upi_id\":\"aesrdt@ybl\"}', '2025-04-04 20:02:53'),
(3, 'ID5535', 0, 'khalid', 'Khalid@gmail.com', '08080062692', 'akjhdf', '54561321654', '2025-04-23', 6, 'UPI', 0, '{\"upi_id\":\"aesrdt@ybl\"}', '2025-04-04 20:04:23'),
(4, 'ID5535', 0, 'khalid', 'Khalid@gmail.com', '08080062692', 'akjhdf', '54561321654', '2025-04-23', 6, 'UPI', 0, '{\"upi_id\":\"aesrdt@ybl\"}', '2025-04-04 20:06:21'),
(5, '0', 2, 'khalid', 'Khalid@gmail.com', '08080062692', 'akjhdf', '95959595959', '2025-05-09', 6, 'UPI', 1, '{\"upi_id\":\"ss\"}', '2025-04-04 20:35:22'),
(6, 'ID5535', 2, 'khalid', 'Khalid@gmail.com', '08080062692', 'akjhdf', '95959595959', '2025-05-09', 6, 'UPI', 1, '{\"upi_id\":\"ss\"}', '2025-04-04 20:35:59'),
(7, 'ID5535', 2, 'faizan', 'fk730961@gmail.com', '09898989898', 'akjhdf', '95959595959', '2025-04-09', 24, 'UPI', 1, '{\"upi_id\":\"wedfv\"}', '2025-04-04 20:36:51'),
(8, 'ID5535', 2, 'faizan', 'fk730961@gmail.com', '09898989898', 'akjhdf', '95959595959', '2025-04-09', 24, 'UPI', 1, '{\"upi_id\":\"wedfv\"}', '2025-04-04 20:36:59'),
(9, 'ID5535', 2, 'faizan', 'fk730961@gmail.com', '09898989898', 'akjhdf', '95959595959', '2025-04-09', 24, 'UPI', 1, '{\"upi_id\":\"wedfv\"}', '2025-04-04 20:39:11');

-- --------------------------------------------------------

--
-- Table structure for table `rental_properties`
--

CREATE TABLE `rental_properties` (
  `property_id` int(11) NOT NULL,
  `apartment_name` varchar(255) NOT NULL,
  `total_floors` int(11) NOT NULL,
  `total_towers` int(11) NOT NULL,
  `flat_number` varchar(50) NOT NULL,
  `square_feet` int(11) NOT NULL,
  `furnishing_type` enum('Fully Furnished','Semi Furnished','Unfurnished') NOT NULL,
  `bhk_type` varchar(50) NOT NULL,
  `year_of_construction` int(11) NOT NULL,
  `no_of_units` int(11) NOT NULL,
  `location_link` varchar(255) NOT NULL,
  `facing` varchar(50) NOT NULL,
  `parking` enum('Yes','No') NOT NULL,
  `house_amenities` text NOT NULL,
  `society_amenities` text NOT NULL,
  `tenant_preference` enum('Boys','Girls','Family') NOT NULL,
  `rent` decimal(10,2) NOT NULL,
  `security_deposit` decimal(10,2) NOT NULL,
  `water_bill` enum('Tenant','Owner') NOT NULL,
  `maintenance` enum('Tenant','Owner') NOT NULL,
  `no_of_attached_bathrooms` int(11) NOT NULL,
  `no_of_common_bathrooms` int(11) NOT NULL,
  `landlord_id` varchar(10) NOT NULL,
  `photos` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` enum('Available','Rented') DEFAULT 'Available',
  `rental` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rental_properties`
--

INSERT INTO `rental_properties` (`property_id`, `apartment_name`, `total_floors`, `total_towers`, `flat_number`, `square_feet`, `furnishing_type`, `bhk_type`, `year_of_construction`, `no_of_units`, `location_link`, `facing`, `parking`, `house_amenities`, `society_amenities`, `tenant_preference`, `rent`, `security_deposit`, `water_bill`, `maintenance`, `no_of_attached_bathrooms`, `no_of_common_bathrooms`, `landlord_id`, `photos`, `created_at`, `updated_at`, `status`, `rental`) VALUES
(1, 'khalid', 34, 34, 's24', 2432, 'Semi Furnished', '2', 1990, 23, 'mumbai', 'front', 'Yes', 'as define', 'as we want', 'Girls', 1.00, 2.00, 'Owner', 'Owner', 2, 4, 'ID5758', 'images/Screenshot 2025-02-18 195553.png', '2025-04-04 15:44:41', '2025-04-04 18:05:09', '', 'ID5535'),
(2, 'bunglaw', 3, 2, 's23', 123120, 'Semi Furnished', '2', 1990, 23, 'mumbai', 'front', 'Yes', 'enjoy u never dispoint', 'everything', 'Boys', 1.00, 2.00, 'Owner', 'Owner', 2, 2, 'ID5758', '../images/Screenshot 2025-02-06 082323.png', '2025-04-04 20:09:46', '2025-04-04 20:39:11', 'Rented', 'ID5535');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `user_id` varchar(10) DEFAULT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `user_id`, `full_name`, `phone`, `email`, `password`, `created_at`) VALUES
(1, 'ID5535', 'khalid', '8080062692', 'khalid@gmail.com', '$2y$10$kn57kiIl0kJGuN0QJXt1NuV7FKlw5TRgLv3fRq6SDFg8uhhvNBM4u', '2025-04-04 10:49:06');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `landlords`
--
ALTER TABLE `landlords`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `unique_id` (`unique_id`);

--
-- Indexes for table `rental_bookings`
--
ALTER TABLE `rental_bookings`
  ADD PRIMARY KEY (`booking_id`);

--
-- Indexes for table `rental_properties`
--
ALTER TABLE `rental_properties`
  ADD PRIMARY KEY (`property_id`),
  ADD KEY `landlord_id` (`landlord_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `landlords`
--
ALTER TABLE `landlords`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `rental_bookings`
--
ALTER TABLE `rental_bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `rental_properties`
--
ALTER TABLE `rental_properties`
  MODIFY `property_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `rental_properties`
--
ALTER TABLE `rental_properties`
  ADD CONSTRAINT `rental_properties_ibfk_1` FOREIGN KEY (`landlord_id`) REFERENCES `landlords` (`unique_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
