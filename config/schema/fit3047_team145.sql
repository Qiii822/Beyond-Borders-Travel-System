-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Apr 16, 2026 at 11:49 AM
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

DROP TABLE IF EXISTS `airlines`;
CREATE TABLE IF NOT EXISTS `airlines` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` char(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `airlines`
--

INSERT INTO `airlines` (`id`, `name`, `code`) VALUES
(1,  'Qantas',                      'QF'),
(2,  'Jetstar Airways',             'JQ'),
(3,  'Virgin Australia',            'VA'),
(4,  'Bonza',                       'AB'),
(5,  'Rex Airlines',                'ZL'),
(6,  'Cobham Aviation Services',    'WP'),
(7,  'American Airlines',           'AA'),
(8,  'Delta Air Lines',             'DL'),
(9,  'United Airlines',             'UA'),
(10, 'Southwest Airlines',          'WN'),
(11, 'Alaska Airlines',             'AS'),
(12, 'JetBlue Airways',             'B6'),
(13, 'Spirit Airlines',             'NK'),
(14, 'Frontier Airlines',           'F9'),
(15, 'Hawaiian Airlines',           'HA'),
(16, 'Sun Country Airlines',        'SY'),
(17, 'Air Canada',                  'AC'),
(18, 'WestJet',                     'WS'),
(19, 'Aeromexico',                  'AM'),
(20, 'LATAM Airlines',              'LA'),
(21, 'Avianca',                     'AV'),
(22, 'Copa Airlines',               'CM'),
(23, 'GOL Linhas Aéreas',           'G3'),
(24, 'Azul Brazilian Airlines',     'AD'),
(25, 'British Airways',             'BA'),
(26, 'easyJet',                     'U2'),
(27, 'Ryanair',                     'FR'),
(28, 'Lufthansa',                   'LH'),
(29, 'Air France',                  'AF'),
(30, 'KLM Royal Dutch Airlines',    'KL'),
(31, 'Swiss International Air Lines','LX'),
(32, 'Austrian Airlines',           'OS'),
(33, 'Brussels Airlines',           'SN'),
(34, 'Iberia',                      'IB'),
(35, 'Vueling Airlines',            'VY'),
(36, 'Alitalia / ITA Airways',      'AZ'),
(37, 'Turkish Airlines',            'TK'),
(38, 'Aeroflot',                    'SU'),
(39, 'Scandinavian Airlines',       'SK'),
(40, 'Finnair',                     'AY'),
(41, 'TAP Air Portugal',            'TP'),
(42, 'Emirates',                    'EK'),
(43, 'Etihad Airways',              'EY'),
(44, 'Qatar Airways',               'QR'),
(45, 'Air Arabia',                  'G9'),
(46, 'flydubai',                    'FZ'),
(47, 'Oman Air',                    'WY'),
(48, 'Saudi Arabian Airlines',      'SV'),
(49, 'El Al Israel Airlines',       '6H'),
(50, 'Air India',                   'AI'),
(51, 'IndiGo',                      '6E'),
(52, 'SpiceJet',                    'SG'),
(53, 'Vistara',                     'UK'),
(54, 'Biman Bangladesh Airlines',   'BG'),
(55, 'Air China',                   'CA'),
(56, 'China Eastern Airlines',      'MU'),
(57, 'China Southern Airlines',     'CZ'),
(58, 'Hainan Airlines',             'HU'),
(59, 'Cathay Pacific',              'CX'),
(60, 'Eva Air',                     'BR'),
(61, 'China Airlines',              'CI'),
(62, 'Korean Air',                  'KE'),
(63, 'Asiana Airlines',             'OZ'),
(64, 'Japan Airlines',              'JL'),
(65, 'All Nippon Airways',          'NH'),
(66, 'Thai Airways',                'TG'),
(67, 'AirAsia',                     'AK'),
(68, 'Malaysia Airlines',           'MH'),
(69, 'Singapore Airlines',          'SQ'),
(70, 'Garuda Indonesia',            'GA'),
(71, 'Philippine Airlines',         'PR'),
(72, 'Vietnam Airlines',            'VN'),
(73, 'Air New Zealand',             'NZ'),
(74, 'Kenya Airways',               'KQ'),
(75, 'Ethiopian Airlines',          'ET'),
(76, 'South African Airways',       'SA'),
(77, 'EgyptAir',                    'MS'),
(78, 'Royal Air Maroc',             'AT');

-- --------------------------------------------------------

--
-- Table structure for table `airports`
--

DROP TABLE IF EXISTS `airports`;
CREATE TABLE IF NOT EXISTS `airports` (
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
(1,   'Hartsfield-Jackson Atlanta International Airport', 'Atlanta',          185, 'ATL'),
(2,   'Dallas/Fort Worth International Airport',          'Dallas',           185, 'DFW'),
(3,   'Denver International Airport',                     'Denver',           185, 'DEN'),
(4,   'O\'Hare International Airport',                    'Chicago',          185, 'ORD'),
(5,   'Los Angeles International Airport',                'Los Angeles',      185, 'LAX'),
(6,   'John F. Kennedy International Airport',            'New York',         185, 'JFK'),
(7,   'Harry Reid International Airport',                 'Las Vegas',        185, 'LAS'),
(8,   'Orlando International Airport',                    'Orlando',          185, 'MCO'),
(9,   'Miami International Airport',                      'Miami',            185, 'MIA'),
(10,  'Charlotte Douglas International Airport',          'Charlotte',        185, 'CLT'),
(11,  'Seattle-Tacoma International Airport',             'Seattle',          185, 'SEA'),
(12,  'Phoenix Sky Harbor International Airport',         'Phoenix',          185, 'PHX'),
(13,  'Newark Liberty International Airport',             'Newark',           185, 'EWR'),
(14,  'San Francisco International Airport',              'San Francisco',    185, 'SFO'),
(15,  'George Bush Intercontinental Airport',             'Houston',          185, 'IAH'),
(16,  'Logan International Airport',                      'Boston',           185, 'BOS'),
(17,  'Minneapolis-Saint Paul International Airport',     'Minneapolis',      185, 'MSP'),
(18,  'Detroit Metropolitan Wayne County Airport',        'Detroit',          185, 'DTW'),
(19,  'LaGuardia Airport',                                'New York',         185, 'LGA'),
(20,  'Baltimore/Washington International Airport',       'Baltimore',        185, 'BWI'),
(21,  'Dulles International Airport',                     'Washington D.C.',  185, 'IAD'),
(22,  'Ronald Reagan Washington National Airport',        'Washington D.C.',  185, 'DCA'),
(23,  'Salt Lake City International Airport',             'Salt Lake City',   185, 'SLC'),
(24,  'San Diego International Airport',                  'San Diego',        185, 'SAN'),
(25,  'Nashville International Airport',                  'Nashville',        185, 'BNA'),
(26,  'Heathrow Airport',                                 'London',            184, 'LHR'),
(27,  'Gatwick Airport',                                  'London',            184, 'LGW'),
(28,  'Manchester Airport',                               'Manchester',        184, 'MAN'),
(29,  'Charles de Gaulle Airport',                        'Paris',             60,  'CDG'),
(30,  'Orly Airport',                                     'Paris',             60,  'ORY'),
(31,  'Frankfurt Airport',                                'Frankfurt',         64,  'FRA'),
(32,  'Munich Airport',                                   'Munich',            64,  'MUC'),
(33,  'Amsterdam Airport Schiphol',                       'Amsterdam',         121, 'AMS'),
(34,  'Madrid Barajas Airport',                           'Madrid',            162, 'MAD'),
(35,  'Barcelona El Prat Airport',                        'Barcelona',         162, 'BCN'),
(36,  'Rome Fiumicino Airport',                           'Rome',              82,  'FCO'),
(37,  'Milan Malpensa Airport',                           'Milan',             82,  'MXP'),
(38,  'Zurich Airport',                                   'Zurich',            167, 'ZRH'),
(39,  'Vienna International Airport',                     'Vienna',            10,  'VIE'),
(40,  'Brussels Airport',                                 'Brussels',          17,  'BRU'),
(41,  'Copenhagen Airport',                               'Copenhagen',        46,  'CPH'),
(42,  'Stockholm Arlanda Airport',                        'Stockholm',         166, 'ARN'),
(43,  'Oslo Gardermoen Airport',                          'Oslo',              128, 'OSL'),
(44,  'Helsinki-Vantaa Airport',                          'Helsinki',          59,  'HEL'),
(45,  'Athens International Airport',                     'Athens',            66,  'ATH'),
(46,  'Lisbon Humberto Delgado Airport',                  'Lisbon',            138, 'LIS'),
(47,  'Warsaw Chopin Airport',                            'Warsaw',            137, 'WAW'),
(48,  'Prague Václav Havel Airport',                      'Prague',            45,  'PRG'),
(49,  'Budapest Ferenc Liszt International Airport',      'Budapest',          74,  'BUD'),
(50,  'Dubai International Airport',                      'Dubai',             183, 'DXB'),
(51,  'Abu Dhabi International Airport',                  'Abu Dhabi',         183, 'AUH'),
(52,  'Hamad International Airport',                      'Doha',              139, 'DOH'),
(53,  'King Abdulaziz International Airport',             'Jeddah',            149, 'JED'),
(54,  'King Khalid International Airport',                'Riyadh',            149, 'RUH'),
(55,  'Ben Gurion Airport',                               'Tel Aviv',          81,  'TLV'),
(56,  'Ataturk / Istanbul Sabiha Gökçen',                 'Istanbul',          178, 'IST'),
(57,  'Istanbul Airport',                                 'Istanbul',          178, 'ISL'),
(58,  'Beirut Rafic Hariri International Airport',        'Beirut',            93,  'BEY'),
(59,  'Indira Gandhi International Airport',              'New Delhi',         76,  'DEL'),
(60,  'Chhatrapati Shivaji Maharaj International Airport','Mumbai',            76,  'BOM'),
(61,  'Kempegowda International Airport',                 'Bengaluru',         76,  'BLR'),
(62,  'Chennai International Airport',                    'Chennai',           76,  'MAA'),
(63,  'Netaji Subhas Chandra Bose International Airport', 'Kolkata',           76,  'CCU'),
(64,  'Hazrat Shahjalal International Airport',           'Dhaka',             14,  'DAC'),
(65,  'Jinnah International Airport',                     'Karachi',           130, 'KHI'),
(66,  'Allama Iqbal International Airport',               'Lahore',            130, 'LHE'),
(67,  'Tribhuvan International Airport',                  'Kathmandu',         120, 'KTM'),
(68,  'Bandaranaike International Airport',               'Colombo',           163, 'CMB'),
(69,  'Velana International Airport',                     'Malé',              103, 'MLE'),
(70,  'Beijing Capital International Airport',            'Beijing',           36,  'PEK'),
(71,  'Beijing Daxing International Airport',             'Beijing',           36,  'PKX'),
(72,  'Shanghai Pudong International Airport',            'Shanghai',          36,  'PVG'),
(73,  'Guangzhou Baiyun International Airport',           'Guangzhou',         36,  'CAN'),
(74,  'Shenzhen Bao\'an International Airport',           'Shenzhen',          36,  'SZX'),
(75,  'Chengdu Tianfu International Airport',             'Chengdu',           36,  'TFU'),
(76,  'Hong Kong International Airport',                  'Hong Kong',         36,  'HKG'),
(77,  'Taiwan Taoyuan International Airport',             'Taipei',            169, 'TPE'),
(78,  'Incheon International Airport',                    'Seoul',             160, 'ICN'),
(79,  'Gimpo International Airport',                      'Seoul',             160, 'GMP'),
(80,  'Narita International Airport',                     'Tokyo',             84,  'NRT'),
(81,  'Haneda Airport',                                   'Tokyo',             84,  'HND'),
(82,  'Kansai International Airport',                     'Osaka',             84,  'KIX'),
(83,  'Suvarnabhumi Airport',                             'Bangkok',           172, 'BKK'),
(84,  'Don Mueang International Airport',                 'Bangkok',           172, 'DMK'),
(85,  'Ninoy Aquino International Airport',               'Manila',            136, 'MNL'),
(86,  'Kuala Lumpur International Airport',               'Kuala Lumpur',      102, 'KUL'),
(87,  'Singapore Changi Airport',                         'Singapore',         154, 'SIN'),
(88,  'Soekarno-Hatta International Airport',             'Jakarta',           77,  'CGK'),
(89,  'Tan Son Nhat International Airport',               'Ho Chi Minh City',  190, 'SGN'),
(90,  'Noi Bai International Airport',                    'Hanoi',             190, 'HAN'),
(91,  'Sydney Kingsford Smith Airport',                   'Sydney',            9,   'SYD'),
(92,  'Melbourne Airport',                                'Melbourne',         9,   'MEL'),
(93,  'Brisbane Airport',                                 'Brisbane',          9,   'BNE'),
(94,  'Perth Airport',                                    'Perth',             9,   'PER'),
(95,  'Auckland Airport',                                 'Auckland',          122, 'AKL'),
(96,  'Toronto Pearson International Airport',            'Toronto',           32,  'YYZ'),
(97,  'Vancouver International Airport',                  'Vancouver',         32,  'YVR'),
(98,  'Montréal-Trudeau International Airport',           'Montreal',          32,  'YUL'),
(99,  'Mexico City International Airport',                'Mexico City',       109, 'MEX'),
(100, 'São Paulo/Guarulhos International Airport',        'São Paulo',         24,  'GRU');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
CREATE TABLE IF NOT EXISTS `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `date` datetime NOT NULL,
  `status` enum('not paid','paid','waiting','cancelled','completed') DEFAULT 'waiting',
  `total_price` decimal(10,0) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message` text NOT NULL,
  `created` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `countries`
--

DROP TABLE IF EXISTS `countries`;
CREATE TABLE IF NOT EXISTS `countries` (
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
-- Table structure for table `enquiries`
--

DROP TABLE IF EXISTS `enquiries`;
CREATE TABLE IF NOT EXISTS `enquiries` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enquiries`
--

INSERT INTO `enquiries` (`id`, `user_id`, `first_name`, `last_name`, `email`, `message`, `date`) VALUES
(1, 1, 'Test', 'User', 'testuser123@gmail.com', '1234567890', '2026-04-14 15:34:42'),
(2, 1, 'Test', 'User', 'testuser123@gmail.com', 'dfgfgfvswfujtj', '2026-04-14 15:34:57');

-- --------------------------------------------------------

--
-- Table structure for table `flights`
--

DROP TABLE IF EXISTS `flights`;
CREATE TABLE IF NOT EXISTS `flights` (
  `id` int(11) NOT NULL,
  `airline_id` int(11) NOT NULL,
  `departure_airport_id` int(11) NOT NULL,
  `arrival_airport_id` int(11) NOT NULL,
  `departure_time` datetime NOT NULL,
  `arrival_time` datetime NOT NULL,
  `price` decimal(10,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Procedure dump for `flights`
--

DROP PROCEDURE IF EXISTS InsertRecurringFlight;

DELIMITER $

CREATE PROCEDURE InsertRecurringFlight(
    IN p_airline_id               INT,
    IN p_departure_airport_id     INT,
    IN p_arrival_airport_id       INT,
    IN p_departure_time           TIME,
    IN p_arrival_time             TIME,
    IN p_arrival_day_offset       INT,   -- 0 = same day, 1 = next day, 2 = two days later
    IN p_price                    DECIMAL(10,0),
    IN p_start_date               DATE,
    IN p_end_date                 DATE
)
BEGIN
    DECLARE v_current_date DATE DEFAULT p_start_date;

    WHILE v_current_date <= p_end_date DO
        INSERT INTO `flights` (
            `airline_id`,
            `departure_airport_id`,
            `arrival_airport_id`,
            `departure_time`,
            `arrival_time`,
            `price`
        ) VALUES (
            p_airline_id,
            p_departure_airport_id,
            p_arrival_airport_id,
            TIMESTAMP(v_current_date, p_departure_time),
            TIMESTAMP(DATE_ADD(v_current_date, INTERVAL p_arrival_day_offset DAY), p_arrival_time),
            p_price
        );

        SET v_current_date = DATE_ADD(v_current_date, INTERVAL 1 DAY);
    END WHILE;
END$

DELIMITER ;
-- Australian Domestic--                         airline  dep  arr    dep_time    arr_time   offset  price  start         end
CALL InsertRecurringFlight(1,  91,  92, '06:00:00', '07:55:00', 0,  189, '2026-06-01', '2026-07-31'); -- QF  SYD > MEL
CALL InsertRecurringFlight(1,  92,  91, '08:30:00', '10:25:00', 0,  195, '2026-06-01', '2026-07-31'); -- QF  MEL > SYD
CALL InsertRecurringFlight(1,  91,  93, '07:00:00', '09:55:00', 0,  210, '2026-06-01', '2026-07-31'); -- QF  SYD > BNE
CALL InsertRecurringFlight(1,  93,  91, '10:30:00', '13:25:00', 0,  215, '2026-06-01', '2026-07-31'); -- QF  BNE > SYD
CALL InsertRecurringFlight(1,  91,  94, '09:00:00', '13:50:00', 0,  320, '2026-06-01', '2026-07-31'); -- QF  SYD > PER
CALL InsertRecurringFlight(1,  94,  91, '14:00:00', '21:45:00', 0,  335, '2026-06-01', '2026-07-31'); -- QF  PER > SYD
CALL InsertRecurringFlight(1,  92,  93, '06:30:00', '08:20:00', 0,  175, '2026-06-01', '2026-07-31'); -- QF  MEL > BNE
CALL InsertRecurringFlight(1,  93,  92, '09:00:00', '10:50:00', 0,  180, '2026-06-01', '2026-07-31'); -- QF  BNE > MEL
CALL InsertRecurringFlight(2,  91,  92, '07:30:00', '09:25:00', 0,   99, '2026-06-01', '2026-07-31'); -- JQ  SYD > MEL
CALL InsertRecurringFlight(2,  92,  91, '10:00:00', '11:55:00', 0,  109, '2026-06-01', '2026-07-31'); -- JQ  MEL > SYD
CALL InsertRecurringFlight(2,  91,  93, '08:00:00', '10:55:00', 0,  119, '2026-06-01', '2026-07-31'); -- JQ  SYD > BNE
CALL InsertRecurringFlight(2,  93,  94, '11:30:00', '15:20:00', 0,  149, '2026-06-01', '2026-07-31'); -- JQ  BNE > PER
CALL InsertRecurringFlight(3,  91,  92, '09:00:00', '10:55:00', 0,  139, '2026-06-01', '2026-07-31'); -- VA  SYD > MEL
CALL InsertRecurringFlight(3,  92,  94, '07:00:00', '11:00:00', 0,  289, '2026-06-01', '2026-07-31'); -- VA  MEL > PER
CALL InsertRecurringFlight(3,  94,  92, '12:00:00', '17:55:00', 0,  295, '2026-06-01', '2026-07-31'); -- VA  PER > MEL
CALL InsertRecurringFlight(3,  93,  91, '13:00:00', '15:55:00', 0,  159, '2026-06-01', '2026-07-31'); -- VA  BNE > SYD
CALL InsertRecurringFlight(5,  91,  92, '06:45:00', '08:40:00', 0,  129, '2026-06-01', '2026-07-31'); -- ZL  SYD > MEL
CALL InsertRecurringFlight(5,  92,  93, '09:15:00', '11:05:00', 0,  145, '2026-06-01', '2026-07-31'); -- ZL  MEL > BNE
CALL InsertRecurringFlight(6,  91,  94, '10:00:00', '14:50:00', 0,  299, '2026-06-01', '2026-07-31'); -- WP  SYD > PER
CALL InsertRecurringFlight(2,  92,  94, '08:00:00', '12:45:00', 0,  179, '2026-06-01', '2026-07-31'); -- JQ  MEL > PER
-- Australia <> International (many are overnight)
CALL InsertRecurringFlight(1,  91,  87, '13:30:00', '22:00:00', 0,  1250, '2026-06-01', '2026-07-31'); -- QF  SYD > SIN
CALL InsertRecurringFlight(73, 87,  91, '00:30:00', '11:15:00', 0,  1320, '2026-06-01', '2026-07-31'); -- SQ  SIN > SYD
CALL InsertRecurringFlight(1,  91,  80, '16:00:00', '14:30:00', 1,  1650, '2026-06-01', '2026-07-31'); -- QF  SYD > NRT (+1)
CALL InsertRecurringFlight(68, 80,  91, '11:00:00', '08:00:00', 1,  1720, '2026-06-01', '2026-07-31'); -- JL  NRT > SYD (+1)
CALL InsertRecurringFlight(1,  92,  26, '21:30:00', '17:00:00', 1,  1890, '2026-06-01', '2026-07-31'); -- QF  MEL > LHR (+1)
CALL InsertRecurringFlight(29, 26,  92, '21:00:00', '05:30:00', 2,  1950, '2026-06-01', '2026-07-31'); -- BA  LHR > MEL (+2)
CALL InsertRecurringFlight(2,  91,  86, '09:00:00', '16:30:00', 0,   890, '2026-06-01', '2026-07-31'); -- JQ  SYD > KUL
CALL InsertRecurringFlight(72, 86,  91, '23:30:00', '10:45:00', 1,   870, '2026-06-01', '2026-07-31'); -- MH  KUL > SYD (+1)
CALL InsertRecurringFlight(1,  91,  50, '22:00:00', '11:30:00', 1,  1450, '2026-06-01', '2026-07-31'); -- QF  SYD > DXB (+1)
CALL InsertRecurringFlight(46, 50,  91, '03:00:00', '21:30:00', 0,  1480, '2026-06-01', '2026-07-31'); -- EK  DXB > SYD
CALL InsertRecurringFlight(3,  91,  87, '11:00:00', '17:30:00', 0,   990, '2026-06-01', '2026-07-31'); -- VA  SYD > SIN
CALL InsertRecurringFlight(73, 87,  92, '08:30:00', '20:15:00', 0,  1010, '2026-06-01', '2026-07-31'); -- SQ  SIN > MEL
CALL InsertRecurringFlight(1,  91,  29, '11:30:00', '05:00:00', 1,  1750, '2026-06-01', '2026-07-31'); -- QF  SYD > CDG (+1)
CALL InsertRecurringFlight(33, 29,  91, '12:00:00', '07:30:00', 1,  1820, '2026-06-01', '2026-07-31'); -- AF  CDG > SYD (+1)
CALL InsertRecurringFlight(77, 95,  87, '10:00:00', '15:00:00', 0,   740, '2026-06-01', '2026-07-31'); -- NZ  AKL > SIN
CALL InsertRecurringFlight(77, 95,  91, '08:00:00', '10:00:00', 0,   320, '2026-06-01', '2026-07-31'); -- NZ  AKL > SYD
CALL InsertRecurringFlight(1,  91,  95, '07:30:00', '12:30:00', 0,   390, '2026-06-01', '2026-07-31'); -- QF  SYD > AKL
CALL InsertRecurringFlight(77, 95,  91, '13:30:00', '15:30:00', 0,   380, '2026-06-01', '2026-07-31'); -- NZ  AKL > SYD
CALL InsertRecurringFlight(1,  92,  95, '09:00:00', '15:00:00', 0,   410, '2026-06-01', '2026-07-31'); -- QF  MEL > AKL
CALL InsertRecurringFlight(77, 95,  92, '16:00:00', '18:00:00', 0,   395, '2026-06-01', '2026-07-31'); -- NZ  AKL > MEL
CALL InsertRecurringFlight(3,  91,  95, '08:00:00', '13:00:00', 0,   375, '2026-06-01', '2026-07-31'); -- VA  SYD > AKL
CALL InsertRecurringFlight(1,  92,  87, '15:00:00', '21:30:00', 0,  1020, '2026-06-01', '2026-07-31'); -- QF  MEL > SIN
CALL InsertRecurringFlight(3,  91,  50, '22:00:00', '11:00:00', 1,  1390, '2026-06-01', '2026-07-31'); -- VA  SYD > DXB (+1)
CALL InsertRecurringFlight(2,  91,  83, '10:00:00', '16:30:00', 0,   795, '2026-06-01', '2026-07-31'); -- JQ  SYD > BKK
CALL InsertRecurringFlight(3,  92,  86, '09:00:00', '14:30:00', 0,   810, '2026-06-01', '2026-07-31'); -- VA  MEL > KUL
-- North America Domestic
CALL InsertRecurringFlight(11, 1,   5,  '06:00:00', '09:15:00', 0,  299, '2026-06-01', '2026-07-31'); -- AA  ATL > LAX
CALL InsertRecurringFlight(12, 2,   6,  '07:00:00', '10:30:00', 0,  319, '2026-06-01', '2026-07-31'); -- DL  DFW > JFK
CALL InsertRecurringFlight(13, 15,  14, '08:00:00', '11:00:00', 0,  279, '2026-06-01', '2026-07-31'); -- UA  IAH > SFO
CALL InsertRecurringFlight(14, 3,   8,  '09:00:00', '11:30:00', 0,  189, '2026-06-01', '2026-07-31'); -- WN  DEN > PHX
CALL InsertRecurringFlight(11, 1,   6,  '10:00:00', '13:15:00', 0,  259, '2026-06-01', '2026-07-31'); -- AA  ATL > JFK
CALL InsertRecurringFlight(12, 5,   4,  '11:00:00', '16:45:00', 0,  309, '2026-06-01', '2026-07-31'); -- DL  LAX > ORD
CALL InsertRecurringFlight(13, 16,  6,  '07:30:00', '09:15:00', 0,  229, '2026-06-01', '2026-07-31'); -- UA  BOS > JFK
CALL InsertRecurringFlight(15, 11,  14, '06:30:00', '09:00:00', 0,  249, '2026-06-01', '2026-07-31'); -- AS  SEA > SFO
CALL InsertRecurringFlight(16, 6,   9,  '08:00:00', '11:30:00', 0,  219, '2026-06-01', '2026-07-31'); -- B6  JFK > MIA
CALL InsertRecurringFlight(11, 9,   1,  '13:00:00', '15:00:00', 0,  199, '2026-06-01', '2026-07-31'); -- AA  MIA > ATL
CALL InsertRecurringFlight(12, 18,  1,  '06:00:00', '08:00:00', 0,  179, '2026-06-01', '2026-07-31'); -- DL  DTW > ATL
CALL InsertRecurringFlight(13, 4,   15, '09:30:00', '13:00:00', 0,  289, '2026-06-01', '2026-07-31'); -- UA  ORD > IAH
CALL InsertRecurringFlight(14, 12,  8,  '10:00:00', '11:45:00', 0,  149, '2026-06-01', '2026-07-31'); -- WN  PHX > LAS
CALL InsertRecurringFlight(11, 23,  5,  '07:00:00', '09:30:00', 0,  219, '2026-06-01', '2026-07-31'); -- AA  SLC > LAX
CALL InsertRecurringFlight(21, 96,  97, '07:00:00', '09:30:00', 0,  289, '2026-06-01', '2026-07-31'); -- AC  YYZ > YVR
CALL InsertRecurringFlight(22, 97,  96, '10:00:00', '17:30:00', 0,  299, '2026-06-01', '2026-07-31'); -- WS  YVR > YYZ
CALL InsertRecurringFlight(21, 96,  98, '08:00:00', '09:15:00', 0,  199, '2026-06-01', '2026-07-31'); -- AC  YYZ > YUL
CALL InsertRecurringFlight(23, 99,  97, '07:00:00', '10:30:00', 0,  349, '2026-06-01', '2026-07-31'); -- AM  MEX > YVR
-- North America <> Europe (overnight)
CALL InsertRecurringFlight(11, 6,   26, '19:00:00', '07:00:00', 1,  780, '2026-06-01', '2026-07-31'); -- AA  JFK > LHR (+1)
CALL InsertRecurringFlight(29, 26,  6,  '10:00:00', '13:00:00', 0,  820, '2026-06-01', '2026-07-31'); -- BA  LHR > JFK
CALL InsertRecurringFlight(13, 21,  31, '18:30:00', '08:00:00', 1,  750, '2026-06-01', '2026-07-31'); -- UA  IAD > FRA (+1)
CALL InsertRecurringFlight(32, 31,  13, '11:00:00', '14:30:00', 0,  795, '2026-06-01', '2026-07-31'); -- LH  FRA > EWR
CALL InsertRecurringFlight(33, 29,  6,  '11:30:00', '14:00:00', 0,  760, '2026-06-01', '2026-07-31'); -- AF  CDG > JFK
CALL InsertRecurringFlight(12, 1,   29, '17:00:00', '07:30:00', 1,  810, '2026-06-01', '2026-07-31'); -- DL  ATL > CDG (+1)
CALL InsertRecurringFlight(34, 33,  16, '14:00:00', '16:00:00', 0,  730, '2026-06-01', '2026-07-31'); -- KL  AMS > BOS
CALL InsertRecurringFlight(11, 5,   29, '16:00:00', '11:30:00', 1,  870, '2026-06-01', '2026-07-31'); -- AA  LAX > CDG (+1)
CALL InsertRecurringFlight(29, 26,  14, '11:30:00', '14:15:00', 0,  850, '2026-06-01', '2026-07-31'); -- BA  LHR > SFO
CALL InsertRecurringFlight(38, 34,  9,  '14:00:00', '17:30:00', 0,  710, '2026-06-01', '2026-07-31'); -- IB  MAD > MIA
-- European Intra
CALL InsertRecurringFlight(31, 26,  33, '06:30:00', '09:00:00', 0,   89, '2026-06-01', '2026-07-31'); -- FR  LHR > AMS
CALL InsertRecurringFlight(30, 29,  26, '07:00:00', '07:15:00', 0,   75, '2026-06-01', '2026-07-31'); -- U2  CDG > LHR
CALL InsertRecurringFlight(32, 31,  29, '08:00:00', '09:45:00', 0,  120, '2026-06-01', '2026-07-31'); -- LH  FRA > CDG
CALL InsertRecurringFlight(33, 29,  31, '10:00:00', '11:50:00', 0,  115, '2026-06-01', '2026-07-31'); -- AF  CDG > FRA
CALL InsertRecurringFlight(34, 33,  26, '07:30:00', '07:45:00', 0,   99, '2026-06-01', '2026-07-31'); -- KL  AMS > LHR
CALL InsertRecurringFlight(32, 31,  36, '09:00:00', '10:45:00', 0,  130, '2026-06-01', '2026-07-31'); -- LH  FRA > FCO
CALL InsertRecurringFlight(40, 36,  31, '11:30:00', '13:20:00', 0,  125, '2026-06-01', '2026-07-31'); -- AZ  FCO > FRA
CALL InsertRecurringFlight(35, 38,  29, '06:00:00', '08:10:00', 0,  110, '2026-06-01', '2026-07-31'); -- LX  ZRH > CDG
CALL InsertRecurringFlight(30, 26,  34, '07:00:00', '09:30:00', 0,   95, '2026-06-01', '2026-07-31'); -- U2  LHR > MAD
CALL InsertRecurringFlight(38, 34,  29, '10:00:00', '12:20:00', 0,  119, '2026-06-01', '2026-07-31'); -- IB  MAD > CDG
CALL InsertRecurringFlight(36, 39,  31, '08:30:00', '10:15:00', 0,  109, '2026-06-01', '2026-07-31'); -- OS  VIE > FRA
CALL InsertRecurringFlight(41, 45,  31, '06:00:00', '09:30:00', 0,  149, '2026-06-01', '2026-07-31'); -- TK  ATH > FRA
CALL InsertRecurringFlight(44, 44,  31, '07:00:00', '09:45:00', 0,  130, '2026-06-01', '2026-07-31'); -- AY  HEL > FRA
CALL InsertRecurringFlight(43, 42,  31, '08:00:00', '10:30:00', 0,  119, '2026-06-01', '2026-07-31'); -- SK  ARN > FRA
CALL InsertRecurringFlight(31, 29,  34, '09:00:00', '11:20:00', 0,   85, '2026-06-01', '2026-07-31'); -- FR  CDG > MAD
CALL InsertRecurringFlight(30, 29,  36, '11:00:00', '13:00:00', 0,   92, '2026-06-01', '2026-07-31'); -- U2  CDG > FCO
CALL InsertRecurringFlight(45, 46,  26, '07:30:00', '09:00:00', 0,  105, '2026-06-01', '2026-07-31'); -- TP  LIS > LHR
CALL InsertRecurringFlight(37, 40,  31, '08:00:00', '09:45:00', 0,   99, '2026-06-01', '2026-07-31'); -- SN  BRU > FRA
CALL InsertRecurringFlight(42, 47,  31, '06:00:00', '08:30:00', 0,  115, '2026-06-01', '2026-07-31'); -- SU  WAW > FRA
CALL InsertRecurringFlight(47, 48,  31, '07:00:00', '09:00:00', 0,  109, '2026-06-01', '2026-07-31'); -- WY  PRG > FRA
-- Middle East
CALL InsertRecurringFlight(46, 50,  26, '08:00:00', '12:30:00', 0,  650, '2026-06-01', '2026-07-31'); -- EK  DXB > LHR
CALL InsertRecurringFlight(47, 51,  6,  '09:00:00', '15:00:00', 0,  720, '2026-06-01', '2026-07-31'); -- EY  AUH > JFK
CALL InsertRecurringFlight(48, 52,  31, '07:00:00', '11:30:00', 0,  610, '2026-06-01', '2026-07-31'); -- QR  DOH > FRA
CALL InsertRecurringFlight(46, 50,  59, '03:00:00', '07:30:00', 0,  480, '2026-06-01', '2026-07-31'); -- EK  DXB > DEL
CALL InsertRecurringFlight(48, 52,  60, '22:00:00', '03:30:00', 1,  510, '2026-06-01', '2026-07-31'); -- QR  DOH > BOM (+1)
CALL InsertRecurringFlight(46, 50,  87, '04:00:00', '12:00:00', 0,  540, '2026-06-01', '2026-07-31'); -- EK  DXB > SIN
CALL InsertRecurringFlight(47, 51,  80, '22:30:00', '14:00:00', 1,  890, '2026-06-01', '2026-07-31'); -- EY  AUH > NRT (+1)
CALL InsertRecurringFlight(48, 52,  50, '06:00:00', '07:30:00', 0,  220, '2026-06-01', '2026-07-31'); -- QR  DOH > DXB
CALL InsertRecurringFlight(50, 50,  52, '09:00:00', '10:00:00', 0,  195, '2026-06-01', '2026-07-31'); -- FZ  DXB > DOH
CALL InsertRecurringFlight(46, 50,  29, '14:00:00', '18:30:00', 0,  620, '2026-06-01', '2026-07-31'); -- EK  DXB > CDG
CALL InsertRecurringFlight(48, 52,  91, '22:00:00', '17:00:00', 1,  1390,'2026-06-01', '2026-07-31'); -- QR  DOH > SYD (+1)
CALL InsertRecurringFlight(41, 56,  50, '06:30:00', '09:30:00', 0,  390, '2026-06-01', '2026-07-31'); -- TK  IST > DXB
CALL InsertRecurringFlight(41, 56,  6,  '10:00:00', '16:00:00', 0,  680, '2026-06-01', '2026-07-31'); -- TK  IST > JFK
CALL InsertRecurringFlight(48, 55,  52, '07:00:00', '09:30:00', 0,  350, '2026-06-01', '2026-07-31'); -- QR  TLV > DOH
CALL InsertRecurringFlight(46, 50,  26, '08:30:00', '13:00:00', 0,  640, '2026-06-01', '2026-07-31'); -- EK  DXB > LHR
CALL InsertRecurringFlight(47, 51,  29, '07:30:00', '12:00:00', 0,  630, '2026-06-01', '2026-07-31'); -- EY  AUH > CDG
CALL InsertRecurringFlight(48, 52,  26, '06:30:00', '11:00:00', 0,  615, '2026-06-01', '2026-07-31'); -- QR  DOH > LHR
CALL InsertRecurringFlight(41, 56,  26, '07:30:00', '10:00:00', 0,  399, '2026-06-01', '2026-07-31'); -- TK  IST > LHR
CALL InsertRecurringFlight(41, 56,  29, '09:00:00', '11:30:00', 0,  389, '2026-06-01', '2026-07-31'); -- TK  IST > CDG
-- Asia
CALL InsertRecurringFlight(59, 70,  71, '07:00:00', '09:30:00', 0,  210, '2026-06-01', '2026-07-31'); -- CA  PEK > PVG
CALL InsertRecurringFlight(60, 72,  70, '08:00:00', '10:15:00', 0,  195, '2026-06-01', '2026-07-31'); -- MU  PVG > PEK
CALL InsertRecurringFlight(61, 73,  72, '09:00:00', '11:00:00', 0,  180, '2026-06-01', '2026-07-31'); -- CZ  CAN > PVG
CALL InsertRecurringFlight(59, 70,  76, '10:00:00', '15:30:00', 0,  520, '2026-06-01', '2026-07-31'); -- CA  PEK > HKG
CALL InsertRecurringFlight(62, 78,  70, '08:30:00', '11:30:00', 0,  430, '2026-06-01', '2026-07-31'); -- KE  ICN > PEK
CALL InsertRecurringFlight(63, 79,  80, '09:00:00', '10:15:00', 0,  210, '2026-06-01', '2026-07-31'); -- OZ  GMP > NRT
CALL InsertRecurringFlight(64, 80,  81, '10:00:00', '12:30:00', 0,  260, '2026-06-01', '2026-07-31'); -- JL  NRT > HND
CALL InsertRecurringFlight(65, 81,  78, '11:00:00', '13:30:00', 0,  290, '2026-06-01', '2026-07-31'); -- NH  HND > ICN
CALL InsertRecurringFlight(66, 83,  87, '07:30:00', '10:30:00', 0,  310, '2026-06-01', '2026-07-31'); -- TG  BKK > SIN
CALL InsertRecurringFlight(67, 86,  83, '09:00:00', '10:15:00', 0,  175, '2026-06-01', '2026-07-31'); -- AK  KUL > BKK
CALL InsertRecurringFlight(73, 87,  86, '06:00:00', '07:10:00', 0,  160, '2026-06-01', '2026-07-31'); -- SQ  SIN > KUL
CALL InsertRecurringFlight(74, 88,  87, '08:00:00', '11:30:00', 0,  280, '2026-06-01', '2026-07-31'); -- GA  CGK > SIN
CALL InsertRecurringFlight(71, 85,  87, '10:00:00', '13:30:00', 0,  300, '2026-06-01', '2026-07-31'); -- PR  MNL > SIN
CALL InsertRecurringFlight(72, 89,  87, '07:00:00', '09:30:00', 0,  245, '2026-06-01', '2026-07-31'); -- VN  SGN > SIN
CALL InsertRecurringFlight(62, 78,  80, '08:00:00', '10:30:00', 0,  350, '2026-06-01', '2026-07-31'); -- KE  ICN > NRT
CALL InsertRecurringFlight(63, 80,  78, '11:30:00', '14:00:00', 0,  345, '2026-06-01', '2026-07-31'); -- OZ  NRT > ICN
CALL InsertRecurringFlight(73, 87,  83, '13:00:00', '15:30:00', 0,  295, '2026-06-01', '2026-07-31'); -- SQ  SIN > BKK
CALL InsertRecurringFlight(59, 70,  80, '14:00:00', '17:30:00', 0,  490, '2026-06-01', '2026-07-31'); -- CA  PEK > NRT
CALL InsertRecurringFlight(54, 64,  59, '07:00:00', '09:30:00', 0,  185, '2026-06-01', '2026-07-31'); -- BG  DAC > DEL
CALL InsertRecurringFlight(55, 59,  60, '08:00:00', '10:00:00', 0,  120, '2026-06-01', '2026-07-31'); -- AI  DEL > BOM
CALL InsertRecurringFlight(56, 60,  59, '11:00:00', '13:00:00', 0,  115, '2026-06-01', '2026-07-31'); -- 6E  BOM > DEL
CALL InsertRecurringFlight(65, 81,  72, '09:00:00', '13:00:00', 0,  420, '2026-06-01', '2026-07-31'); -- NH  HND > PVG
-- Africa
CALL InsertRecurringFlight(78, 77,  74, '08:00:00', '16:00:00', 0,  890, '2026-06-01', '2026-07-31'); -- KQ  NBO > JNB
CALL InsertRecurringFlight(79, 74,  77, '09:00:00', '17:30:00', 0,  750, '2026-06-01', '2026-07-31'); -- ET  JNB > NBO
CALL InsertRecurringFlight(80, 74,  51, '20:00:00', '07:00:00', 1,  1100,'2026-06-01', '2026-07-31'); -- SA  JNB > CAI (+1)
CALL InsertRecurringFlight(81, 51,  31, '10:00:00', '13:30:00', 0,  580, '2026-06-01', '2026-07-31'); -- MS  CAI > FRA
CALL InsertRecurringFlight(79, 74,  31, '20:30:00', '06:00:00', 1,  940, '2026-06-01', '2026-07-31'); -- ET  JNB > FRA (+1)
CALL InsertRecurringFlight(78, 77,  50, '22:00:00', '04:30:00', 1,  680, '2026-06-01', '2026-07-31'); -- KQ  NBO > DXB (+1)
CALL InsertRecurringFlight(46, 50,  74, '10:00:00', '15:30:00', 0,  710, '2026-06-01', '2026-07-31'); -- EK  DXB > JNB
-- Latin America
CALL InsertRecurringFlight(24, 100, 6,  '21:00:00', '11:00:00', 1,  980, '2026-06-01', '2026-07-31'); -- LA  GRU > JFK (+1)
CALL InsertRecurringFlight(24, 100, 29, '20:00:00', '11:30:00', 1,  1050,'2026-06-01', '2026-07-31'); -- LA  GRU > CDG (+1)
CALL InsertRecurringFlight(27, 100, 6,  '22:30:00', '11:00:00', 1,  870, '2026-06-01', '2026-07-31'); -- G3  GRU > JFK (+1)
CALL InsertRecurringFlight(25, 100, 5,  '23:00:00', '09:30:00', 1,  920, '2026-06-01', '2026-07-31'); -- AV  GRU > LAX (+1)
CALL InsertRecurringFlight(22, 99,  21, '06:00:00', '10:00:00', 0,  380, '2026-06-01', '2026-07-31'); -- WS  MEX > IAD
CALL InsertRecurringFlight(23, 99,  6,  '08:00:00', '14:30:00', 0,  420, '2026-06-01', '2026-07-31'); -- AM  MEX > JFK
CALL InsertRecurringFlight(26, 99,  96, '09:00:00', '14:30:00', 0,  350, '2026-06-01', '2026-07-31'); -- CM  MEX > YYZ
CALL InsertRecurringFlight(28, 100, 5,  '23:30:00', '09:30:00', 1,  895, '2026-06-01', '2026-07-31'); -- AD  GRU > LAX (+1)
-- Trans-Pacific
CALL InsertRecurringFlight(1,  91,  6,  '11:00:00', '06:30:00', 1,  1580,'2026-06-01', '2026-07-31'); -- QF  SYD > JFK (+1)
CALL InsertRecurringFlight(11, 5,   81, '13:00:00', '08:30:00', 1,  1350,'2026-06-01', '2026-07-31'); -- AA  LAX > HND (+1)
CALL InsertRecurringFlight(65, 81,  5,  '11:00:00', '06:00:00', 0,  1320,'2026-06-01', '2026-07-31'); -- NH  HND > LAX
CALL InsertRecurringFlight(62, 78,  5,  '10:00:00', '07:30:00', 0,  1250,'2026-06-01', '2026-07-31'); -- KE  ICN > LAX
CALL InsertRecurringFlight(12, 14,  81, '12:00:00', '14:30:00', 1,  1400,'2026-06-01', '2026-07-31'); -- DL  SFO > HND (+1)
CALL InsertRecurringFlight(59, 70,  5,  '14:00:00', '11:30:00', 0,  1150,'2026-06-01', '2026-07-31'); -- CA  PEK > LAX
CALL InsertRecurringFlight(73, 87,  5,  '23:30:00', '07:30:00', 1,  1280,'2026-06-01', '2026-07-31'); -- SQ  SIN > LAX (+1)
CALL InsertRecurringFlight(64, 80,  5,  '17:00:00', '12:30:00', 0,  1310,'2026-06-01', '2026-07-31'); -- JL  NRT > LAX
CALL InsertRecurringFlight(63, 76,  5,  '00:00:00', '07:30:00', 0,  1200,'2026-06-01', '2026-07-31'); -- OZ  HKG > LAX
-- Europe <> Asia (overnight)
CALL InsertRecurringFlight(32, 31,  59, '21:00:00', '08:30:00', 1,  730, '2026-06-01', '2026-07-31'); -- LH  FRA > DEL (+1)
CALL InsertRecurringFlight(29, 26,  60, '21:00:00', '09:30:00', 1,  760, '2026-06-01', '2026-07-31'); -- BA  LHR > BOM (+1)
CALL InsertRecurringFlight(33, 29,  59, '22:00:00', '09:00:00', 1,  745, '2026-06-01', '2026-07-31'); -- AF  CDG > DEL (+1)
CALL InsertRecurringFlight(34, 33,  86, '22:00:00', '15:30:00', 1,  810, '2026-06-01', '2026-07-31'); -- KL  AMS > KUL (+1)
CALL InsertRecurringFlight(73, 87,  26, '23:30:00', '05:30:00', 1,  870, '2026-06-01', '2026-07-31'); -- SQ  SIN > LHR (+1)
CALL InsertRecurringFlight(29, 26,  87, '21:30:00', '17:00:00', 1,  890, '2026-06-01', '2026-07-31'); -- BA  LHR > SIN (+1)
CALL InsertRecurringFlight(73, 87,  59, '01:30:00', '04:00:00', 0,  390, '2026-06-01', '2026-07-31'); -- SQ  SIN > DEL
CALL InsertRecurringFlight(59, 70,  59, '08:00:00', '12:00:00', 0,  450, '2026-06-01', '2026-07-31'); -- CA  PEK > DEL
CALL InsertRecurringFlight(62, 78,  59, '16:00:00', '19:30:00', 0,  420, '2026-06-01', '2026-07-31'); -- KE  ICN > DEL
CALL InsertRecurringFlight(41, 56,  59, '03:00:00', '07:30:00', 0,  480, '2026-06-01', '2026-07-31'); -- TK  IST > DEL
CALL InsertRecurringFlight(41, 56,  86, '04:00:00', '13:30:00', 0,  560, '2026-06-01', '2026-07-31'); -- TK  IST > KUL
CALL InsertRecurringFlight(41, 56,  83, '06:00:00', '14:30:00', 0,  540, '2026-06-01', '2026-07-31'); -- TK  IST > BKK
CALL InsertRecurringFlight(32, 31,  80, '21:30:00', '16:00:00', 1,  950, '2026-06-01', '2026-07-31'); -- LH  FRA > NRT (+1)
CALL InsertRecurringFlight(33, 29,  80, '13:00:00', '09:00:00', 1,  970, '2026-06-01', '2026-07-31'); -- AF  CDG > NRT (+1)
CALL InsertRecurringFlight(55, 59,  26, '02:30:00', '07:00:00', 0,  680, '2026-06-01', '2026-07-31'); -- AI  DEL > LHR
CALL InsertRecurringFlight(55, 60,  31, '03:00:00', '08:00:00', 0,  710, '2026-06-01', '2026-07-31'); -- AI  BOM > FRA
CALL InsertRecurringFlight(62, 78,  26, '21:00:00', '03:30:00', 1,  860, '2026-06-01', '2026-07-31'); -- KE  ICN > LHR (+1)
CALL InsertRecurringFlight(64, 80,  26, '11:00:00', '15:30:00', 0,  880, '2026-06-01', '2026-07-31'); -- JL  NRT > LHR
CALL InsertRecurringFlight(62, 78,  31, '13:00:00', '17:30:00', 0,  840, '2026-06-01', '2026-07-31'); -- KE  ICN > FRA
CALL InsertRecurringFlight(63, 78,  50, '22:30:00', '01:00:00', 1,  580, '2026-06-01', '2026-07-31'); -- OZ  ICN > DXB (+1)
-- North America <> Middle East / Asia (overnight)
CALL InsertRecurringFlight(11, 1,   50, '21:00:00', '17:30:00', 1,  1100,'2026-06-01', '2026-07-31'); -- AA  ATL > DXB (+1)
CALL InsertRecurringFlight(12, 6,   50, '22:00:00', '18:00:00', 1,  1150,'2026-06-01', '2026-07-31'); -- DL  JFK > DXB (+1)
CALL InsertRecurringFlight(13, 15,  52, '22:30:00', '19:30:00', 1,  1090,'2026-06-01', '2026-07-31'); -- UA  IAH > DOH (+1)
CALL InsertRecurringFlight(56, 59,  29, '02:00:00', '07:30:00', 0,  690, '2026-06-01', '2026-07-31'); -- 6E  DEL > CDG
CALL InsertRecurringFlight(66, 83,  26, '23:00:00', '05:30:00', 1,  830, '2026-06-01', '2026-07-31'); -- TG  BKK > LHR (+1)
CALL InsertRecurringFlight(63, 78,  50, '22:30:00', '01:00:00', 1,  580, '2026-06-01', '2026-07-31'); -- OZ  ICN > DXB (+1)

-- --------------------------------------------------------

--
-- Table structure for table `flight_bookings`
--

DROP TABLE IF EXISTS `flight_bookings`;
CREATE TABLE IF NOT EXISTS `flight_bookings` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `flight_id` int(11) NOT NULL,
  `seat_number` varchar(5) NOT NULL,
  `passenger_name` varchar(255) NOT NULL,
  `price` decimal(10,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
CREATE TABLE IF NOT EXISTS `payments` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `payment_method_id` int(11) NOT NULL,
  `amount` decimal(10,0) NOT NULL,
  `status` enum('not paid','paid','waiting','cancelled','completed') DEFAULT 'waiting',
  `date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_methods`
--

DROP TABLE IF EXISTS `payment_methods`;
CREATE TABLE IF NOT EXISTS `payment_methods` (
  `id` int(11) NOT NULL,
  `name` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment_methods`
--

INSERT INTO `payment_methods` (`id`, `name`) VALUES
(7, 'Afterpay'),
(4, 'Apple Pay'),
(6, 'Bank Transfer'),
(1, 'Credit Card'),
(2, 'Debit Card'),
(5, 'Google Pay'),
(8, 'Klarna'),
(3, 'PayPal');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `date_of_birth` date NOT NULL,
  `gender` enum('male','female','prefer not to say') NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `roles` enum('customer','admin') NOT NULL,
  `nonce` varchar(255) DEFAULT NULL,
  `nonce_expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `date_of_birth`, `gender`, `email`, `phone_number`, `password`, `created_at`, `roles`, `nonce`, `nonce_expiry`) VALUES
(1, 'John', 'Doe', '1996-10-17', 'male', 'testuser123@gmail.com', '1234567890', '$2y$12$X.xLu5Y.lNu8pPsBdfmIT.VMyhymqy5.p42GVI1gr39txstRYopme', '2026-04-09 06:16:07', 'customer', NULL, NULL),
(2, 'admin', 'user', '1998-06-26', 'prefer not to say', 'admin@example.com', '1234567890', '$2y$12$aPC1zgtQ72XhWRc3eXoWJuer0PmrmIfTgD9Ut3cVOkUGQPY6SSoBO', '2026-04-14 05:50:48', 'admin', NULL, NULL);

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
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `iso_code` (`iso_code`);

--
-- Indexes for table `enquiries`
--
ALTER TABLE `enquiries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `flights`
--
ALTER TABLE `flights`
  ADD PRIMARY KEY (`id`),
  ADD KEY `airline_id` (`airline_id`),
  ADD KEY `departure_airport_id` (`departure_airport_id`),
  ADD KEY `arrival_airport_id` (`arrival_airport_id`);

--
-- Indexes for table `flight_bookings`
--
ALTER TABLE `flight_bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `flight_id` (`flight_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `payment_method_id` (`payment_method_id`);

--
-- Indexes for table `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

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
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `countries`
--
ALTER TABLE `countries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=194;

--
-- AUTO_INCREMENT for table `enquiries`
--
ALTER TABLE `enquiries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `flights`
--
ALTER TABLE `flights`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `flight_bookings`
--
ALTER TABLE `flight_bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment_methods`
--
ALTER TABLE `payment_methods`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `airports`
--
ALTER TABLE `airports`
  ADD CONSTRAINT `fk_airports_countries.contry_id` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`);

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
-- Constraints for table `flights`
--
ALTER TABLE `flights`
  ADD CONSTRAINT `fk_flights_airline_id` FOREIGN KEY (`airline_id`) REFERENCES `airlines` (`id`),
  ADD CONSTRAINT `fk_flights_arrival_airport_id` FOREIGN KEY (`arrival_airport_id`) REFERENCES `airports` (`id`),
  ADD CONSTRAINT `fk_flights_departure_airport_id` FOREIGN KEY (`departure_airport_id`) REFERENCES `airports` (`id`);

--
-- Constraints for table `flight_bookings`
--
ALTER TABLE `flight_bookings`
  ADD CONSTRAINT `fk_flight_bookings_booking_id` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`),
  ADD CONSTRAINT `fk_flight_bookings_flight_id` FOREIGN KEY (`flight_id`) REFERENCES `flights` (`id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payments_booking_id` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`),
  ADD CONSTRAINT `fk_payments_payment_method_id` FOREIGN KEY (`payment_method_id`) REFERENCES `payment_methods` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
