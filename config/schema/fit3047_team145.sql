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
-- Table structure for table `airlines`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `airlines`;
CREATE TABLE IF NOT EXISTS `airlines` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` char(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `airports`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `airports`;
CREATE TABLE IF NOT EXISTS `airports` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `country_id` int(11) NOT NULL,
  `code` char(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `countries`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `countries`;
CREATE TABLE IF NOT EXISTS `countries` (
  `id` int(11) NOT NULL,
  `iso_code` char(2) NOT NULL,
  `country_name` varchar(100) NOT NULL,
  `continent` enum('africa','asia','europe','north america','oceania','south america','antarctica') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `enquiries`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `enquiries`;
CREATE TABLE IF NOT EXISTS `enquiries` (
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
-- Table structure for table `users`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('male','female','prefer not to say') NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone_number` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `roles` enum('customer','admin') NOT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `nonce` varchar(255) DEFAULT NULL,
  `nonce_expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `flights`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `flights`;
CREATE TABLE IF NOT EXISTS `flights` (
  `id` int(11) NOT NULL,
  `airline_id` int(11) NOT NULL,
  `departure_airport_id` int(11) NOT NULL,
  `arrival_airport_id` int(11) NOT NULL,
  `departure_time` datetime NOT NULL,
  `arrival_time` datetime NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `flight_booking_flights`
-- Snapshotted flight data attached to a flight_booking
-- --------------------------------------------------------

DROP TABLE IF EXISTS `flight_enquiry_flights`;
DROP TABLE IF EXISTS `flight_booking_flights`;
CREATE TABLE IF NOT EXISTS `flight_booking_flights` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `outbound_flight_id` int(11),
  `return_flight_id` int(11),
  `outbound_airline_name` varchar(255),
  `outbound_departure_airport` char(3),
  `outbound_arrival_airport` char(3),
  `outbound_departure_time` datetime,
  `outbound_arrival_time` datetime,
  `outbound_price` decimal(10,2),
  `return_airline_name` varchar(255),
  `return_departure_airport` char(3),
  `return_arrival_airport` char(3),
  `return_departure_time` datetime,
  `return_arrival_time` datetime,
  `return_price` decimal(10,2),
  `created` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `hotels`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `hotels`;
CREATE TABLE IF NOT EXISTS `hotels` (
  `id` int(11) NOT NULL,
  `country_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `star_rating` tinyint(1) DEFAULT NULL,
  `price_per_night` decimal(10,2) NOT NULL,
  `created` datetime DEFAULT current_timestamp(),
  `modified` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `items`
-- Additional items that can be added to packages
-- --------------------------------------------------------

DROP TABLE IF EXISTS `items`;
CREATE TABLE IF NOT EXISTS `items` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text,
  `price` decimal(10,2) NOT NULL,
  `category` enum('transfer','insurance','tour','accommodation','other') NOT NULL,
  `created` datetime DEFAULT current_timestamp(),
  `modified` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `items`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `packages`;
CREATE TABLE IF NOT EXISTS `packages` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text,
  `base_price` decimal(10,2) NOT NULL,
  `created` datetime DEFAULT current_timestamp(),
  `modified` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `package_flights`
-- Bridging table to add flights to packages
-- --------------------------------------------------------

DROP TABLE IF EXISTS `package_flights`;
CREATE TABLE IF NOT EXISTS `package_flights` (
  `id` int(11) NOT NULL,
  `package_id` int(11) NOT NULL,
  `flight_id` int(11) NOT NULL,
  `created` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `package_hotels`
-- Bridging table to add hotels to packages
-- --------------------------------------------------------

DROP TABLE IF EXISTS `package_hotels`;
CREATE TABLE IF NOT EXISTS `package_hotels` (
  `id` int(11) NOT NULL,
  `package_id` int(11) NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `nights` int(11) NOT NULL,
  `created` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `package_items`
-- Bridging table to add items to packages
-- --------------------------------------------------------

DROP TABLE IF EXISTS `package_items`;
CREATE TABLE IF NOT EXISTS `package_items` (
  `id` int(11) NOT NULL,
  `package_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `bookings`
-- Parent record for all bookings (flight-only, hotel-only, or combined)
-- --------------------------------------------------------

DROP TABLE IF EXISTS `bookings`;
CREATE TABLE IF NOT EXISTS `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(254) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `status` enum('unpaid','paid') NOT NULL DEFAULT 'unpaid',
  `special_requests` text DEFAULT NULL,
  `date` datetime NOT NULL,
  `created` datetime DEFAULT current_timestamp(),
  `modified` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `flight_bookings`
-- Flight-specific details, child of bookings
-- --------------------------------------------------------

DROP TABLE IF EXISTS `flight_enquiries`;
DROP TABLE IF EXISTS `flight_bookings`;
CREATE TABLE IF NOT EXISTS `flight_bookings` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `cabin_type` varchar(50) NOT NULL,
  `trip_type` enum('one-way','return') NOT NULL DEFAULT 'return',
  `number_of_passengers` int(11) NOT NULL DEFAULT 1,
  `created` datetime DEFAULT current_timestamp(),
  `modified` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `booking_passengers`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `enquiry_guests`;
DROP TABLE IF EXISTS `enquiry_passengers`;
DROP TABLE IF EXISTS `booking_passengers`;
CREATE TABLE IF NOT EXISTS `booking_passengers` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `date_of_birth` date NOT NULL,
  `gender` enum('male','female','prefer not to say') NOT NULL,
  `created` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `hotel_bookings`
-- Hotel-specific details, child of bookings
-- --------------------------------------------------------

DROP TABLE IF EXISTS `hotel_bookings`;
CREATE TABLE IF NOT EXISTS `hotel_bookings` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `check_in_date` date NOT NULL,
  `check_out_date` date NOT NULL,
  `room_type` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `created` datetime DEFAULT current_timestamp(),
  `modified` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `package_bookings`
-- Package-specific details, child of bookings
-- --------------------------------------------------------

DROP TABLE IF EXISTS `package_bookings`;
CREATE TABLE IF NOT EXISTS `package_bookings` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `package_id` int(11) NOT NULL,
  `check_in_date` date NOT NULL,
  `check_out_date` date NOT NULL,
  `number_of_passengers` int(11) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL,
  `created` datetime DEFAULT current_timestamp(),
  `modified` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- CakePHP Tables
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `content_blocks` (
  `id` int(11) NOT NULL,
  `parent` varchar(128) NOT NULL,
  `slug` varchar(128) NOT NULL,
  `label` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `type` varchar(32) NOT NULL,
  `value` text DEFAULT NULL,
  `previous_value` text DEFAULT NULL,
  `modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `content_blocks`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `content_blocks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

CREATE TABLE IF NOT EXISTS `content_blocks_phinxlog` (
  `version` bigint(20) NOT NULL,
  `migration_name` varchar(100) DEFAULT NULL,
  `start_time` timestamp NULL DEFAULT NULL,
  `end_time` timestamp NULL DEFAULT NULL,
  `breakpoint` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `content_blocks_phinxlog`
  ADD PRIMARY KEY (`version`);

ALTER TABLE `content_blocks_phinxlog`
  ADD PRIMARY KEY (`version`);
-- --------------------------------------------------------
-- Indexes
-- --------------------------------------------------------

ALTER TABLE `airlines`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `airports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `country_id` (`country_id`);

ALTER TABLE `countries`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `enquiries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

ALTER TABLE `booking_passengers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`);

ALTER TABLE `flight_bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`);

ALTER TABLE `flight_booking_flights`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `outbound_flight_id` (`outbound_flight_id`),
  ADD KEY `return_flight_id` (`return_flight_id`);

ALTER TABLE `hotels`
  ADD PRIMARY KEY (`id`),
  ADD KEY `country_id` (`country_id`);

ALTER TABLE `hotel_bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `hotel_id` (`hotel_id`);

ALTER TABLE `flights`
  ADD PRIMARY KEY (`id`),
  ADD KEY `airline_id` (`airline_id`),
  ADD KEY `departure_airport_id` (`departure_airport_id`),
  ADD KEY `arrival_airport_id` (`arrival_airport_id`);

ALTER TABLE `items`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `packages`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `package_flights`
  ADD PRIMARY KEY (`id`),
  ADD KEY `package_id` (`package_id`),
  ADD KEY `flight_id` (`flight_id`);

ALTER TABLE `package_hotels`
  ADD PRIMARY KEY (`id`),
  ADD KEY `package_id` (`package_id`),
  ADD KEY `hotel_id` (`hotel_id`);

ALTER TABLE `package_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `package_id` (`package_id`),
  ADD KEY `item_id` (`item_id`);

ALTER TABLE `package_bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `package_id` (`package_id`);

-- --------------------------------------------------------
-- AUTO_INCREMENT
-- --------------------------------------------------------
ALTER TABLE `airlines`               MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `airports`               MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `countries`              MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `enquiries`              MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `users`                  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `bookings`               MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `booking_passengers`     MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `flight_bookings`        MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `flight_booking_flights` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `flights`                MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `hotels`                 MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `hotel_bookings`         MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `items`                  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `packages`               MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `package_flights`        MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `package_hotels`         MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `package_items`          MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `package_bookings`       MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

-- --------------------------------------------------------
-- Foreign key constraints
-- --------------------------------------------------------

ALTER TABLE `airports`
  ADD CONSTRAINT `fk_airports_countries` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`);

ALTER TABLE `enquiries`
  ADD CONSTRAINT `fk_enquiries_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

ALTER TABLE `bookings`
  ADD CONSTRAINT `fk_bookings_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

ALTER TABLE `booking_passengers`
  ADD CONSTRAINT `fk_booking_passengers_bookings` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE;

ALTER TABLE `flight_bookings`
  ADD CONSTRAINT `fk_flight_bookings_bookings` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE;

ALTER TABLE `flight_booking_flights`
  ADD CONSTRAINT `fk_flight_booking_flights_flight_bookings` FOREIGN KEY (`booking_id`) REFERENCES `flight_bookings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_flight_booking_flights_outbound` FOREIGN KEY (`outbound_flight_id`) REFERENCES `flights` (`id`),
  ADD CONSTRAINT `fk_flight_booking_flights_return` FOREIGN KEY (`return_flight_id`) REFERENCES `flights` (`id`);

ALTER TABLE `flights`
  ADD CONSTRAINT `fk_flights_airline` FOREIGN KEY (`airline_id`) REFERENCES `airlines` (`id`),
  ADD CONSTRAINT `fk_flights_arrival_airport` FOREIGN KEY (`arrival_airport_id`) REFERENCES `airports` (`id`),
  ADD CONSTRAINT `fk_flights_departure_airport` FOREIGN KEY (`departure_airport_id`) REFERENCES `airports` (`id`);

ALTER TABLE `hotels`
  ADD CONSTRAINT `fk_hotels_countries` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`);

ALTER TABLE `hotel_bookings`
  ADD CONSTRAINT `fk_hotel_bookings_bookings` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_hotel_bookings_hotels` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`);

ALTER TABLE `package_flights`
  ADD CONSTRAINT `fk_packages_package_flights.package_id` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_flights_package_flights.flight_id` FOREIGN KEY (`flight_id`) REFERENCES `flights` (`id`);

ALTER TABLE `package_hotels`
  ADD CONSTRAINT `fk_packages_package_hotels.package_id` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_hotels_package_hotels.hotel_id` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`);

ALTER TABLE `package_items`
  ADD CONSTRAINT `fk_packages_package_items.package_id` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_items_package_items.item_id` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`);

ALTER TABLE `package_bookings`
  ADD CONSTRAINT `fk_bookings_package_bookings.booking_id` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`),
  ADD CONSTRAINT `fk_packages_package_bookings.package_id` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`);

COMMIT;
