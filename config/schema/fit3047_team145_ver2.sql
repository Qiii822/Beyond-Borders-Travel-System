-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Apr 21, 2026 at 06:29 PM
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

--
-- Dumping data for table `airlines`
--

INSERT INTO `airlines` (`id`, `name`, `code`) VALUES
(1, 'Qantas', 'QF'),
(2, 'Jetstar Airways', 'JQ'),
(3, 'Virgin Australia', 'VA'),
(4, 'Bonza', 'AB'),
(5, 'Rex Airlines', 'ZL'),
(6, 'Cobham Aviation Services', 'WP'),
(7, 'American Airlines', 'AA'),
(8, 'Delta Air Lines', 'DL'),
(9, 'United Airlines', 'UA'),
(10, 'Southwest Airlines', 'WN'),
(11, 'Alaska Airlines', 'AS'),
(12, 'JetBlue Airways', 'B6'),
(13, 'Spirit Airlines', 'NK'),
(14, 'Frontier Airlines', 'F9'),
(15, 'Hawaiian Airlines', 'HA'),
(16, 'Sun Country Airlines', 'SY'),
(17, 'Air Canada', 'AC'),
(18, 'WestJet', 'WS'),
(19, 'Aeromexico', 'AM'),
(20, 'LATAM Airlines', 'LA'),
(21, 'Avianca', 'AV'),
(22, 'Copa Airlines', 'CM'),
(23, 'GOL Linhas Aéreas', 'G3'),
(24, 'Azul Brazilian Airlines', 'AD'),
(25, 'British Airways', 'BA'),
(26, 'easyJet', 'U2'),
(27, 'Ryanair', 'FR'),
(28, 'Lufthansa', 'LH'),
(29, 'Air France', 'AF'),
(30, 'KLM Royal Dutch Airlines', 'KL'),
(31, 'Swiss International Air Lines', 'LX'),
(32, 'Austrian Airlines', 'OS'),
(33, 'Brussels Airlines', 'SN'),
(34, 'Iberia', 'IB'),
(35, 'Vueling Airlines', 'VY'),
(36, 'Alitalia / ITA Airways', 'AZ'),
(37, 'Turkish Airlines', 'TK'),
(38, 'Aeroflot', 'SU'),
(39, 'Scandinavian Airlines', 'SK'),
(40, 'Finnair', 'AY'),
(41, 'TAP Air Portugal', 'TP'),
(42, 'Emirates', 'EK'),
(43, 'Etihad Airways', 'EY'),
(44, 'Qatar Airways', 'QR'),
(45, 'Air Arabia', 'G9'),
(46, 'flydubai', 'FZ'),
(47, 'Oman Air', 'WY'),
(48, 'Saudi Arabian Airlines', 'SV'),
(49, 'El Al Israel Airlines', '6H'),
(50, 'Air India', 'AI'),
(51, 'IndiGo', '6E'),
(52, 'SpiceJet', 'SG'),
(53, 'Vistara', 'UK'),
(54, 'Biman Bangladesh Airlines', 'BG'),
(55, 'Air China', 'CA'),
(56, 'China Eastern Airlines', 'MU'),
(57, 'China Southern Airlines', 'CZ'),
(58, 'Hainan Airlines', 'HU'),
(59, 'Cathay Pacific', 'CX'),
(60, 'Eva Air', 'BR'),
(61, 'China Airlines', 'CI'),
(62, 'Korean Air', 'KE'),
(63, 'Asiana Airlines', 'OZ'),
(64, 'Japan Airlines', 'JL'),
(65, 'All Nippon Airways', 'NH'),
(66, 'Thai Airways', 'TG'),
(67, 'AirAsia', 'AK'),
(68, 'Malaysia Airlines', 'MH'),
(69, 'Singapore Airlines', 'SQ'),
(70, 'Garuda Indonesia', 'GA'),
(71, 'Philippine Airlines', 'PR'),
(72, 'Vietnam Airlines', 'VN'),
(73, 'Air New Zealand', 'NZ'),
(74, 'Kenya Airways', 'KQ'),
(75, 'Ethiopian Airlines', 'ET'),
(76, 'South African Airways', 'SA'),
(77, 'EgyptAir', 'MS'),
(78, 'Royal Air Maroc', 'AT');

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

--
-- Dumping data for table `airports`
--

INSERT INTO `airports` (`id`, `name`, `city`, `country_id`, `code`) VALUES
(1, 'Hartsfield-Jackson Atlanta International Airport', 'Atlanta', 185, 'ATL'),
(2, 'Dallas/Fort Worth International Airport', 'Dallas', 185, 'DFW'),
(3, 'Denver International Airport', 'Denver', 185, 'DEN'),
(4, 'O\'Hare International Airport', 'Chicago', 185, 'ORD'),
(5, 'Los Angeles International Airport', 'Los Angeles', 185, 'LAX'),
(6, 'John F. Kennedy International Airport', 'New York', 185, 'JFK'),
(7, 'Harry Reid International Airport', 'Las Vegas', 185, 'LAS'),
(8, 'Orlando International Airport', 'Orlando', 185, 'MCO'),
(9, 'Miami International Airport', 'Miami', 185, 'MIA'),
(10, 'Charlotte Douglas International Airport', 'Charlotte', 185, 'CLT'),
(11, 'Seattle-Tacoma International Airport', 'Seattle', 185, 'SEA'),
(12, 'Phoenix Sky Harbor International Airport', 'Phoenix', 185, 'PHX'),
(13, 'Newark Liberty International Airport', 'Newark', 185, 'EWR'),
(14, 'San Francisco International Airport', 'San Francisco', 185, 'SFO'),
(15, 'George Bush Intercontinental Airport', 'Houston', 185, 'IAH'),
(16, 'Logan International Airport', 'Boston', 185, 'BOS'),
(17, 'Minneapolis-Saint Paul International Airport', 'Minneapolis', 185, 'MSP'),
(18, 'Detroit Metropolitan Wayne County Airport', 'Detroit', 185, 'DTW'),
(19, 'LaGuardia Airport', 'New York', 185, 'LGA'),
(20, 'Baltimore/Washington International Airport', 'Baltimore', 185, 'BWI'),
(21, 'Dulles International Airport', 'Washington D.C.', 185, 'IAD'),
(22, 'Ronald Reagan Washington National Airport', 'Washington D.C.', 185, 'DCA'),
(23, 'Salt Lake City International Airport', 'Salt Lake City', 185, 'SLC'),
(24, 'San Diego International Airport', 'San Diego', 185, 'SAN'),
(25, 'Nashville International Airport', 'Nashville', 185, 'BNA'),
(26, 'Heathrow Airport', 'London', 184, 'LHR'),
(27, 'Gatwick Airport', 'London', 184, 'LGW'),
(28, 'Manchester Airport', 'Manchester', 184, 'MAN'),
(29, 'Charles de Gaulle Airport', 'Paris', 60, 'CDG'),
(30, 'Orly Airport', 'Paris', 60, 'ORY'),
(31, 'Frankfurt Airport', 'Frankfurt', 64, 'FRA'),
(32, 'Munich Airport', 'Munich', 64, 'MUC'),
(33, 'Amsterdam Airport Schiphol', 'Amsterdam', 121, 'AMS'),
(34, 'Madrid Barajas Airport', 'Madrid', 162, 'MAD'),
(35, 'Barcelona El Prat Airport', 'Barcelona', 162, 'BCN'),
(36, 'Rome Fiumicino Airport', 'Rome', 82, 'FCO'),
(37, 'Milan Malpensa Airport', 'Milan', 82, 'MXP'),
(38, 'Zurich Airport', 'Zurich', 167, 'ZRH'),
(39, 'Vienna International Airport', 'Vienna', 10, 'VIE'),
(40, 'Brussels Airport', 'Brussels', 17, 'BRU'),
(41, 'Copenhagen Airport', 'Copenhagen', 46, 'CPH'),
(42, 'Stockholm Arlanda Airport', 'Stockholm', 166, 'ARN'),
(43, 'Oslo Gardermoen Airport', 'Oslo', 128, 'OSL'),
(44, 'Helsinki-Vantaa Airport', 'Helsinki', 59, 'HEL'),
(45, 'Athens International Airport', 'Athens', 66, 'ATH'),
(46, 'Lisbon Humberto Delgado Airport', 'Lisbon', 138, 'LIS'),
(47, 'Warsaw Chopin Airport', 'Warsaw', 137, 'WAW'),
(48, 'Prague Václav Havel Airport', 'Prague', 45, 'PRG'),
(49, 'Budapest Ferenc Liszt International Airport', 'Budapest', 74, 'BUD'),
(50, 'Dubai International Airport', 'Dubai', 183, 'DXB'),
(51, 'Abu Dhabi International Airport', 'Abu Dhabi', 183, 'AUH'),
(52, 'Hamad International Airport', 'Doha', 139, 'DOH'),
(53, 'King Abdulaziz International Airport', 'Jeddah', 149, 'JED'),
(54, 'King Khalid International Airport', 'Riyadh', 149, 'RUH'),
(55, 'Ben Gurion Airport', 'Tel Aviv', 81, 'TLV'),
(56, 'Ataturk / Istanbul Sabiha Gökçen', 'Istanbul', 178, 'IST'),
(57, 'Istanbul Airport', 'Istanbul', 178, 'ISL'),
(58, 'Beirut Rafic Hariri International Airport', 'Beirut', 93, 'BEY'),
(59, 'Indira Gandhi International Airport', 'New Delhi', 76, 'DEL'),
(60, 'Chhatrapati Shivaji Maharaj International Airport', 'Mumbai', 76, 'BOM'),
(61, 'Kempegowda International Airport', 'Bengaluru', 76, 'BLR'),
(62, 'Chennai International Airport', 'Chennai', 76, 'MAA'),
(63, 'Netaji Subhas Chandra Bose International Airport', 'Kolkata', 76, 'CCU'),
(64, 'Hazrat Shahjalal International Airport', 'Dhaka', 14, 'DAC'),
(65, 'Jinnah International Airport', 'Karachi', 130, 'KHI'),
(66, 'Allama Iqbal International Airport', 'Lahore', 130, 'LHE'),
(67, 'Tribhuvan International Airport', 'Kathmandu', 120, 'KTM'),
(68, 'Bandaranaike International Airport', 'Colombo', 163, 'CMB'),
(69, 'Velana International Airport', 'Malé', 103, 'MLE'),
(70, 'Beijing Capital International Airport', 'Beijing', 36, 'PEK'),
(71, 'Beijing Daxing International Airport', 'Beijing', 36, 'PKX'),
(72, 'Shanghai Pudong International Airport', 'Shanghai', 36, 'PVG'),
(73, 'Guangzhou Baiyun International Airport', 'Guangzhou', 36, 'CAN'),
(74, 'Shenzhen Bao\'an International Airport', 'Shenzhen', 36, 'SZX'),
(75, 'Chengdu Tianfu International Airport', 'Chengdu', 36, 'TFU'),
(76, 'Hong Kong International Airport', 'Hong Kong', 36, 'HKG'),
(77, 'Taiwan Taoyuan International Airport', 'Taipei', 169, 'TPE'),
(78, 'Incheon International Airport', 'Seoul', 160, 'ICN'),
(79, 'Gimpo International Airport', 'Seoul', 160, 'GMP'),
(80, 'Narita International Airport', 'Tokyo', 84, 'NRT'),
(81, 'Haneda Airport', 'Tokyo', 84, 'HND'),
(82, 'Kansai International Airport', 'Osaka', 84, 'KIX'),
(83, 'Suvarnabhumi Airport', 'Bangkok', 172, 'BKK'),
(84, 'Don Mueang International Airport', 'Bangkok', 172, 'DMK'),
(85, 'Ninoy Aquino International Airport', 'Manila', 136, 'MNL'),
(86, 'Kuala Lumpur International Airport', 'Kuala Lumpur', 102, 'KUL'),
(87, 'Singapore Changi Airport', 'Singapore', 154, 'SIN'),
(88, 'Soekarno-Hatta International Airport', 'Jakarta', 77, 'CGK'),
(89, 'Tan Son Nhat International Airport', 'Ho Chi Minh City', 190, 'SGN'),
(90, 'Noi Bai International Airport', 'Hanoi', 190, 'HAN'),
(91, 'Sydney Kingsford Smith Airport', 'Sydney', 9, 'SYD'),
(92, 'Melbourne Airport', 'Melbourne', 9, 'MEL'),
(93, 'Brisbane Airport', 'Brisbane', 9, 'BNE'),
(94, 'Perth Airport', 'Perth', 9, 'PER'),
(95, 'Auckland Airport', 'Auckland', 122, 'AKL'),
(96, 'Toronto Pearson International Airport', 'Toronto', 32, 'YYZ'),
(97, 'Vancouver International Airport', 'Vancouver', 32, 'YVR'),
(98, 'Montréal-Trudeau International Airport', 'Montreal', 32, 'YUL'),
(99, 'Mexico City International Airport', 'Mexico City', 109, 'MEX'),
(100, 'São Paulo/Guarulhos International Airport', 'São Paulo', 24, 'GRU');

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

--
-- Dumping data for table `countries`
--

INSERT INTO `countries` (`id`, `iso_code`, `country_name`, `continent`) VALUES
(1, 'AF', 'Afghanistan', 'asia'),
(2, 'AL', 'Albania', 'europe'),
(3, 'DZ', 'Algeria', 'africa'),
(4, 'AD', 'Andorra', 'europe'),
(5, 'AO', 'Angola', 'africa'),
(6, 'AG', 'Antigua and Barbuda', 'north america'),
(7, 'AR', 'Argentina', 'south america'),
(8, 'AM', 'Armenia', 'asia'),
(9, 'AU', 'Australia', 'oceania'),
(10, 'AT', 'Austria', 'europe'),
(11, 'AZ', 'Azerbaijan', 'asia'),
(12, 'BS', 'Bahamas', 'north america'),
(13, 'BH', 'Bahrain', 'asia'),
(14, 'BD', 'Bangladesh', 'asia'),
(15, 'BB', 'Barbados', 'north america'),
(16, 'BY', 'Belarus', 'europe'),
(17, 'BE', 'Belgium', 'europe'),
(18, 'BZ', 'Belize', 'north america'),
(19, 'BJ', 'Benin', 'africa'),
(20, 'BT', 'Bhutan', 'asia'),
(21, 'BO', 'Bolivia', 'south america'),
(22, 'BA', 'Bosnia and Herzegovina', 'europe'),
(23, 'BW', 'Botswana', 'africa'),
(24, 'BR', 'Brazil', 'south america'),
(25, 'BN', 'Brunei', 'asia'),
(26, 'BG', 'Bulgaria', 'europe'),
(27, 'BF', 'Burkina Faso', 'africa'),
(28, 'BI', 'Burundi', 'africa'),
(29, 'CV', 'Cabo Verde', 'africa'),
(30, 'KH', 'Cambodia', 'asia'),
(31, 'CM', 'Cameroon', 'africa'),
(32, 'CA', 'Canada', 'north america'),
(33, 'CF', 'Central African Republic', 'africa'),
(34, 'TD', 'Chad', 'africa'),
(35, 'CL', 'Chile', 'south america'),
(36, 'CN', 'China', 'asia'),
(37, 'CO', 'Colombia', 'south america'),
(38, 'KM', 'Comoros', 'africa'),
(39, 'CG', 'Congo', 'africa'),
(40, 'CD', 'Congo (DRC)', 'africa'),
(41, 'CR', 'Costa Rica', 'north america'),
(42, 'HR', 'Croatia', 'europe'),
(43, 'CU', 'Cuba', 'north america'),
(44, 'CY', 'Cyprus', 'asia'),
(45, 'CZ', 'Czech Republic', 'europe'),
(46, 'DK', 'Denmark', 'europe'),
(47, 'DJ', 'Djibouti', 'africa'),
(48, 'DM', 'Dominica', 'north america'),
(49, 'DO', 'Dominican Republic', 'north america'),
(50, 'EC', 'Ecuador', 'south america'),
(51, 'EG', 'Egypt', 'africa'),
(52, 'SV', 'El Salvador', 'north america'),
(53, 'GQ', 'Equatorial Guinea', 'africa'),
(54, 'ER', 'Eritrea', 'africa'),
(55, 'EE', 'Estonia', 'europe'),
(56, 'SZ', 'Eswatini', 'africa'),
(57, 'ET', 'Ethiopia', 'africa'),
(58, 'FJ', 'Fiji', 'oceania'),
(59, 'FI', 'Finland', 'europe'),
(60, 'FR', 'France', 'europe'),
(61, 'GA', 'Gabon', 'africa'),
(62, 'GM', 'Gambia', 'africa'),
(63, 'GE', 'Georgia', 'asia'),
(64, 'DE', 'Germany', 'europe'),
(65, 'GH', 'Ghana', 'africa'),
(66, 'GR', 'Greece', 'europe'),
(67, 'GD', 'Grenada', 'north america'),
(68, 'GT', 'Guatemala', 'north america'),
(69, 'GN', 'Guinea', 'africa'),
(70, 'GW', 'Guinea-Bissau', 'africa'),
(71, 'GY', 'Guyana', 'south america'),
(72, 'HT', 'Haiti', 'north america'),
(73, 'HN', 'Honduras', 'north america'),
(74, 'HU', 'Hungary', 'europe'),
(75, 'IS', 'Iceland', 'europe'),
(76, 'IN', 'India', 'asia'),
(77, 'ID', 'Indonesia', 'asia'),
(78, 'IR', 'Iran', 'asia'),
(79, 'IQ', 'Iraq', 'asia'),
(80, 'IE', 'Ireland', 'europe'),
(81, 'IL', 'Israel', 'asia'),
(82, 'IT', 'Italy', 'europe'),
(83, 'JM', 'Jamaica', 'north america'),
(84, 'JP', 'Japan', 'asia'),
(85, 'JO', 'Jordan', 'asia'),
(86, 'KZ', 'Kazakhstan', 'asia'),
(87, 'KE', 'Kenya', 'africa'),
(88, 'KI', 'Kiribati', 'oceania'),
(89, 'KW', 'Kuwait', 'asia'),
(90, 'KG', 'Kyrgyzstan', 'asia'),
(91, 'LA', 'Laos', 'asia'),
(92, 'LV', 'Latvia', 'europe'),
(93, 'LB', 'Lebanon', 'asia'),
(94, 'LS', 'Lesotho', 'africa'),
(95, 'LR', 'Liberia', 'africa'),
(96, 'LY', 'Libya', 'africa'),
(97, 'LI', 'Liechtenstein', 'europe'),
(98, 'LT', 'Lithuania', 'europe'),
(99, 'LU', 'Luxembourg', 'europe'),
(100, 'MG', 'Madagascar', 'africa'),
(101, 'MW', 'Malawi', 'africa'),
(102, 'MY', 'Malaysia', 'asia'),
(103, 'MV', 'Maldives', 'asia'),
(104, 'ML', 'Mali', 'africa'),
(105, 'MT', 'Malta', 'europe'),
(106, 'MH', 'Marshall Islands', 'oceania'),
(107, 'MR', 'Mauritania', 'africa'),
(108, 'MU', 'Mauritius', 'africa'),
(109, 'MX', 'Mexico', 'north america'),
(110, 'FM', 'Micronesia', 'oceania'),
(111, 'MD', 'Moldova', 'europe'),
(112, 'MC', 'Monaco', 'europe'),
(113, 'MN', 'Mongolia', 'asia'),
(114, 'ME', 'Montenegro', 'europe'),
(115, 'MA', 'Morocco', 'africa'),
(116, 'MZ', 'Mozambique', 'africa'),
(117, 'MM', 'Myanmar', 'asia'),
(118, 'NA', 'Namibia', 'africa'),
(119, 'NR', 'Nauru', 'oceania'),
(120, 'NP', 'Nepal', 'asia'),
(121, 'NL', 'Netherlands', 'europe'),
(122, 'NZ', 'New Zealand', 'oceania'),
(123, 'NI', 'Nicaragua', 'north america'),
(124, 'NE', 'Niger', 'africa'),
(125, 'NG', 'Nigeria', 'africa'),
(126, 'KP', 'North Korea', 'asia'),
(127, 'MK', 'North Macedonia', 'europe'),
(128, 'NO', 'Norway', 'europe'),
(129, 'OM', 'Oman', 'asia'),
(130, 'PK', 'Pakistan', 'asia'),
(131, 'PW', 'Palau', 'oceania'),
(132, 'PA', 'Panama', 'north america'),
(133, 'PG', 'Papua New Guinea', 'oceania'),
(134, 'PY', 'Paraguay', 'south america'),
(135, 'PE', 'Peru', 'south america'),
(136, 'PH', 'Philippines', 'asia'),
(137, 'PL', 'Poland', 'europe'),
(138, 'PT', 'Portugal', 'europe'),
(139, 'QA', 'Qatar', 'asia'),
(140, 'RO', 'Romania', 'europe'),
(141, 'RU', 'Russia', 'europe'),
(142, 'RW', 'Rwanda', 'africa'),
(143, 'KN', 'Saint Kitts and Nevis', 'north america'),
(144, 'LC', 'Saint Lucia', 'north america'),
(145, 'VC', 'Saint Vincent and the Grenadines', 'north america'),
(146, 'WS', 'Samoa', 'oceania'),
(147, 'SM', 'San Marino', 'europe'),
(148, 'ST', 'Sao Tome and Principe', 'africa'),
(149, 'SA', 'Saudi Arabia', 'asia'),
(150, 'SN', 'Senegal', 'africa'),
(151, 'RS', 'Serbia', 'europe'),
(152, 'SC', 'Seychelles', 'africa'),
(153, 'SL', 'Sierra Leone', 'africa'),
(154, 'SG', 'Singapore', 'asia'),
(155, 'SK', 'Slovakia', 'europe'),
(156, 'SI', 'Slovenia', 'europe'),
(157, 'SB', 'Solomon Islands', 'oceania'),
(158, 'SO', 'Somalia', 'africa'),
(159, 'ZA', 'South Africa', 'africa'),
(160, 'KR', 'South Korea', 'asia'),
(161, 'SS', 'South Sudan', 'africa'),
(162, 'ES', 'Spain', 'europe'),
(163, 'LK', 'Sri Lanka', 'asia'),
(164, 'SD', 'Sudan', 'africa'),
(165, 'SR', 'Suriname', 'south america'),
(166, 'SE', 'Sweden', 'europe'),
(167, 'CH', 'Switzerland', 'europe'),
(168, 'SY', 'Syria', 'asia'),
(169, 'TW', 'Taiwan', 'asia'),
(170, 'TJ', 'Tajikistan', 'asia'),
(171, 'TZ', 'Tanzania', 'africa'),
(172, 'TH', 'Thailand', 'asia'),
(173, 'TL', 'Timor-Leste', 'asia'),
(174, 'TG', 'Togo', 'africa'),
(175, 'TO', 'Tonga', 'oceania'),
(176, 'TT', 'Trinidad and Tobago', 'north america'),
(177, 'TN', 'Tunisia', 'africa'),
(178, 'TR', 'Turkey', 'asia'),
(179, 'TM', 'Turkmenistan', 'asia'),
(180, 'TV', 'Tuvalu', 'oceania'),
(181, 'UG', 'Uganda', 'africa'),
(182, 'UA', 'Ukraine', 'europe'),
(183, 'AE', 'United Arab Emirates', 'asia'),
(184, 'GB', 'United Kingdom', 'europe'),
(185, 'US', 'United States', 'north america'),
(186, 'UY', 'Uruguay', 'south america'),
(187, 'UZ', 'Uzbekistan', 'asia'),
(188, 'VU', 'Vanuatu', 'oceania'),
(189, 'VE', 'Venezuela', 'south america'),
(190, 'VN', 'Vietnam', 'asia'),
(191, 'YE', 'Yemen', 'asia'),
(192, 'ZM', 'Zambia', 'africa'),
(193, 'ZW', 'Zimbabwe', 'africa');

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
  `seat_preference` varchar(50) DEFAULT NULL,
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

--
-- Dumping data for table `flights`
--

INSERT INTO `flights` (`id`, `airline_id`, `departure_airport_id`, `arrival_airport_id`, `departure_time`, `arrival_time`, `price`) VALUES
(1, 1, 91, 92, '2026-04-01 06:00:00', '2026-04-01 07:55:00', 189),
(2, 1, 92, 91, '2026-04-01 08:30:00', '2026-04-01 10:25:00', 195),
(3, 1, 91, 93, '2026-04-01 07:00:00', '2026-04-01 09:55:00', 210),
(4, 1, 93, 91, '2026-04-01 10:30:00', '2026-04-01 13:25:00', 215),
(5, 1, 91, 94, '2026-04-01 09:00:00', '2026-04-01 13:50:00', 320),
(6, 1, 94, 91, '2026-04-01 14:00:00', '2026-04-01 21:45:00', 335),
(7, 1, 92, 93, '2026-04-01 06:30:00', '2026-04-01 08:20:00', 175),
(8, 1, 93, 92, '2026-04-01 09:00:00', '2026-04-01 10:50:00', 180),
(9, 2, 91, 92, '2026-04-01 07:30:00', '2026-04-01 09:25:00', 99),
(10, 2, 92, 91, '2026-04-01 10:00:00', '2026-04-01 11:55:00', 109),
(11, 2, 91, 93, '2026-04-01 08:00:00', '2026-04-01 10:55:00', 119),
(12, 2, 93, 94, '2026-04-01 11:30:00', '2026-04-01 15:20:00', 149),
(13, 3, 91, 92, '2026-04-01 09:00:00', '2026-04-01 10:55:00', 139),
(14, 3, 92, 94, '2026-04-01 07:00:00', '2026-04-01 11:00:00', 289),
(15, 3, 94, 92, '2026-04-01 12:00:00', '2026-04-01 17:55:00', 295),
(16, 3, 93, 91, '2026-04-01 13:00:00', '2026-04-01 15:55:00', 159),
(17, 5, 91, 92, '2026-04-02 06:45:00', '2026-04-02 08:40:00', 129),
(18, 5, 92, 93, '2026-04-02 09:15:00', '2026-04-02 11:05:00', 145),
(19, 6, 91, 94, '2026-04-02 10:00:00', '2026-04-02 14:50:00', 299),
(20, 2, 92, 94, '2026-04-02 08:00:00', '2026-04-02 12:45:00', 179),
(21, 1, 91, 87, '2026-04-01 13:30:00', '2026-04-01 22:00:00', 1250),
(22, 73, 87, 91, '2026-04-02 00:30:00', '2026-04-02 11:15:00', 1320),
(23, 1, 91, 80, '2026-04-01 16:00:00', '2026-04-02 14:30:00', 1650),
(24, 68, 80, 91, '2026-04-03 11:00:00', '2026-04-04 08:00:00', 1720),
(25, 1, 92, 26, '2026-04-01 21:30:00', '2026-04-02 17:00:00', 1890),
(26, 29, 26, 92, '2026-04-05 21:00:00', '2026-04-07 05:30:00', 1950),
(27, 2, 91, 86, '2026-04-02 09:00:00', '2026-04-02 16:30:00', 890),
(28, 72, 86, 91, '2026-04-04 23:30:00', '2026-04-05 10:45:00', 870),
(29, 1, 91, 50, '2026-04-03 22:00:00', '2026-04-04 11:30:00', 1450),
(30, 46, 50, 91, '2026-04-07 03:00:00', '2026-04-07 21:30:00', 1480),
(31, 3, 91, 87, '2026-04-04 11:00:00', '2026-04-04 17:30:00', 990),
(32, 73, 87, 92, '2026-04-05 08:30:00', '2026-04-05 20:15:00', 1010),
(33, 1, 91, 29, '2026-04-05 11:30:00', '2026-04-06 05:00:00', 1750),
(34, 33, 29, 91, '2026-04-10 12:00:00', '2026-04-11 07:30:00', 1820),
(35, 77, 95, 87, '2026-04-01 10:00:00', '2026-04-01 15:00:00', 740),
(36, 77, 95, 91, '2026-04-01 08:00:00', '2026-04-01 10:00:00', 320),
(37, 11, 1, 5, '2026-04-01 06:00:00', '2026-04-01 09:15:00', 299),
(38, 12, 2, 6, '2026-04-01 07:00:00', '2026-04-01 10:30:00', 319),
(39, 13, 15, 14, '2026-04-01 08:00:00', '2026-04-01 11:00:00', 279),
(40, 14, 3, 8, '2026-04-01 09:00:00', '2026-04-01 11:30:00', 189),
(41, 11, 1, 6, '2026-04-01 10:00:00', '2026-04-01 13:15:00', 259),
(42, 12, 5, 4, '2026-04-01 11:00:00', '2026-04-01 16:45:00', 309),
(43, 13, 16, 6, '2026-04-01 07:30:00', '2026-04-01 09:15:00', 229),
(44, 15, 11, 14, '2026-04-01 06:30:00', '2026-04-01 09:00:00', 249),
(45, 16, 6, 9, '2026-04-01 08:00:00', '2026-04-01 11:30:00', 219),
(46, 11, 9, 1, '2026-04-01 13:00:00', '2026-04-01 15:00:00', 199),
(47, 12, 18, 1, '2026-04-01 06:00:00', '2026-04-01 08:00:00', 179),
(48, 13, 4, 15, '2026-04-01 09:30:00', '2026-04-01 13:00:00', 289),
(49, 14, 12, 8, '2026-04-01 10:00:00', '2026-04-01 11:45:00', 149),
(50, 11, 23, 5, '2026-04-01 07:00:00', '2026-04-01 09:30:00', 219),
(51, 21, 96, 97, '2026-04-01 07:00:00', '2026-04-01 09:30:00', 289),
(52, 22, 97, 96, '2026-04-01 10:00:00', '2026-04-01 17:30:00', 299),
(53, 21, 96, 98, '2026-04-01 08:00:00', '2026-04-01 09:15:00', 199),
(54, 23, 99, 97, '2026-04-02 07:00:00', '2026-04-02 10:30:00', 349),
(55, 11, 6, 26, '2026-04-01 19:00:00', '2026-04-02 07:00:00', 780),
(56, 29, 26, 6, '2026-04-02 10:00:00', '2026-04-02 13:00:00', 820),
(57, 13, 21, 31, '2026-04-01 18:30:00', '2026-04-02 08:00:00', 750),
(58, 32, 31, 13, '2026-04-03 11:00:00', '2026-04-03 14:30:00', 795),
(59, 33, 29, 6, '2026-04-02 11:30:00', '2026-04-02 14:00:00', 760),
(60, 12, 1, 29, '2026-04-02 17:00:00', '2026-04-03 07:30:00', 810),
(61, 34, 33, 16, '2026-04-01 14:00:00', '2026-04-01 16:00:00', 730),
(62, 11, 5, 29, '2026-04-01 16:00:00', '2026-04-02 11:30:00', 870),
(63, 29, 26, 14, '2026-04-02 11:30:00', '2026-04-02 14:15:00', 850),
(64, 38, 34, 9, '2026-04-03 14:00:00', '2026-04-03 17:30:00', 710),
(65, 31, 26, 33, '2026-04-01 06:30:00', '2026-04-01 09:00:00', 89),
(66, 30, 29, 26, '2026-04-01 07:00:00', '2026-04-01 07:15:00', 75),
(67, 32, 31, 29, '2026-04-01 08:00:00', '2026-04-01 09:45:00', 120),
(68, 33, 29, 31, '2026-04-01 10:00:00', '2026-04-01 11:50:00', 115),
(69, 34, 33, 26, '2026-04-01 07:30:00', '2026-04-01 07:45:00', 99),
(70, 32, 31, 36, '2026-04-01 09:00:00', '2026-04-01 10:45:00', 130),
(71, 40, 36, 31, '2026-04-01 11:30:00', '2026-04-01 13:20:00', 125),
(72, 35, 38, 29, '2026-04-01 06:00:00', '2026-04-01 08:10:00', 110),
(73, 30, 26, 34, '2026-04-01 07:00:00', '2026-04-01 09:30:00', 95),
(74, 38, 34, 29, '2026-04-01 10:00:00', '2026-04-01 12:20:00', 119),
(75, 36, 39, 31, '2026-04-01 08:30:00', '2026-04-01 10:15:00', 109),
(76, 41, 45, 31, '2026-04-01 06:00:00', '2026-04-01 09:30:00', 149),
(77, 44, 44, 31, '2026-04-01 07:00:00', '2026-04-01 09:45:00', 130),
(78, 43, 42, 31, '2026-04-01 08:00:00', '2026-04-01 10:30:00', 119),
(79, 31, 29, 34, '2026-04-01 09:00:00', '2026-04-01 11:20:00', 85),
(80, 30, 29, 36, '2026-04-01 11:00:00', '2026-04-01 13:00:00', 92),
(81, 45, 46, 26, '2026-04-02 07:30:00', '2026-04-02 09:00:00', 105),
(82, 37, 40, 31, '2026-04-02 08:00:00', '2026-04-02 09:45:00', 99),
(83, 42, 47, 31, '2026-04-02 06:00:00', '2026-04-02 08:30:00', 115),
(84, 47, 48, 31, '2026-04-02 07:00:00', '2026-04-02 09:00:00', 109),
(85, 46, 50, 26, '2026-04-01 08:00:00', '2026-04-01 12:30:00', 650),
(86, 47, 51, 6, '2026-04-01 09:00:00', '2026-04-01 15:00:00', 720),
(87, 48, 52, 31, '2026-04-01 07:00:00', '2026-04-01 11:30:00', 610),
(88, 46, 50, 59, '2026-04-01 03:00:00', '2026-04-01 07:30:00', 480),
(89, 48, 52, 60, '2026-04-01 22:00:00', '2026-04-02 03:30:00', 510),
(90, 46, 50, 87, '2026-04-01 04:00:00', '2026-04-01 12:00:00', 540),
(91, 47, 51, 80, '2026-04-01 22:30:00', '2026-04-02 14:00:00', 890),
(92, 48, 52, 50, '2026-04-01 06:00:00', '2026-04-01 07:30:00', 220),
(93, 50, 50, 52, '2026-04-01 09:00:00', '2026-04-01 10:00:00', 195),
(94, 46, 50, 29, '2026-04-01 14:00:00', '2026-04-01 18:30:00', 620),
(95, 48, 52, 91, '2026-04-02 22:00:00', '2026-04-03 17:00:00', 1390),
(96, 41, 56, 50, '2026-04-01 06:30:00', '2026-04-01 09:30:00', 390),
(97, 41, 56, 6, '2026-04-01 10:00:00', '2026-04-01 16:00:00', 680),
(98, 48, 55, 52, '2026-04-01 07:00:00', '2026-04-01 09:30:00', 350),
(99, 59, 70, 71, '2026-04-01 07:00:00', '2026-04-01 09:30:00', 210),
(100, 60, 72, 70, '2026-04-01 08:00:00', '2026-04-01 10:15:00', 195),
(101, 61, 73, 72, '2026-04-01 09:00:00', '2026-04-01 11:00:00', 180),
(102, 59, 70, 76, '2026-04-01 10:00:00', '2026-04-01 15:30:00', 520),
(103, 62, 78, 70, '2026-04-01 08:30:00', '2026-04-01 11:30:00', 430),
(104, 63, 79, 80, '2026-04-01 09:00:00', '2026-04-01 10:15:00', 210),
(105, 64, 80, 81, '2026-04-01 10:00:00', '2026-04-01 12:30:00', 260),
(106, 65, 81, 78, '2026-04-01 11:00:00', '2026-04-01 13:30:00', 290),
(107, 66, 83, 87, '2026-04-01 07:30:00', '2026-04-01 10:30:00', 310),
(108, 67, 86, 83, '2026-04-01 09:00:00', '2026-04-01 10:15:00', 175),
(109, 73, 87, 86, '2026-04-01 06:00:00', '2026-04-01 07:10:00', 160),
(110, 74, 88, 87, '2026-04-01 08:00:00', '2026-04-01 11:30:00', 280),
(111, 71, 85, 87, '2026-04-01 10:00:00', '2026-04-01 13:30:00', 300),
(112, 72, 89, 87, '2026-04-01 07:00:00', '2026-04-01 09:30:00', 245),
(113, 62, 78, 80, '2026-04-01 08:00:00', '2026-04-01 10:30:00', 350),
(114, 63, 80, 78, '2026-04-01 11:30:00', '2026-04-01 14:00:00', 345),
(115, 73, 87, 83, '2026-04-01 13:00:00', '2026-04-01 15:30:00', 295),
(116, 59, 70, 80, '2026-04-01 14:00:00', '2026-04-01 17:30:00', 490),
(117, 54, 64, 59, '2026-04-01 07:00:00', '2026-04-01 09:30:00', 185),
(118, 55, 59, 60, '2026-04-01 08:00:00', '2026-04-01 10:00:00', 120),
(119, 56, 60, 59, '2026-04-01 11:00:00', '2026-04-01 13:00:00', 115),
(120, 65, 81, 72, '2026-04-01 09:00:00', '2026-04-01 13:00:00', 420),
(121, 78, 77, 74, '2026-04-01 08:00:00', '2026-04-01 16:00:00', 890),
(122, 79, 74, 77, '2026-04-02 09:00:00', '2026-04-02 17:30:00', 750),
(123, 80, 74, 51, '2026-04-01 20:00:00', '2026-04-02 07:00:00', 1100),
(124, 81, 51, 31, '2026-04-01 10:00:00', '2026-04-01 13:30:00', 580),
(125, 79, 74, 31, '2026-04-01 20:30:00', '2026-04-02 06:00:00', 940),
(126, 78, 77, 50, '2026-04-02 22:00:00', '2026-04-03 04:30:00', 680),
(127, 46, 50, 74, '2026-04-01 10:00:00', '2026-04-01 15:30:00', 710),
(128, 24, 100, 6, '2026-04-01 21:00:00', '2026-04-02 11:00:00', 980),
(129, 24, 100, 29, '2026-04-01 20:00:00', '2026-04-02 11:30:00', 1050),
(130, 27, 100, 6, '2026-04-02 22:30:00', '2026-04-03 11:00:00', 870),
(131, 25, 100, 5, '2026-04-01 23:00:00', '2026-04-02 09:30:00', 920),
(132, 22, 99, 21, '2026-04-01 06:00:00', '2026-04-01 10:00:00', 380),
(133, 23, 99, 6, '2026-04-01 08:00:00', '2026-04-01 14:30:00', 420),
(134, 26, 99, 96, '2026-04-01 09:00:00', '2026-04-01 14:30:00', 350),
(135, 27, 100, 100, '2026-04-01 06:00:00', '2026-04-01 07:30:00', 120),
(136, 28, 100, 5, '2026-04-02 23:30:00', '2026-04-03 09:30:00', 895),
(137, 1, 91, 6, '2026-04-01 11:00:00', '2026-04-02 06:30:00', 1580),
(138, 11, 5, 81, '2026-04-01 13:00:00', '2026-04-02 08:30:00', 1350),
(139, 65, 81, 5, '2026-04-02 11:00:00', '2026-04-02 06:00:00', 1320),
(140, 62, 78, 5, '2026-04-01 10:00:00', '2026-04-01 07:30:00', 1250),
(141, 12, 14, 81, '2026-04-01 12:00:00', '2026-04-02 14:30:00', 1400),
(142, 59, 70, 5, '2026-04-01 14:00:00', '2026-04-01 11:30:00', 1150),
(143, 73, 87, 5, '2026-04-01 23:30:00', '2026-04-02 07:30:00', 1280),
(144, 64, 80, 5, '2026-04-01 17:00:00', '2026-04-01 12:30:00', 1310),
(145, 63, 76, 5, '2026-04-02 00:00:00', '2026-04-02 07:30:00', 1200),
(146, 46, 50, 91, '2026-04-02 03:00:00', '2026-04-02 21:30:00', 1480),
(147, 73, 87, 26, '2026-04-01 23:30:00', '2026-04-02 05:30:00', 870),
(148, 29, 26, 87, '2026-04-01 21:30:00', '2026-04-02 17:00:00', 890),
(149, 46, 50, 59, '2026-04-03 02:00:00', '2026-04-03 06:30:00', 460),
(150, 48, 52, 87, '2026-04-03 03:00:00', '2026-04-03 12:30:00', 590),
(151, 32, 31, 59, '2026-04-01 21:00:00', '2026-04-02 08:30:00', 730),
(152, 29, 26, 60, '2026-04-01 21:00:00', '2026-04-02 09:30:00', 760),
(153, 33, 29, 59, '2026-04-02 22:00:00', '2026-04-03 09:00:00', 745),
(154, 34, 33, 86, '2026-04-01 22:00:00', '2026-04-02 15:30:00', 810),
(155, 73, 87, 59, '2026-04-01 01:30:00', '2026-04-01 04:00:00', 390),
(156, 59, 70, 59, '2026-04-01 08:00:00', '2026-04-01 12:00:00', 450),
(157, 62, 78, 59, '2026-04-01 16:00:00', '2026-04-01 19:30:00', 420),
(158, 41, 56, 59, '2026-04-02 03:00:00', '2026-04-02 07:30:00', 480),
(159, 41, 56, 86, '2026-04-01 04:00:00', '2026-04-01 13:30:00', 560),
(160, 41, 56, 83, '2026-04-01 06:00:00', '2026-04-01 14:30:00', 540),
(161, 32, 31, 80, '2026-04-02 21:30:00', '2026-04-03 16:00:00', 950),
(162, 33, 29, 80, '2026-04-01 13:00:00', '2026-04-02 09:00:00', 970),
(163, 11, 1, 50, '2026-04-01 21:00:00', '2026-04-02 17:30:00', 1100),
(164, 12, 6, 50, '2026-04-01 22:00:00', '2026-04-02 18:00:00', 1150),
(165, 13, 15, 52, '2026-04-01 22:30:00', '2026-04-02 19:30:00', 1090),
(166, 46, 50, 26, '2026-04-02 08:30:00', '2026-04-02 13:00:00', 640),
(167, 47, 51, 29, '2026-04-02 07:30:00', '2026-04-02 12:00:00', 630),
(168, 48, 52, 26, '2026-04-02 06:30:00', '2026-04-02 11:00:00', 615),
(169, 41, 56, 26, '2026-04-02 07:30:00', '2026-04-02 10:00:00', 399),
(170, 41, 56, 29, '2026-04-02 09:00:00', '2026-04-02 11:30:00', 389),
(171, 1, 91, 80, '2026-04-05 22:30:00', '2026-04-06 07:00:00', 1590),
(172, 1, 92, 87, '2026-04-05 15:00:00', '2026-04-05 21:30:00', 1020),
(173, 3, 91, 50, '2026-04-05 22:00:00', '2026-04-06 11:00:00', 1390),
(174, 2, 91, 83, '2026-04-05 10:00:00', '2026-04-05 16:30:00', 795),
(175, 3, 92, 86, '2026-04-05 09:00:00', '2026-04-05 14:30:00', 810),
(176, 77, 95, 87, '2026-04-05 10:30:00', '2026-04-05 15:30:00', 720),
(177, 77, 95, 83, '2026-04-06 09:00:00', '2026-04-06 15:00:00', 690),
(178, 73, 87, 91, '2026-04-06 00:30:00', '2026-04-06 11:15:00', 1250),
(179, 72, 86, 92, '2026-04-06 23:00:00', '2026-04-07 10:15:00', 850),
(180, 68, 83, 92, '2026-04-06 22:00:00', '2026-04-07 09:15:00', 870),
(181, 29, 26, 91, '2026-04-06 21:00:00', '2026-04-08 05:30:00', 1920),
(182, 32, 31, 91, '2026-04-06 22:00:00', '2026-04-08 06:30:00', 1870),
(183, 33, 29, 92, '2026-04-07 11:30:00', '2026-04-09 07:00:00', 1810),
(184, 11, 5, 91, '2026-04-07 23:00:00', '2026-04-09 09:00:00', 1720),
(185, 12, 5, 92, '2026-04-07 22:30:00', '2026-04-09 08:45:00', 1740),
(186, 46, 50, 92, '2026-04-08 03:00:00', '2026-04-08 22:00:00', 1460),
(187, 48, 52, 92, '2026-04-08 22:00:00', '2026-04-09 17:00:00', 1420),
(188, 66, 83, 26, '2026-04-01 23:00:00', '2026-04-02 05:30:00', 830),
(189, 55, 59, 26, '2026-04-02 02:30:00', '2026-04-02 07:00:00', 680),
(190, 55, 60, 31, '2026-04-02 03:00:00', '2026-04-02 08:00:00', 710),
(191, 56, 59, 29, '2026-04-02 02:00:00', '2026-04-02 07:30:00', 690),
(192, 62, 78, 26, '2026-04-01 21:00:00', '2026-04-02 03:30:00', 860),
(193, 64, 80, 26, '2026-04-01 11:00:00', '2026-04-01 15:30:00', 880),
(194, 62, 78, 31, '2026-04-02 13:00:00', '2026-04-02 17:30:00', 840),
(195, 63, 78, 50, '2026-04-02 22:30:00', '2026-04-03 01:00:00', 580),
(196, 1, 91, 95, '2026-04-03 07:30:00', '2026-04-03 12:30:00', 390),
(197, 77, 95, 91, '2026-04-03 13:30:00', '2026-04-03 15:30:00', 380),
(198, 1, 92, 95, '2026-04-03 09:00:00', '2026-04-03 15:00:00', 410),
(199, 77, 95, 92, '2026-04-03 16:00:00', '2026-04-03 18:00:00', 395),
(200, 3, 91, 95, '2026-04-04 08:00:00', '2026-04-04 13:00:00', 375);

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
(1, 1, 'Test', 'User', 'testuser123@gmail.com', '1234567890', 'pending', '2026-04-14 15:34:42', '2026-04-21 14:41:04', '2026-04-21 16:20:20'),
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
(1, 'John', 'Doe', '1996-10-17', 'male', 'testuser123@gmail.com', '1234567890', '$2y$12$ukyRygyh3qdMx8N9Rk.Ke.n/ZT3BEfsH6m3QhND5u4geZWjnAFVmC', '2026-04-09 06:16:07', 'customer', NULL, NULL, '69e7169d3bc9b_download (1).jpeg', '2026-04-21 16:59:23'),
(2, 'admin', 'user', '1998-06-26', 'prefer not to say', 'admin@example.com', '1234567890', '$2y$12$aPC1zgtQ72XhWRc3eXoWJuer0PmrmIfTgD9Ut3cVOkUGQPY6SSoBO', '2026-04-14 05:50:48', 'admin', NULL, NULL, NULL, '2026-04-14 05:50:48'),
(3, '2tset', 'two', NULL, NULL, 'test2@example.com', NULL, '$2y$12$H1wG5kknnxEZZTjy4adK0ewLeaDtE3KyyV22ELOrJ/MtSxK/0CjHi', '2026-04-21 14:59:14', 'customer', NULL, NULL, NULL, '2026-04-21 14:59:14'),
(4, '3test', '3', NULL, '', 'test3@example.com', '1234567890', '$2y$12$T0Jn9gu9Ix8p85owxa3a3exbnIOwhNn9WkWmoBdzAW73Z0Mby8WeW', '2026-04-21 15:00:01', 'customer', NULL, NULL, NULL, '2026-04-21 15:00:01'),
(5, '4test', '4', NULL, '', 'test4@example.com', '1234567890', '$2y$12$wfTgjUzb7IqrkSN5gHWipe9Z7Vy3SGrurChzTbNL0AraG1rGQi8Xi', '2026-04-21 15:26:44', 'customer', NULL, NULL, NULL, '2026-04-21 15:26:44'),
(6, 'test5', '5', NULL, '', 'test5@example.com', '1234567890', '$2y$12$AODEJWbEGGAEp88mV5wGxeUNoZnbmnKNdsA8vPdcF.QGNguxXINxq', '2026-04-21 15:28:05', 'customer', NULL, NULL, NULL, '2026-04-21 15:28:05'),
(7, '5', 'test', '2026-04-24', '', 'ttttt5@5.com', '1234567890', '$2y$12$nouSuijcXqqvAxTMLy4mFuJJ1hOKlhbOHw5p4VdxOGdJwqQ8HV0I2', '2026-04-21 15:34:14', 'customer', NULL, NULL, NULL, '2026-04-21 15:34:14'),
(8, 'afeda', 'fa', '2026-04-17', 'prefer not to say', 'fcedf@jfnk.com', '1234567890', '$2y$12$PxLTwkFDqOGK6KNPlHPG9.YApYgrpPPhCZbX5m4CjMeTbB8meKjde', '2026-04-21 15:40:59', 'customer', NULL, NULL, NULL, '2026-04-21 15:40:59'),
(9, 'cat', '1', '2026-04-30', 'prefer not to say', 'cat@1.com', '1234567890', '$2y$12$BMycWoHWJmEPoBbVBWFzVO.zyZKk2b74gH3u0JSLMHQqlO0zWT6by', '2026-04-21 15:54:43', 'customer', NULL, NULL, NULL, '2026-04-21 15:54:43'),
(10, 'cat2', '2', '2026-04-24', 'prefer not to say', 'cat2@2.com', '1234567890', '$2y$12$nJM5hFmwQdJXXdl0JA9ux.TNKR4s0rn6xsfvgUhoJ35kQOgx9P07u', '2026-04-21 15:56:44', 'customer', NULL, NULL, '69e7145980734_download.jpeg', '2026-04-21 15:56:44'),
(12, 't', 't', NULL, NULL, 't@t.com', NULL, '$2y$12$MH.TTzkh5tfte.Jtz0emiu34BAp5k/9YrGH9W8iBRmoXrt6FMb8ce', '2026-04-21 17:00:58', 'customer', NULL, NULL, NULL, '2026-04-21 17:00:58');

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT for table `airports`
--
ALTER TABLE `airports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `countries`
--
ALTER TABLE `countries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=194;

--
-- AUTO_INCREMENT for table `enquiry_guests`
--
ALTER TABLE `enquiry_guests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `flights`
--
ALTER TABLE `flights`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=201;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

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
