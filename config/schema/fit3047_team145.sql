-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Apr 21, 2026 at 08:07 PM
-- Server version: 12.2.2-MariaDB
-- PHP Version: 8.4.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fit3047_team145`
--

-- --------------------------------------------------------

--
-- Table structure for table `airlines`
--

CREATE TABLE `airlines` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` char(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `airports`
--

CREATE TABLE `airports` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `country_id` int(11) NOT NULL,
  `code` char(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `date` datetime NOT NULL,
  `status` enum('not paid','paid','waiting','cancelled','completed') DEFAULT 'waiting',
  `total_price` decimal(10,0) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `countries`
--

CREATE TABLE `countries` (
  `id` int(11) NOT NULL,
  `iso_code` char(2) NOT NULL,
  `country_name` varchar(100) NOT NULL,
  `continent` enum('africa','asia','europe','north america','oceania','south america','antarctica') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `enquiries`
--

CREATE TABLE `enquiries` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','reviewed') NOT NULL DEFAULT 'pending',
  `date` datetime NOT NULL,
  `created` datetime DEFAULT current_timestamp(),
  `modified` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `enquiry_guests`
--

CREATE TABLE `enquiry_guests` (
  `id` int(11) NOT NULL,
  `enquiry_id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `date_of_birth` date NOT NULL,
  `gender` enum('male','female','prefer not to say') NOT NULL,
  `created` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `flights`
--

CREATE TABLE `flights` (
  `id` int(11) NOT NULL,
  `airline_id` int(11) NOT NULL,
  `departure_airport_id` int(11) NOT NULL,
  `arrival_airport_id` int(11) NOT NULL,
  `departure_time` datetime NOT NULL,
  `arrival_time` datetime NOT NULL,
  `price` decimal(10,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `flight_enquiries`
--

CREATE TABLE `flight_enquiries` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `cabin_type` varchar(50) NOT NULL,
  `trip_type` enum('one-way','return') NOT NULL DEFAULT 'return',
  `number_of_passengers` int(11) NOT NULL DEFAULT 1,
  `status` enum('pending','reviewing','booked','rejected') NOT NULL DEFAULT 'pending',
  `special_requests` text DEFAULT NULL,
  `date` datetime NOT NULL,
  `created` datetime DEFAULT current_timestamp(),
  `modified` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `flight_enquiry_flights`
--

CREATE TABLE `flight_enquiry_flights` (
  `id` int(11) NOT NULL,
  `enquiry_id` int(11) NOT NULL,
  `outbound_flight_id` int(11) DEFAULT NULL,
  `return_flight_id` int(11) DEFAULT NULL,
  `outbound_airline_name` varchar(255) DEFAULT NULL,
  `outbound_departure_airport` char(3) DEFAULT NULL,
  `outbound_arrival_airport` char(3) DEFAULT NULL,
  `outbound_departure_time` datetime DEFAULT NULL,
  `outbound_arrival_time` datetime DEFAULT NULL,
  `outbound_price` decimal(10,2) DEFAULT NULL,
  `return_airline_name` varchar(255) DEFAULT NULL,
  `return_departure_airport` char(3) DEFAULT NULL,
  `return_arrival_airport` char(3) DEFAULT NULL,
  `return_departure_time` datetime DEFAULT NULL,
  `return_arrival_time` datetime DEFAULT NULL,
  `return_price` decimal(10,2) DEFAULT NULL,
  `created` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `general_enquiries`
--

CREATE TABLE `general_enquiries` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','reviewed') NOT NULL DEFAULT 'pending',
  `date` datetime NOT NULL,
  `created` datetime DEFAULT current_timestamp(),
  `modified` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `general_enquiries`
--

INSERT INTO `general_enquiries` (`id`, `user_id`, `first_name`, `last_name`, `email`, `message`, `status`, `date`, `created`, `modified`) VALUES
(1, 1, 'Test', 'User', 'testuser123@gmail.com', '1234567890', 'pending', '2026-04-14 15:34:42', '2026-04-21 14:41:04', '2026-04-21 20:00:49'),
(2, 1, 'Test', 'User', 'testuser123@gmail.com', 'dfgfgfvswfujtj', 'pending', '2026-04-14 15:34:57', '2026-04-21 14:41:04', '2026-04-21 14:41:04'),
(3, 1, 'sdf', 'thrt', 'hgwkeh@ksf.com', 'efhwikrhgielrglkrtjnhl', 'pending', '2026-04-21 17:08:22', '2026-04-21 17:08:22', '2026-04-21 17:08:22');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `phone_number` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `roles` enum('customer','admin') NOT NULL,
  `nonce` varchar(255) DEFAULT NULL,
  `nonce_expiry` datetime DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `date_of_birth`, `gender`, `email`, `phone_number`, `password`, `created_at`, `roles`, `nonce`, `nonce_expiry`, `avatar`, `updated_at`) VALUES
(1, 'admin', 'User', '2026-04-03', 'prefer not to say', 'admin@example.com', '1234567890', '$2y$12$TaOA9nG4M5yrPpvEiFNeCOheZnyjK3aatnWm7EwfCCxjNvtO3dI7K', '2026-04-21 20:05:53', 'admin', NULL, NULL, NULL, '2026-04-21 20:05:53');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `airlines`
--
ALTER TABLE `airlines`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `airports`
--
ALTER TABLE `airports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `country_id` (`country_id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `enquiries`
--
ALTER TABLE `enquiries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `enquiry_guests`
--
ALTER TABLE `enquiry_guests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `enquiry_id` (`enquiry_id`);

--
-- Indexes for table `flights`
--
ALTER TABLE `flights`
  ADD PRIMARY KEY (`id`),
  ADD KEY `airline_id` (`airline_id`),
  ADD KEY `departure_airport_id` (`departure_airport_id`),
  ADD KEY `arrival_airport_id` (`arrival_airport_id`);

--
-- Indexes for table `flight_enquiries`
--
ALTER TABLE `flight_enquiries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `flight_enquiry_flights`
--
ALTER TABLE `flight_enquiry_flights`
  ADD PRIMARY KEY (`id`),
  ADD KEY `enquiry_id` (`enquiry_id`),
  ADD KEY `outbound_flight_id` (`outbound_flight_id`),
  ADD KEY `return_flight_id` (`return_flight_id`);

--
-- Indexes for table `general_enquiries`
--
ALTER TABLE `general_enquiries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `airlines`
--
ALTER TABLE `airlines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `airports`
--
ALTER TABLE `airports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `countries`
--
ALTER TABLE `countries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `enquiries`
--
ALTER TABLE `enquiries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `enquiry_guests`
--
ALTER TABLE `enquiry_guests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `flights`
--
ALTER TABLE `flights`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `flight_enquiries`
--
ALTER TABLE `flight_enquiries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `flight_enquiry_flights`
--
ALTER TABLE `flight_enquiry_flights`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `general_enquiries`
--
ALTER TABLE `general_enquiries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `airports`
--
ALTER TABLE `airports`
  ADD CONSTRAINT `fk_airports_countries.country_id` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`);

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `fk_users_bookings.user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `enquiries`
--
ALTER TABLE `enquiries`
  ADD CONSTRAINT `fk_users_enquiries.user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `enquiry_guests`
--
ALTER TABLE `enquiry_guests`
  ADD CONSTRAINT `fk_flight_enquiries_enquiry_guests.enquiry_id` FOREIGN KEY (`enquiry_id`) REFERENCES `flight_enquiries` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `flights`
--
ALTER TABLE `flights`
  ADD CONSTRAINT `fk_flights_airline_id` FOREIGN KEY (`airline_id`) REFERENCES `airlines` (`id`),
  ADD CONSTRAINT `fk_flights_arrival_airport_id` FOREIGN KEY (`arrival_airport_id`) REFERENCES `airports` (`id`),
  ADD CONSTRAINT `fk_flights_departure_airport_id` FOREIGN KEY (`departure_airport_id`) REFERENCES `airports` (`id`);

--
-- Constraints for table `flight_enquiries`
--
ALTER TABLE `flight_enquiries`
  ADD CONSTRAINT `fk_users_flight_enquiries.user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `flight_enquiry_flights`
--
ALTER TABLE `flight_enquiry_flights`
  ADD CONSTRAINT `fk_flight_enquiries_flight_enquiry_flights.enquiry_id` FOREIGN KEY (`enquiry_id`) REFERENCES `flight_enquiries` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_flights_flight_enquiry_flights.outbound_flight_id` FOREIGN KEY (`outbound_flight_id`) REFERENCES `flights` (`id`),
  ADD CONSTRAINT `fk_flights_flight_enquiry_flights.return_flight_id` FOREIGN KEY (`return_flight_id`) REFERENCES `flights` (`id`);

--
-- Constraints for table `general_enquiries`
--
ALTER TABLE `general_enquiries`
  ADD CONSTRAINT `fk_users_general_enquiries.user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
