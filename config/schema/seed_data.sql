-- USERS
INSERT INTO `users` (`id`, `first_name`, `last_name`, `date_of_birth`, `gender`, `email`, `phone_number`, `password`, `created_at`, `roles`, `nonce`, `nonce_expiry`) VALUES
(1, 'John', 'Doe', '1996-10-17', 'male', 'testuser123@gmail.com', '0444444444', '$2y$12$X.xLu5Y.lNu8pPsBdfmIT.VMyhymqy5.p42GVI1gr39txstRYopme', '2026-05-09 06:16:07', 'customer', NULL, NULL),
(2, 'admin', 'user', '1998-06-26', 'prefer not to say', 'admin@example.com', '0444444444', '$2y$12$aPC1zgtQ72XhWRc3eXoWJuer0PmrmIfTgD9Ut3cVOkUGQPY6SSoBO', '2026-05-14 05:50:48', 'admin', NULL, NULL),
(3, 'James',   'Nguyen',   '1990-03-15', 'Male',   'james.nguyen@email.com',   '+61412345678', '$2y$10$abc123hashedpassword1', '2025-01-10 09:15:00', 'customer', NULL, NULL),
(4, 'Sarah',   'Mitchell', '1985-07-22', 'Female', 'sarah.mitchell@email.com', '+61423456789', '$2y$10$abc123hashedpassword2', '2025-02-14 11:30:00', 'customer', NULL, NULL),
(5, 'David',   'Chen',     '1992-11-08', 'Male',   'david.chen@email.com',     '+61434567890', '$2y$10$abc123hashedpassword3', '2025-03-05 08:45:00', 'customer', NULL, NULL),
(6, 'Michael', 'Patel',    '1995-09-17', 'Male',   'michael.patel@email.com',  '+61456789012', '$2y$10$abc123hashedpassword5', '2025-04-01 10:20:00', 'customer', NULL, NULL);

-- ENQUIRIES
INSERT INTO `enquiries` (`id`, `user_id`, `first_name`, `last_name`, `email`, `message`, `status`, `date`, `created`, `modified`) VALUES
(1, 3, 'James',   'Nguyen',   'james.nguyen@email.com',   'I love your website I bet you worked hard on it.',          'reviewed', '2025-04-10 09:00:00', '2025-04-10 09:00:00', '2025-04-11 10:30:00'),
(2, 4, 'Sarah',   'Mitchell', 'sarah.mitchell@email.com', 'Can I request a special meal option for my upcoming flight? I have a gluten intolerance.',               'reviewed', '2025-04-12 13:45:00', '2025-04-12 13:45:00', '2025-04-13 09:15:00'),
(3, 5, 'David',   'Chen',     'david.chen@email.com',     'I need to change the departure date on my booking. Is there a fee associated with date changes?',        'pending',  '2025-04-15 16:20:00', '2025-04-15 16:20:00', '2025-04-15 16:20:00'),
(4, NULL, 'Lucy', 'Anderson', 'lucy.anderson@email.com',  'Hi, I am interested in business class options for a flight from Sydney to Melbourne next month.',        'pending',  '2025-04-18 11:00:00', '2025-04-18 11:00:00', '2025-04-18 11:00:00'),
(5, 6, 'Michael', 'Patel',    'michael.patel@email.com',  'I accidentally booked the wrong return date. Could you please assist me in correcting this as soon as possible?', 'pending', '2025-04-20 08:30:00', '2025-04-20 08:30:00', '2025-04-20 08:30:00');

-- FLIGHT ENQUIRIES
INSERT INTO `flight_enquiries` (`id`, `user_id`, `cabin_type`, `trip_type`, `number_of_passengers`, `status`, `special_requests`, `date`, `created`, `modified`) VALUES
(1, 1, 'ECONOMY', 'return', 2, 'pending', 'Trip away!', '2026-04-23 00:22:49', '2026-04-23 00:22:49', '2026-04-23 00:22:49');

-- FLIGHT ENQUIRIES PASSENGERS
INSERT INTO `enquiry_passengers` (`id`, `enquiry_id`, `first_name`, `last_name`, `date_of_birth`, `gender`, `created`) VALUES
(1, 1, 'John', 'Doe', '1996-10-17', 'male', '2026-04-23 00:22:50'),
(2, 1, 'Jane', 'Doe', '1980-02-11', 'female', '2026-04-23 00:22:50');

-- FLIGHT ENQUIRIES FLIGHTS
INSERT INTO `flight_enquiry_flights` (`id`, `enquiry_id`, `outbound_flight_id`, `return_flight_id`, `outbound_airline_name`, `outbound_departure_airport`, `outbound_arrival_airport`, `outbound_departure_time`, `outbound_arrival_time`, `outbound_price`, `return_airline_name`, `return_departure_airport`, `return_arrival_airport`, `return_departure_time`, `return_arrival_time`, `return_price`, `created`) VALUES
(1, 1, 332, 643, 'Qantas', 'MEL', 'SYD', '2026-04-27 06:30:00', '2026-04-27 08:05:00', 195.00, 'Qantas', 'SYD', 'MEL', '2026-05-01 08:30:00', '2026-05-01 10:00:00', 199.00, '2026-04-23 00:22:50');

-- Seed data generated with Claude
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

-- Seed data generated with Claude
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

-- Seed data generated with Claude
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

INSERT INTO `flights` (`id`, `airline_id`, `departure_airport_id`, `arrival_airport_id`, `departure_time`, `arrival_time`, `price`) VALUES
-- ================================================
-- Australian Domestic Flights
-- Seed data generated with Claude
-- ================================================
(1,   1,  91, 92, '2026-05-01 06:00:00', '2026-05-01 07:55:00', 189),   -- QF  SYD > MEL
(2,   1,  92, 91, '2026-05-01 08:30:00', '2026-05-01 10:25:00', 195),   -- QF  MEL > SYD
(3,   1,  91, 93, '2026-05-01 07:00:00', '2026-05-01 09:55:00', 210),   -- QF  SYD > BNE
(4,   1,  93, 91, '2026-05-01 10:30:00', '2026-05-01 13:25:00', 215),   -- QF  BNE > SYD
(5,   1,  91, 94, '2026-05-01 09:00:00', '2026-05-01 13:50:00', 320),   -- QF  SYD > PER
(6,   1,  94, 91, '2026-05-01 14:00:00', '2026-05-01 21:45:00', 335),   -- QF  PER > SYD
(7,   1,  92, 93, '2026-05-01 06:30:00', '2026-05-01 08:20:00', 175),   -- QF  MEL > BNE
(8,   1,  93, 92, '2026-05-01 09:00:00', '2026-05-01 10:50:00', 180),   -- QF  BNE > MEL
(9,   2,  91, 92, '2026-05-01 07:30:00', '2026-05-01 09:25:00', 99),    -- JQ  SYD > MEL
(10,  2,  92, 91, '2026-05-01 10:00:00', '2026-05-01 11:55:00', 109),   -- JQ  MEL > SYD
(11,  2,  91, 93, '2026-05-01 08:00:00', '2026-05-01 10:55:00', 119),   -- JQ  SYD > BNE
(12,  2,  93, 94, '2026-05-01 11:30:00', '2026-05-01 15:20:00', 149),   -- JQ  BNE > PER
(13,  3,  91, 92, '2026-05-01 09:00:00', '2026-05-01 10:55:00', 139),   -- VA  SYD > MEL
(14,  3,  92, 94, '2026-05-01 07:00:00', '2026-05-01 11:00:00', 289),   -- VA  MEL > PER
(15,  3,  94, 92, '2026-05-01 12:00:00', '2026-05-01 17:55:00', 295),   -- VA  PER > MEL
(16,  3,  93, 91, '2026-05-01 13:00:00', '2026-05-01 15:55:00', 159),   -- VA  BNE > SYD
(17,  5,  91, 92, '2026-05-02 06:45:00', '2026-05-02 08:40:00', 129),   -- ZL  SYD > MEL
(18,  5,  92, 93, '2026-05-02 09:15:00', '2026-05-02 11:05:00', 145),   -- ZL  MEL > BNE
(19,  6,  91, 94, '2026-05-02 10:00:00', '2026-05-02 14:50:00', 299),   -- WP  SYD > PER
(20,  2,  92, 94, '2026-05-02 08:00:00', '2026-05-02 12:45:00', 179),   -- JQ  MEL > PER

-- ================================================
-- Australia <> International
-- ================================================
(21,  1,  91, 87, '2026-05-01 13:30:00', '2026-05-01 22:00:00', 1250),  -- QF  SYD > SIN
(22,  73, 87, 91, '2026-05-02 00:30:00', '2026-05-02 11:15:00', 1320),  -- SQ  SIN > SYD
(23,  1,  91, 80, '2026-05-01 16:00:00', '2026-05-02 14:30:00', 1650),  -- QF  SYD > NRT
(24,  68, 80, 91, '2026-05-03 11:00:00', '2026-05-04 08:00:00', 1720),  -- JL  NRT > SYD
(25,  1,  92, 26, '2026-05-01 21:30:00', '2026-05-02 17:00:00', 1890),  -- QF  MEL > LHR
(26,  29, 26, 92, '2026-05-05 21:00:00', '2026-05-07 05:30:00', 1950),  -- BA  LHR > MEL
(27,  2,  91, 86, '2026-05-02 09:00:00', '2026-05-02 16:30:00', 890),   -- JQ  SYD > KUL
(28,  72, 86, 91, '2026-05-04 23:30:00', '2026-05-05 10:45:00', 870),   -- MH  KUL > SYD
(29,  1,  91, 50, '2026-05-03 22:00:00', '2026-05-04 11:30:00', 1450),  -- QF  SYD > DXB
(30,  46, 50, 91, '2026-05-07 03:00:00', '2026-05-07 21:30:00', 1480),  -- EK  DXB > SYD
(31,  3,  91, 87, '2026-05-04 11:00:00', '2026-05-04 17:30:00', 990),   -- VA  SYD > SIN
(32,  73, 87, 92, '2026-05-05 08:30:00', '2026-05-05 20:15:00', 1010),  -- SQ  SIN > MEL
(33,  1,  91, 29, '2026-05-05 11:30:00', '2026-05-06 05:00:00', 1750),  -- QF  SYD > CDG
(34,  33, 29, 91, '2026-05-10 12:00:00', '2026-05-11 07:30:00', 1820),  -- AF  CDG > SYD
(35,  77, 95, 87, '2026-05-01 10:00:00', '2026-05-01 15:00:00', 740),   -- NZ  AKL > SIN
(36,  77, 95, 91, '2026-05-01 08:00:00', '2026-05-01 10:00:00', 320),   -- NZ  AKL > SYD

-- ================================================
-- North America Domestic
-- ================================================
(37,  11, 1,  5,  '2026-05-01 06:00:00', '2026-05-01 09:15:00', 299),   -- AA  ATL > LAX
(38,  12, 2,  6,  '2026-05-01 07:00:00', '2026-05-01 10:30:00', 319),   -- DL  DFW > JFK
(39,  13, 15, 14, '2026-05-01 08:00:00', '2026-05-01 11:00:00', 279),   -- UA  IAH > SFO
(40,  14, 3,  8,  '2026-05-01 09:00:00', '2026-05-01 11:30:00', 189),   -- WN  DEN > PHX
(41,  11, 1,  6,  '2026-05-01 10:00:00', '2026-05-01 13:15:00', 259),   -- AA  ATL > JFK
(42,  12, 5,  4,  '2026-05-01 11:00:00', '2026-05-01 16:45:00', 309),   -- DL  LAX > ORD
(43,  13, 16, 6,  '2026-05-01 07:30:00', '2026-05-01 09:15:00', 229),   -- UA  BOS > JFK
(44,  15, 11, 14, '2026-05-01 06:30:00', '2026-05-01 09:00:00', 249),   -- AS  SEA > SFO
(45,  16, 6,  9,  '2026-05-01 08:00:00', '2026-05-01 11:30:00', 219),   -- B6  JFK > MIA
(46,  11, 9,  1,  '2026-05-01 13:00:00', '2026-05-01 15:00:00', 199),   -- AA  MIA > ATL
(47,  12, 18, 1,  '2026-05-01 06:00:00', '2026-05-01 08:00:00', 179),   -- DL  DTW > ATL
(48,  13, 4,  15, '2026-05-01 09:30:00', '2026-05-01 13:00:00', 289),   -- UA  ORD > IAH
(49,  14, 12, 8,  '2026-05-01 10:00:00', '2026-05-01 11:45:00', 149),   -- WN  PHX > LAS
(50,  11, 23, 5,  '2026-05-01 07:00:00', '2026-05-01 09:30:00', 219),   -- AA  SLC > LAX
(51,  21, 96, 97, '2026-05-01 07:00:00', '2026-05-01 09:30:00', 289),   -- AC  YYZ > YVR
(52,  22, 97, 96, '2026-05-01 10:00:00', '2026-05-01 17:30:00', 299),   -- WS  YVR > YYZ
(53,  21, 96, 98, '2026-05-01 08:00:00', '2026-05-01 09:15:00', 199),   -- AC  YYZ > YUL
(54,  23, 99, 97, '2026-05-02 07:00:00', '2026-05-02 10:30:00', 349),   -- AM  MEX > YVR

-- ================================================
-- North America <> Europe
-- ================================================
(55,  11, 6,  26, '2026-05-01 19:00:00', '2026-05-02 07:00:00', 780),   -- AA  JFK > LHR
(56,  29, 26, 6,  '2026-05-02 10:00:00', '2026-05-02 13:00:00', 820),   -- BA  LHR > JFK
(57,  13, 21, 31, '2026-05-01 18:30:00', '2026-05-02 08:00:00', 750),   -- UA  IAD > FRA
(58,  32, 31, 13, '2026-05-03 11:00:00', '2026-05-03 14:30:00', 795),   -- LH  FRA > EWR
(59,  33, 29, 6,  '2026-05-02 11:30:00', '2026-05-02 14:00:00', 760),   -- AF  CDG > JFK
(60,  12, 1,  29, '2026-05-02 17:00:00', '2026-05-03 07:30:00', 810),   -- DL  ATL > CDG
(61,  34, 33, 16, '2026-05-01 14:00:00', '2026-05-01 16:00:00', 730),   -- KL  AMS > BOS
(62,  11, 5,  29, '2026-05-01 16:00:00', '2026-05-02 11:30:00', 870),   -- AA  LAX > CDG
(63,  29, 26, 14, '2026-05-02 11:30:00', '2026-05-02 14:15:00', 850),   -- BA  LHR > SFO
(64,  38, 34, 9,  '2026-05-03 14:00:00', '2026-05-03 17:30:00', 710),   -- IB  MAD > MIA

-- ================================================
-- European Flights
-- ================================================
(65,  31, 26, 33, '2026-05-01 06:30:00', '2026-05-01 09:00:00', 89),    -- FR  LHR > AMS
(66,  30, 29, 26, '2026-05-01 07:00:00', '2026-05-01 07:15:00', 75),    -- U2  CDG > LHR
(67,  32, 31, 29, '2026-05-01 08:00:00', '2026-05-01 09:45:00', 120),   -- LH  FRA > CDG
(68,  33, 29, 31, '2026-05-01 10:00:00', '2026-05-01 11:50:00', 115),   -- AF  CDG > FRA
(69,  34, 33, 26, '2026-05-01 07:30:00', '2026-05-01 07:45:00', 99),    -- KL  AMS > LHR
(70,  32, 31, 36, '2026-05-01 09:00:00', '2026-05-01 10:45:00', 130),   -- LH  FRA > FCO
(71,  40, 36, 31, '2026-05-01 11:30:00', '2026-05-01 13:20:00', 125),   -- AZ  FCO > FRA
(72,  35, 38, 29, '2026-05-01 06:00:00', '2026-05-01 08:10:00', 110),   -- LX  ZRH > CDG
(73,  30, 26, 34, '2026-05-01 07:00:00', '2026-05-01 09:30:00', 95),    -- U2  LHR > MAD
(74,  38, 34, 29, '2026-05-01 10:00:00', '2026-05-01 12:20:00', 119),   -- IB  MAD > CDG
(75,  36, 39, 31, '2026-05-01 08:30:00', '2026-05-01 10:15:00', 109),   -- OS  VIE > FRA
(76,  41, 45, 31, '2026-05-01 06:00:00', '2026-05-01 09:30:00', 149),   -- TK  ATH > FRA
(77,  44, 44, 31, '2026-05-01 07:00:00', '2026-05-01 09:45:00', 130),   -- AY  HEL > FRA
(78,  43, 42, 31, '2026-05-01 08:00:00', '2026-05-01 10:30:00', 119),   -- SK  ARN > FRA
(79,  31, 29, 34, '2026-05-01 09:00:00', '2026-05-01 11:20:00', 85),    -- FR  CDG > MAD
(80,  30, 29, 36, '2026-05-01 11:00:00', '2026-05-01 13:00:00', 92),    -- U2  CDG > FCO
(81,  45, 46, 26, '2026-05-02 07:30:00', '2026-05-02 09:00:00', 105),   -- TP  LIS > LHR
(82,  37, 40, 31, '2026-05-02 08:00:00', '2026-05-02 09:45:00', 99),    -- SN  BRU > FRA
(83,  42, 47, 31, '2026-05-02 06:00:00', '2026-05-02 08:30:00', 115),   -- SU  WAW > FRA
(84,  47, 48, 31, '2026-05-02 07:00:00', '2026-05-02 09:00:00', 109),   -- WY  PRG > FRA

-- ================================================
-- Middle East Flights
-- ================================================
(85,  46, 50, 26, '2026-05-01 08:00:00', '2026-05-01 12:30:00', 650),   -- EK  DXB > LHR
(86,  47, 51, 6,  '2026-05-01 09:00:00', '2026-05-01 15:00:00', 720),   -- EY  AUH > JFK
(87,  48, 52, 31, '2026-05-01 07:00:00', '2026-05-01 11:30:00', 610),   -- QR  DOH > FRA
(88,  46, 50, 59, '2026-05-01 03:00:00', '2026-05-01 07:30:00', 480),   -- EK  DXB > DEL
(89,  48, 52, 60, '2026-05-01 22:00:00', '2026-05-02 03:30:00', 510),   -- QR  DOH > BOM
(90,  46, 50, 87, '2026-05-01 04:00:00', '2026-05-01 12:00:00', 540),   -- EK  DXB > SIN
(91,  47, 51, 80, '2026-05-01 22:30:00', '2026-05-02 14:00:00', 890),   -- EY  AUH > NRT
(92,  48, 52, 50, '2026-05-01 06:00:00', '2026-05-01 07:30:00', 220),   -- QR  DOH > DXB
(93,  50, 50, 52, '2026-05-01 09:00:00', '2026-05-01 10:00:00', 195),   -- FZ  DXB > DOH
(94,  46, 50, 29, '2026-05-01 14:00:00', '2026-05-01 18:30:00', 620),   -- EK  DXB > CDG
(95,  48, 52, 91, '2026-05-02 22:00:00', '2026-05-03 17:00:00', 1390),  -- QR  DOH > SYD
(96,  41, 56, 50, '2026-05-01 06:30:00', '2026-05-01 09:30:00', 390),   -- TK  IST > DXB
(97,  41, 56, 6,  '2026-05-01 10:00:00', '2026-05-01 16:00:00', 680),   -- TK  IST > JFK
(98,  48, 55, 52, '2026-05-01 07:00:00', '2026-05-01 09:30:00', 350),   -- QR  TLV > DOH

-- ================================================
-- Asia Flights
-- ================================================
(99,  59, 70, 71, '2026-05-01 07:00:00', '2026-05-01 09:30:00', 210),   -- CA  PEK > PVG
(100, 60, 72, 70, '2026-05-01 08:00:00', '2026-05-01 10:15:00', 195),   -- MU  PVG > PEK
(101, 61, 73, 72, '2026-05-01 09:00:00', '2026-05-01 11:00:00', 180),   -- CZ  CAN > PVG
(102, 59, 70, 76, '2026-05-01 10:00:00', '2026-05-01 15:30:00', 520),   -- CA  PEK > HKG
(103, 62, 78, 70, '2026-05-01 08:30:00', '2026-05-01 11:30:00', 430),   -- KE  ICN > PEK
(104, 63, 79, 80, '2026-05-01 09:00:00', '2026-05-01 10:15:00', 210),   -- OZ  GMP > NRT
(105, 64, 80, 81, '2026-05-01 10:00:00', '2026-05-01 12:30:00', 260),   -- JL  NRT > HND
(106, 65, 81, 78, '2026-05-01 11:00:00', '2026-05-01 13:30:00', 290),   -- NH  HND > ICN
(107, 66, 83, 87, '2026-05-01 07:30:00', '2026-05-01 10:30:00', 310),   -- TG  BKK > SIN
(108, 67, 86, 83, '2026-05-01 09:00:00', '2026-05-01 10:15:00', 175),   -- AK  KUL > BKK
(109, 73, 87, 86, '2026-05-01 06:00:00', '2026-05-01 07:10:00', 160),   -- SQ  SIN > KUL
(110, 74, 88, 87, '2026-05-01 08:00:00', '2026-05-01 11:30:00', 280),   -- GA  CGK > SIN
(111, 71, 85, 87, '2026-05-01 10:00:00', '2026-05-01 13:30:00', 300),   -- PR  MNL > SIN
(112, 72, 89, 87, '2026-05-01 07:00:00', '2026-05-01 09:30:00', 245),   -- VN  SGN > SIN
(113, 62, 78, 80, '2026-05-01 08:00:00', '2026-05-01 10:30:00', 350),   -- KE  ICN > NRT
(114, 63, 80, 78, '2026-05-01 11:30:00', '2026-05-01 14:00:00', 345),   -- OZ  NRT > ICN
(115, 73, 87, 83, '2026-05-01 13:00:00', '2026-05-01 15:30:00', 295),   -- SQ  SIN > BKK
(116, 59, 70, 80, '2026-05-01 14:00:00', '2026-05-01 17:30:00', 490),   -- CA  PEK > NRT
(117, 54, 64, 59, '2026-05-01 07:00:00', '2026-05-01 09:30:00', 185),   -- BG  DAC > DEL
(118, 55, 59, 60, '2026-05-01 08:00:00', '2026-05-01 10:00:00', 120),   -- AI  DEL > BOM
(119, 56, 60, 59, '2026-05-01 11:00:00', '2026-05-01 13:00:00', 115),   -- 6E  BOM > DEL
(120, 65, 81, 72, '2026-05-01 09:00:00', '2026-05-01 13:00:00', 420),   -- NH  HND > PVG

-- ================================================
-- Africa Flights
-- ================================================
(121, 78, 77, 74, '2026-05-01 08:00:00', '2026-05-01 16:00:00', 890),   -- KQ  NBO > CPT
(122, 79, 74, 77, '2026-05-02 09:00:00', '2026-05-02 17:30:00', 750),   -- ET  JNB > NBO
(123, 80, 74, 51, '2026-05-01 20:00:00', '2026-05-02 07:00:00', 1100),  -- SA  JNB > CAI
(124, 81, 51, 31, '2026-05-01 10:00:00', '2026-05-01 13:30:00', 580),   -- MS  CAI > FRA
(125, 79, 74, 31, '2026-05-01 20:30:00', '2026-05-02 06:00:00', 940),   -- ET  JNB > FRA
(126, 78, 77, 50, '2026-05-02 22:00:00', '2026-05-03 04:30:00', 680),   -- KQ  NBO > DXB
(127, 46, 50, 74, '2026-05-01 10:00:00', '2026-05-01 15:30:00', 710),   -- EK  DXB > JNB

-- ================================================
-- Latin America Flights
-- ================================================
(128, 24, 100, 6,  '2026-05-01 21:00:00', '2026-05-02 11:00:00', 980),  -- LA  GRU > JFK
(129, 24, 100, 29, '2026-05-01 20:00:00', '2026-05-02 11:30:00', 1050), -- LA  GRU > CDG
(130, 27, 100, 6,  '2026-05-02 22:30:00', '2026-05-03 11:00:00', 870),  -- G3  GRU > JFK
(131, 25, 100, 5,  '2026-05-01 23:00:00', '2026-05-02 09:30:00', 920),  -- AV  GRU > LAX
(132, 22, 99, 21,  '2026-05-01 06:00:00', '2026-05-01 10:00:00', 380),  -- WS  MEX > IAD
(133, 23, 99, 6,   '2026-05-01 08:00:00', '2026-05-01 14:30:00', 420),  -- AM  MEX > JFK
(134, 26, 99, 96,  '2026-05-01 09:00:00', '2026-05-01 14:30:00', 350),  -- CM  MEX > YYZ
(135, 27, 100, 100,'2026-05-01 06:00:00', '2026-05-01 07:30:00', 120),  -- G3  GRU internal
(136, 28, 100, 5,  '2026-05-02 23:30:00', '2026-05-03 09:30:00', 895),  -- AD  GRU > LAX

-- ================================================
-- Trans-Pacific Flights
-- ================================================
(137, 1,  91, 6,  '2026-05-01 11:00:00', '2026-05-02 06:30:00', 1580), -- QF  SYD > JFK
(138, 11, 5,  81, '2026-05-01 13:00:00', '2026-05-02 08:30:00', 1350), -- AA  LAX > HND
(139, 65, 81, 5,  '2026-05-02 11:00:00', '2026-05-02 06:00:00', 1320), -- NH  HND > LAX
(140, 62, 78, 5,  '2026-05-01 10:00:00', '2026-05-01 07:30:00', 1250), -- KE  ICN > LAX
(141, 12, 14, 81, '2026-05-01 12:00:00', '2026-05-02 14:30:00', 1400), -- DL  SFO > HND
(142, 59, 70, 5,  '2026-05-01 14:00:00', '2026-05-01 11:30:00', 1150), -- CA  PEK > LAX
(143, 73, 87, 5,  '2026-05-01 23:30:00', '2026-05-02 07:30:00', 1280), -- SQ  SIN > LAX
(144, 64, 80, 5,  '2026-05-01 17:00:00', '2026-05-01 12:30:00', 1310), -- JL  NRT > LAX
(145, 63, 76, 5,  '2026-05-02 00:00:00', '2026-05-02 07:30:00', 1200), -- OZ  HKG > LAX

-- ================================================
-- Additional Mixed International
-- ================================================
(146, 46, 50, 91, '2026-05-02 03:00:00', '2026-05-02 21:30:00', 1480), -- EK  DXB > SYD
(147, 73, 87, 26, '2026-05-01 23:30:00', '2026-05-02 05:30:00', 870),  -- SQ  SIN > LHR
(148, 29, 26, 87, '2026-05-01 21:30:00', '2026-05-02 17:00:00', 890),  -- BA  LHR > SIN
(149, 46, 50, 59, '2026-05-03 02:00:00', '2026-05-03 06:30:00', 460),  -- EK  DXB > DEL
(150, 48, 52, 87, '2026-05-03 03:00:00', '2026-05-03 12:30:00', 590),  -- QR  DOH > SIN
(151, 32, 31, 59, '2026-05-01 21:00:00', '2026-05-02 08:30:00', 730),  -- LH  FRA > DEL
(152, 29, 26, 60, '2026-05-01 21:00:00', '2026-05-02 09:30:00', 760),  -- BA  LHR > BOM
(153, 33, 29, 59, '2026-05-02 22:00:00', '2026-05-03 09:00:00', 745),  -- AF  CDG > DEL
(154, 34, 33, 86, '2026-05-01 22:00:00', '2026-05-02 15:30:00', 810),  -- KL  AMS > KUL
(155, 73, 87, 59, '2026-05-01 01:30:00', '2026-05-01 04:00:00', 390),  -- SQ  SIN > DEL
(156, 59, 70, 59, '2026-05-01 08:00:00', '2026-05-01 12:00:00', 450),  -- CA  PEK > DEL
(157, 62, 78, 59, '2026-05-01 16:00:00', '2026-05-01 19:30:00', 420),  -- KE  ICN > DEL
(158, 41, 56, 59, '2026-05-02 03:00:00', '2026-05-02 07:30:00', 480),  -- TK  IST > DEL
(159, 41, 56, 86, '2026-05-01 04:00:00', '2026-05-01 13:30:00', 560),  -- TK  IST > KUL
(160, 41, 56, 83, '2026-05-01 06:00:00', '2026-05-01 14:30:00', 540),  -- TK  IST > BKK
(161, 32, 31, 80, '2026-05-02 21:30:00', '2026-05-03 16:00:00', 950),  -- LH  FRA > NRT
(162, 33, 29, 80, '2026-05-01 13:00:00', '2026-05-02 09:00:00', 970),  -- AF  CDG > NRT
(163, 11, 1,  50, '2026-05-01 21:00:00', '2026-05-02 17:30:00', 1100), -- AA  ATL > DXB
(164, 12, 6,  50, '2026-05-01 22:00:00', '2026-05-02 18:00:00', 1150), -- DL  JFK > DXB
(165, 13, 15, 52, '2026-05-01 22:30:00', '2026-05-02 19:30:00', 1090), -- UA  IAH > DOH
(166, 46, 50, 26, '2026-05-02 08:30:00', '2026-05-02 13:00:00', 640),  -- EK  DXB > LHR
(167, 47, 51, 29, '2026-05-02 07:30:00', '2026-05-02 12:00:00', 630),  -- EY  AUH > CDG
(168, 48, 52, 26, '2026-05-02 06:30:00', '2026-05-02 11:00:00', 615),  -- QR  DOH > LHR
(169, 41, 56, 26, '2026-05-02 07:30:00', '2026-05-02 10:00:00', 399),  -- TK  IST > LHR
(170, 41, 56, 29, '2026-05-02 09:00:00', '2026-05-02 11:30:00', 389),  -- TK  IST > CDG
(171, 1,  91, 80, '2026-05-05 22:30:00', '2026-05-06 07:00:00', 1590), -- QF  SYD > NRT
(172, 1,  92, 87, '2026-05-05 15:00:00', '2026-05-05 21:30:00', 1020), -- QF  MEL > SIN
(173, 3,  91, 50, '2026-05-05 22:00:00', '2026-05-06 11:00:00', 1390), -- VA  SYD > DXB
(174, 2,  91, 83, '2026-05-05 10:00:00', '2026-05-05 16:30:00', 795),  -- JQ  SYD > BKK
(175, 3,  92, 86, '2026-05-05 09:00:00', '2026-05-05 14:30:00', 810),  -- VA  MEL > KUL
(176, 77, 95, 87, '2026-05-05 10:30:00', '2026-05-05 15:30:00', 720),  -- NZ  AKL > SIN
(177, 77, 95, 83, '2026-05-06 09:00:00', '2026-05-06 15:00:00', 690),  -- NZ  AKL > BKK
(178, 73, 87, 91, '2026-05-06 00:30:00', '2026-05-06 11:15:00', 1250), -- SQ  SIN > SYD
(179, 72, 86, 92, '2026-05-06 23:00:00', '2026-05-07 10:15:00', 850),  -- MH  KUL > MEL
(180, 68, 83, 92, '2026-05-06 22:00:00', '2026-05-07 09:15:00', 870),  -- GA  BKK > MEL
(181, 29, 26, 91, '2026-05-06 21:00:00', '2026-05-08 05:30:00', 1920), -- BA  LHR > SYD
(182, 32, 31, 91, '2026-05-06 22:00:00', '2026-05-08 06:30:00', 1870), -- LH  FRA > SYD
(183, 33, 29, 92, '2026-05-07 11:30:00', '2026-05-09 07:00:00', 1810), -- AF  CDG > MEL
(184, 11, 5,  91, '2026-05-07 23:00:00', '2026-05-09 09:00:00', 1720), -- AA  LAX > SYD
(185, 12, 5,  92, '2026-05-07 22:30:00', '2026-05-09 08:45:00', 1740), -- DL  LAX > MEL
(186, 46, 50, 92, '2026-05-08 03:00:00', '2026-05-08 22:00:00', 1460), -- EK  DXB > MEL
(187, 48, 52, 92, '2026-05-08 22:00:00', '2026-05-09 17:00:00', 1420), -- QR  DOH > MEL
(188, 66, 83, 26, '2026-05-01 23:00:00', '2026-05-02 05:30:00', 830),  -- TG  BKK > LHR
(189, 55, 59, 26, '2026-05-02 02:30:00', '2026-05-02 07:00:00', 680),  -- AI  DEL > LHR
(190, 55, 60, 31, '2026-05-02 03:00:00', '2026-05-02 08:00:00', 710),  -- AI  BOM > FRA
(191, 56, 59, 29, '2026-05-02 02:00:00', '2026-05-02 07:30:00', 690),  -- 6E  DEL > CDG
(192, 62, 78, 26, '2026-05-01 21:00:00', '2026-05-02 03:30:00', 860),  -- KE  ICN > LHR
(193, 64, 80, 26, '2026-05-01 11:00:00', '2026-05-01 15:30:00', 880),  -- JL  NRT > LHR
(194, 62, 78, 31, '2026-05-02 13:00:00', '2026-05-02 17:30:00', 840),  -- KE  ICN > FRA
(195, 63, 78, 50, '2026-05-02 22:30:00', '2026-05-03 01:00:00', 580),  -- OZ  ICN > DXB
(196, 1,  91, 95, '2026-05-03 07:30:00', '2026-05-03 12:30:00', 390),  -- QF  SYD > AKL
(197, 77, 95, 91, '2026-05-03 13:30:00', '2026-05-03 15:30:00', 380),  -- NZ  AKL > SYD
(198, 1,  92, 95, '2026-05-03 09:00:00', '2026-05-03 15:00:00', 410),  -- QF  MEL > AKL
(199, 77, 95, 92, '2026-05-03 16:00:00', '2026-05-03 18:00:00', 395),  -- NZ  AKL > MEL
(200, 3,  91, 95, '2026-05-04 08:00:00', '2026-05-04 13:00:00', 375);  -- VA  SYD > AKL