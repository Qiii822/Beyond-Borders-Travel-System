# Copyright (c) COST.Co (Computer Operations Software Technologies Company)

# Drop any existing tables

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS flight_bookings;
DROP TABLE IF EXISTS flights;
DROP TABLE IF EXISTS airports;
DROP TABLE IF EXISTS airlines;
DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS payment_methods;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS enquiries;
DROP TABLE IF EXISTS countries;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

# Create tables
CREATE TABLE  users (
    id int AUTO_INCREMENT NOT NULL,
    first_name varchar(255) NOT NULL,
    last_name varchar(255) NOT NULL,
    date_of_birth date NOT NULL,
    gender ENUM('male','female','prefer not to say') NOT NULL,
    email varchar(255) NOT NULL UNIQUE,
    phone_number varchar(20) NOT NULL,
    password varchar(255) NOT NULL,
    created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    roles ENUM('customer', 'admin') NOT NULL,
    PRIMARY KEY (id)
);

CREATE TABLE enquiries (
    id int AUTO_INCREMENT NOT NULL,
    user_id int NOT NULL,
    first_name varchar(255) NOT NULL,
    last_name varchar(255) NOT NULL,
    email varchar(255) NOT NULL,
    message TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    date datetime NOT NULL,
    PRIMARY KEY (id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE bookings (
    id int AUTO_INCREMENT NOT NULL,
    user_id int NOT NULL,
    date datetime NOT NULL,
    status ENUM('not paid', 'paid', 'waiting', 'cancelled', 'completed') DEFAULT 'waiting',
    total_price decimal,
    PRIMARY KEY (id),
    FOREIGN KEY (user_id) references users(id)
);

CREATE TABLE payment_methods (
    id int AUTO_INCREMENT NOT NULL,
    name VARCHAR(20) NOT NULL UNIQUE,
    PRIMARY KEY (id)
);

CREATE TABLE payments (
    id int AUTO_INCREMENT NOT NULL,
    booking_id int NOT NULL,
    payment_method_id int NOT NULL,
    amount decimal NOT NULL,
    status ENUM('not paid', 'paid', 'waiting', 'cancelled', 'completed') DEFAULT 'waiting',
    date datetime NOT NULL,
    PRIMARY KEY (id),
    FOREIGN KEY (booking_id) REFERENCES bookings(id),
    FOREIGN KEY (payment_method_id) references payment_methods(id)
);

CREATE TABLE airlines (
    id int AUTO_INCREMENT NOT NULL,
    name varchar(255) NOT NULL,
    code char(2) NOT NULL,
    PRIMARY KEY (id)
);

CREATE TABLE countries (
    id int AUTO_INCREMENT,
    iso_code      char(2)       NOT NULL UNIQUE,
    country_name  varchar(100)  NOT NULL,
    continent ENUM('africa', 'asia', 'europe', 'north america', 'oceania', 'south america', 'antarctica') NOT NULL,
    PRIMARY KEY (id)
);

CREATE TABLE airports (
    id int AUTO_INCREMENT NOT NULL,
    name varchar(255) NOT NULL,
    city varchar(255) NOT NULL,
    country_id int NOT NULL,
    code char(3) NOT NULL,
    PRIMARY KEY (id),
    FOREIGN KEY (country_id) references countries(id)
);

CREATE TABLE flights (
    id int AUTO_INCREMENT NOT NULL,
    airline_id int NOT NULL,
    departure_airport_id int NOT NULL,
    arrival_airport_id int NOT NULL,
    departure_time datetime NOT NULL,
    arrival_time datetime NOT NULL,
    price decimal NOT NULL,
    PRIMARY KEY (id),
    FOREIGN KEY (airline_id) references airlines(id),
    FOREIGN KEY (departure_airport_id) references airports(id),
    FOREIGN KEY (arrival_airport_id) references airports(id)
);

CREATE TABLE flight_bookings (
    id int AUTO_INCREMENT NOT NULL,
    booking_id int NOT NULL,
    flight_id int NOT NULL,
    seat_number varchar(5) NOT NULL,
    passenger_name varchar(255) NOT NULL,
    price decimal NOT NULL,
    PRIMARY KEY (id),
    FOREIGN KEY (booking_id) references bookings(id),
    FOREIGN KEY (flight_id) references flights(id)
);

# Insert Countries and Payment Methods
INSERT INTO countries (iso_code, country_name, continent) VALUES
    ('AF', 'Afghanistan', 'Asia'),
    ('AL', 'Albania', 'Europe'),
    ('DZ', 'Algeria', 'Africa'),
    ('AD', 'Andorra', 'Europe'),
    ('AO', 'Angola', 'Africa'),
    ('AG', 'Antigua and Barbuda', 'North America'),
    ('AR', 'Argentina', 'South America'),
    ('AM', 'Armenia', 'Asia'),
    ('AU', 'Australia', 'Oceania'),
    ('AT', 'Austria', 'Europe'),
    ('AZ', 'Azerbaijan', 'Asia'),
    ('BS', 'Bahamas', 'North America'),
    ('BH', 'Bahrain', 'Asia'),
    ('BD', 'Bangladesh', 'Asia'),
    ('BB', 'Barbados', 'North America'),
    ('BY', 'Belarus', 'Europe'),
    ('BE', 'Belgium', 'Europe'),
    ('BZ', 'Belize', 'North America'),
    ('BJ', 'Benin', 'Africa'),
    ('BT', 'Bhutan', 'Asia'),
    ('BO', 'Bolivia', 'South America'),
    ('BA', 'Bosnia and Herzegovina', 'Europe'),
    ('BW', 'Botswana', 'Africa'),
    ('BR', 'Brazil', 'South America'),
    ('BN', 'Brunei', 'Asia'),
    ('BG', 'Bulgaria', 'Europe'),
    ('BF', 'Burkina Faso', 'Africa'),
    ('BI', 'Burundi', 'Africa'),
    ('CV', 'Cabo Verde', 'Africa'),
    ('KH', 'Cambodia', 'Asia'),
    ('CM', 'Cameroon', 'Africa'),
    ('CA', 'Canada', 'North America'),
    ('CF', 'Central African Republic', 'Africa'),
    ('TD', 'Chad', 'Africa'),
    ('CL', 'Chile', 'South America'),
    ('CN', 'China', 'Asia'),
    ('CO', 'Colombia', 'South America'),
    ('KM', 'Comoros', 'Africa'),
    ('CG', 'Congo', 'Africa'),
    ('CD', 'Congo (DRC)', 'Africa'),
    ('CR', 'Costa Rica', 'North America'),
    ('HR', 'Croatia', 'Europe'),
    ('CU', 'Cuba', 'North America'),
    ('CY', 'Cyprus', 'Asia'),
    ('CZ', 'Czech Republic', 'Europe'),
    ('DK', 'Denmark', 'Europe'),
    ('DJ', 'Djibouti', 'Africa'),
    ('DM', 'Dominica', 'North America'),
    ('DO', 'Dominican Republic', 'North America'),
    ('EC', 'Ecuador', 'South America'),
    ('EG', 'Egypt', 'Africa'),
    ('SV', 'El Salvador', 'North America'),
    ('GQ', 'Equatorial Guinea', 'Africa'),
    ('ER', 'Eritrea', 'Africa'),
    ('EE', 'Estonia', 'Europe'),
    ('SZ', 'Eswatini', 'Africa'),
    ('ET', 'Ethiopia', 'Africa'),
    ('FJ', 'Fiji', 'Oceania'),
    ('FI', 'Finland', 'Europe'),
    ('FR', 'France', 'Europe'),
    ('GA', 'Gabon', 'Africa'),
    ('GM', 'Gambia', 'Africa'),
    ('GE', 'Georgia', 'Asia'),
    ('DE', 'Germany', 'Europe'),
    ('GH', 'Ghana', 'Africa'),
    ('GR', 'Greece', 'Europe'),
    ('GD', 'Grenada', 'North America'),
    ('GT', 'Guatemala', 'North America'),
    ('GN', 'Guinea', 'Africa'),
    ('GW', 'Guinea-Bissau', 'Africa'),
    ('GY', 'Guyana', 'South America'),
    ('HT', 'Haiti', 'North America'),
    ('HN', 'Honduras', 'North America'),
    ('HU', 'Hungary', 'Europe'),
    ('IS', 'Iceland', 'Europe'),
    ('IN', 'India', 'Asia'),
    ('ID', 'Indonesia', 'Asia'),
    ('IR', 'Iran', 'Asia'),
    ('IQ', 'Iraq', 'Asia'),
    ('IE', 'Ireland', 'Europe'),
    ('IL', 'Israel', 'Asia'),
    ('IT', 'Italy', 'Europe'),
    ('JM', 'Jamaica', 'North America'),
    ('JP', 'Japan', 'Asia'),
    ('JO', 'Jordan', 'Asia'),
    ('KZ', 'Kazakhstan', 'Asia'),
    ('KE', 'Kenya', 'Africa'),
    ('KI', 'Kiribati', 'Oceania'),
    ('KW', 'Kuwait', 'Asia'),
    ('KG', 'Kyrgyzstan', 'Asia'),
    ('LA', 'Laos', 'Asia'),
    ('LV', 'Latvia', 'Europe'),
    ('LB', 'Lebanon', 'Asia'),
    ('LS', 'Lesotho', 'Africa'),
    ('LR', 'Liberia', 'Africa'),
    ('LY', 'Libya', 'Africa'),
    ('LI', 'Liechtenstein', 'Europe'),
    ('LT', 'Lithuania', 'Europe'),
    ('LU', 'Luxembourg', 'Europe'),
    ('MG', 'Madagascar', 'Africa'),
    ('MW', 'Malawi', 'Africa'),
    ('MY', 'Malaysia', 'Asia'),
    ('MV', 'Maldives', 'Asia'),
    ('ML', 'Mali', 'Africa'),
    ('MT', 'Malta', 'Europe'),
    ('MH', 'Marshall Islands', 'Oceania'),
    ('MR', 'Mauritania', 'Africa'),
    ('MU', 'Mauritius', 'Africa'),
    ('MX', 'Mexico', 'North America'),
    ('FM', 'Micronesia', 'Oceania'),
    ('MD', 'Moldova', 'Europe'),
    ('MC', 'Monaco', 'Europe'),
    ('MN', 'Mongolia', 'Asia'),
    ('ME', 'Montenegro', 'Europe'),
    ('MA', 'Morocco', 'Africa'),
    ('MZ', 'Mozambique', 'Africa'),
    ('MM', 'Myanmar', 'Asia'),
    ('NA', 'Namibia', 'Africa'),
    ('NR', 'Nauru', 'Oceania'),
    ('NP', 'Nepal', 'Asia'),
    ('NL', 'Netherlands', 'Europe'),
    ('NZ', 'New Zealand', 'Oceania'),
    ('NI', 'Nicaragua', 'North America'),
    ('NE', 'Niger', 'Africa'),
    ('NG', 'Nigeria', 'Africa'),
    ('KP', 'North Korea', 'Asia'),
    ('MK', 'North Macedonia', 'Europe'),
    ('NO', 'Norway', 'Europe'),
    ('OM', 'Oman', 'Asia'),
    ('PK', 'Pakistan', 'Asia'),
    ('PW', 'Palau', 'Oceania'),
    ('PA', 'Panama', 'North America'),
    ('PG', 'Papua New Guinea', 'Oceania'),
    ('PY', 'Paraguay', 'South America'),
    ('PE', 'Peru', 'South America'),
    ('PH', 'Philippines', 'Asia'),
    ('PL', 'Poland', 'Europe'),
    ('PT', 'Portugal', 'Europe'),
    ('QA', 'Qatar', 'Asia'),
    ('RO', 'Romania', 'Europe'),
    ('RU', 'Russia', 'Europe'),
    ('RW', 'Rwanda', 'Africa'),
    ('KN', 'Saint Kitts and Nevis', 'North America'),
    ('LC', 'Saint Lucia', 'North America'),
    ('VC', 'Saint Vincent and the Grenadines', 'North America'),
    ('WS', 'Samoa', 'Oceania'),
    ('SM', 'San Marino', 'Europe'),
    ('ST', 'Sao Tome and Principe', 'Africa'),
    ('SA', 'Saudi Arabia', 'Asia'),
    ('SN', 'Senegal', 'Africa'),
    ('RS', 'Serbia', 'Europe'),
    ('SC', 'Seychelles', 'Africa'),
    ('SL', 'Sierra Leone', 'Africa'),
    ('SG', 'Singapore', 'Asia'),
    ('SK', 'Slovakia', 'Europe'),
    ('SI', 'Slovenia', 'Europe'),
    ('SB', 'Solomon Islands', 'Oceania'),
    ('SO', 'Somalia', 'Africa'),
    ('ZA', 'South Africa', 'Africa'),
    ('KR', 'South Korea', 'Asia'),
    ('SS', 'South Sudan', 'Africa'),
    ('ES', 'Spain', 'Europe'),
    ('LK', 'Sri Lanka', 'Asia'),
    ('SD', 'Sudan', 'Africa'),
    ('SR', 'Suriname', 'South America'),
    ('SE', 'Sweden', 'Europe'),
    ('CH', 'Switzerland', 'Europe'),
    ('SY', 'Syria', 'Asia'),
    ('TW', 'Taiwan', 'Asia'),
    ('TJ', 'Tajikistan', 'Asia'),
    ('TZ', 'Tanzania', 'Africa'),
    ('TH', 'Thailand', 'Asia'),
    ('TL', 'Timor-Leste', 'Asia'),
    ('TG', 'Togo', 'Africa'),
    ('TO', 'Tonga', 'Oceania'),
    ('TT', 'Trinidad and Tobago', 'North America'),
    ('TN', 'Tunisia', 'Africa'),
    ('TR', 'Turkey', 'Asia'),
    ('TM', 'Turkmenistan', 'Asia'),
    ('TV', 'Tuvalu', 'Oceania'),
    ('UG', 'Uganda', 'Africa'),
    ('UA', 'Ukraine', 'Europe'),
    ('AE', 'United Arab Emirates', 'Asia'),
    ('GB', 'United Kingdom', 'Europe'),
    ('US', 'United States', 'North America'),
    ('UY', 'Uruguay', 'South America'),
    ('UZ', 'Uzbekistan', 'Asia'),
    ('VU', 'Vanuatu', 'Oceania'),
    ('VE', 'Venezuela', 'South America'),
    ('VN', 'Vietnam', 'Asia'),
    ('YE', 'Yemen', 'Asia'),
    ('ZM', 'Zambia', 'Africa'),
    ('ZW', 'Zimbabwe', 'Africa');

INSERT INTO payment_methods (name) VALUES
    ('Credit Card'),
    ('Debit Card'),
    ('PayPal'),
    ('Apple Pay'),
    ('Google Pay'),
    ('Bank Transfer'),
    ('Afterpay'),
    ('Klarna');
